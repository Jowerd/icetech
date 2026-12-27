<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::with('category')->latest()->get();
        $categories = Category::orderBy('name')->get(['id', 'name']);
        return view('admin.products', compact('products', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('admin.products_create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        return $this->saveProduct($request, new Product());
    }

    public function update(Request $request, Product $product)
    {
        return $this->saveProduct($request, $product);
    }

    public function visibility(Request $request, Product $product)
    {
        $request->validate(['is_visible' => 'required|boolean']);
        $product->update(['is_visible' => $request->boolean('is_visible')]);

        if ($request->expectsJson()) {
            return response()->json(['is_visible' => $product->is_visible]);
        }

        return back()->with('success', $product->is_visible
            ? 'პროდუქტი საიტზე გამოჩნდა.'
            : 'პროდუქტი საიტიდან დაიმალა და ბაზაში შენახულია.');
    }

    private function saveProduct(Request $request, Product $product)
    {
        $creating = !$product->exists;
        $variantsEnabled = config('catalog.variants');
        $existing = collect($product->variants)->keyBy('id');
        $imageRules = 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048';
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'features_text' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'supplier_country' => 'required|string|max:255',
            'condition' => 'required|in:new,like_new,used',
            'image' => $imageRules,
            'video_link' => 'nullable|url|max:255',
            'sub_type' => 'nullable|string|max:255',
            'gallery_images' => 'nullable|array|max:10',
            'gallery_images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'is_visible' => 'sometimes|required|boolean',
            'variants' => $variantsEnabled ? 'sometimes|array' : 'exclude',
            'variants.*' => 'array:name,swatches,options',
            'variants.*.name' => 'required|string|max:60|distinct:ignore_case',
            'variants.*.swatches' => 'sometimes|boolean',
            'variants.*.options' => ['bail', 'required', 'array', 'min:1', function ($attribute, $options, $fail) {
                $names = collect($options)->pluck('name')->filter(fn ($name) => is_string($name))->map(fn ($name) => mb_strtolower($name));
                if ($names->duplicates()->isNotEmpty()) {
                    $fail('ერთ ჯგუფში ვარიანტების სახელები განსხვავებული უნდა იყოს.');
                }
            }],
            'variants.*.options.*' => 'array:id,name,hex,photo,remove_photo',
            'variants.*.options.*.id' => ['sometimes', 'required', 'string', 'distinct', Rule::in($existing->keys()->all())],
            'variants.*.options.*.name' => 'required|string|max:80',
            'variants.*.options.*.hex' => ['required_if:variants.*.swatches,1', 'string', 'regex:/^#[a-fA-F0-9]{6}$/D'],
            'variants.*.options.*.photo' => $imageRules,
            'variants.*.options.*.remove_photo' => 'sometimes|boolean',
        ], [
            'variants.*.name.required' => 'მიუთითეთ ჯგუფის სახელი.',
            'variants.*.name.distinct' => 'ამ სახელით ჯგუფი უკვე არსებობს. ვარიანტი იმავე ჯგუფში დაამატეთ.',
            'variants.*.options.required' => 'ჯგუფში ერთი ვარიანტი მაინც დაამატეთ.',
            'variants.*.options.*.name.required' => 'მიუთითეთ ვარიანტის სახელი.',
            'variants.*.options.*.id.in' => 'ვარიანტები შეიცვალა. განაახლეთ გვერდი და სცადეთ ხელახლა.',
            'variants.*.options.*.photo.max' => 'ვარიანტის ფოტოს ზომა არ უნდა აღემატებოდეს 2 მბ-ს.',
        ]);

        $product->fill(Arr::except($data, ['image', 'gallery_images', 'variants']));
        $product->in_stock = $request->boolean('in_stock');
        $oldImages = $existing->pluck('image')->push($product->image)->filter();
        $service = new ImageService();
        $uploads = [];
        $upload = function ($file) use ($service, &$uploads) {
            return $uploads[] = $service->storeAsWebp($file, 'products');
        };

        try {
            if ($request->hasFile('image')) {
                $product->image = $upload($request->file('image'));
            }

            // Resolve retained photos only from this product, never from a submitted path.
            if ($variantsEnabled && ($request->has('variants_present') || isset($data['variants']))) {
                $variants = [];
                foreach ($data['variants'] ?? [] as $group) {
                    foreach ($group['options'] as $option) {
                        $id = $option['id'] ?? (string) Str::uuid();
                        $image = empty($option['remove_photo']) ? ($existing[$id]['image'] ?? null) : null;
                        $variants[] = [
                            'id' => $id,
                            'group' => $group['name'],
                            'name' => $option['name'],
                            'hex' => !empty($group['swatches']) ? $option['hex'] : null,
                            'image' => isset($option['photo']) ? $upload($option['photo']) : $image,
                        ];
                    }
                }
                $product->variants = $variants ?: null;
            }

            DB::transaction(function () use ($product, $data, $upload) {
                $product->save();
                foreach ($data['gallery_images'] ?? [] as $i => $file) {
                    $product->images()->create(['image' => $upload($file), 'sort_order' => $i]);
                }
            });
        } catch (\Throwable $exception) {
            Storage::disk('public')->delete($uploads);
            throw $exception;
        }

        $kept = collect($product->variants)->pluck('image')->push($product->image);
        Storage::disk('public')->delete($oldImages->diff($kept)->all());

        return redirect()->route('admin.products.index')->with('success', $creating
            ? 'პროდუქტი წარმატებით დაემატა!'
            : 'პროდუქტი წარმატებით განახლდა!');
    }

    /**
     * Compare selected products.
     */
    public function compare(Request $request)
    {
        $ids = array_filter(array_map('intval', explode(',', $request->input('ids', ''))));
        $query = Product::visible()->whereIn('id', $ids);
        if ($request->wantsJson()) {
            return response()->json($query->pluck('id'))->header('Cache-Control', 'no-store');
        }
        $products = $query->with('category')
            ->get()
            ->sortBy(fn($p) => array_search($p->id, $ids))
            ->values();

        return view('products.compare', compact('products'));
    }

    /**
     * Display all products with filters (/products page).
     */
    public function allProducts(Request $request)
    {
        $categories = Category::whereNotNull('slug')->get();
        $countries  = Product::visible()->distinct()->pluck('supplier_country')->filter();

        $absMin = 0;
        $absMax = Product::visible()->max('price') ?? 10000;

        $currMin = $request->input('min_price', $absMin);
        $currMax = $request->input('max_price', $absMax);

        $products = Product::visible()->with('category')
            ->when($request->condition,  fn($q) => $q->where('condition', $request->condition))
            ->when($request->country,    fn($q) => $q->where('supplier_country', $request->country))
            ->when($request->min_price,  fn($q) => $q->where('price', '>=', $request->min_price))
            ->when($request->max_price,  fn($q) => $q->where('price', '<=', $request->max_price))
            ->orderBy('price', in_array($request->sort, ['asc', 'desc']) ? $request->sort : 'asc')
            ->paginate(20)
            ->withQueryString();

        return view('products', compact('categories', 'products', 'countries', 'absMin', 'absMax', 'currMin', 'currMax'));
    }

    /**
     * Get search suggestions.
     */
    public function getSuggestions(Request $request)
    {
        try {
            $query = trim($request->input('query', ''));

            if (strlen($query) < 2) {
                return response()->json(['suggestions' => []])
                    ->header('Cache-Control', 'no-store');
            }

            $cacheKey = Product::catalogCacheKey('suggestions:' . md5(mb_strtolower($query)));

            $suggestions = Cache::remember($cacheKey, 120, function () use ($query) {
                $results = collect();

                // 1. Products — name + sub_type
                $products = Product::visible()->where(function ($q) use ($query) {
                        $q->where('name', 'LIKE', "%{$query}%")
                          ->orWhere('sub_type', 'LIKE', "%{$query}%");
                    })
                    ->with('category:id,name')
                    ->orderByRaw("CASE WHEN name LIKE ? THEN 1 ELSE 2 END", ["%{$query}%"])
                    ->limit(5)
                    ->get(['id', 'name', 'slug', 'image', 'price', 'category_id']);

                foreach ($products as $product) {
                    $results->push([
                        'name'            => $product->name,
                        'category'        => $product->category?->name,
                        'formatted_price' => number_format($product->price, 2) . ' ₾',
                        'image'           => $product->image ? asset('storage/' . $product->image) : asset('images/no-image.jpg'),
                        'url'             => route('products.show', $product->slug),
                        'type'            => 'product',
                    ]);
                }

                // 2. Categories
                $categories = Category::where('name', 'LIKE', "%{$query}%")
                    ->whereNotNull('slug')
                    ->limit(3)
                    ->get(['id', 'name', 'slug', 'image']);

                foreach ($categories as $category) {
                    $results->push([
                        'name'            => $category->name,
                        'category'        => 'კატეგორია',
                        'formatted_price' => null,
                        'image'           => $category->image ? asset('storage/' . $category->image) : asset('images/category-default.jpg'),
                        'url'             => route('categories.show', $category->slug),
                        'type'            => 'category',
                    ]);
                }

                return $results->values()->all();
            });

            return response()->json(['suggestions' => $suggestions])
                ->header('Cache-Control', 'no-store');
        } catch (\Exception $e) {
            Log::error('Search suggestions error: ' . $e->getMessage());
            return response()->json(['suggestions' => []], 500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $product = Product::with('images')->findOrFail($id);
        $categories = Category::all();
        return view('admin.products_edit', compact('product', 'categories'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        $images = collect($product->variants)->pluck('image')->push($product->image)->filter();
        $product->delete();
        Storage::disk('public')->delete($images->all());

        return redirect()->route('admin.products.index')->with('success', 'პროდუქტი წარმატებით წაიშალა!');
    }

    /**
     * Display the specified product on the frontend.
     */
    public function show(Product $product)
    {
        abort_unless($product->is_visible, 404);
        $product->increment('views_count');
        $product->load('images');

        $similarProducts = Product::visible()->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->latest()
            ->limit(10)
            ->get();

        return view('product_show', compact('product', 'similarProducts'));
    }

    /**
     * Search products (frontend search).
     */
    public function search(Request $request)
    {
        $query     = trim($request->input('query', ''));
        $minPrice  = $request->input('min_price');
        $maxPrice  = $request->input('max_price');
        $country   = $request->input('country');
        $condition = $request->input('condition');
        $sort      = $request->input('sort', 'relevance');

        if ($query === '') {
            return redirect()->route('products');
        }

        // Split into individual words (≥2 chars) for AND-logic multi-word search
        $words = array_values(array_filter(
            array_map('trim', explode(' ', $query)),
            fn($w) => mb_strlen($w) >= 2
        ));
        if (empty($words)) {
            $words = [$query];
        }

        $productsQuery = Product::visible()->with('category')
            ->where(function ($q) use ($words) {
                foreach ($words as $word) {
                    $w = "%{$word}%";
                    $q->where(function ($inner) use ($w) {
                        $inner->where('name', 'LIKE', $w)
                              ->orWhereHas('category', fn($c) => $c->where('name', 'LIKE', $w))
                              ->orWhere('sub_type', 'LIKE', $w)
                              ->orWhere('description', 'LIKE', $w)
                              ->orWhere('features_text', 'LIKE', $w);
                    });
                }
            })
            ->when($minPrice,  fn($q) => $q->where('price', '>=', $minPrice))
            ->when($maxPrice,  fn($q) => $q->where('price', '<=', $maxPrice))
            ->when($country,   fn($q) => $q->where('supplier_country', $country))
            ->when($condition, fn($q) => $q->where('condition', $condition));

        if ($sort === 'relevance') {
            // Name match → highest relevance, description/features → lowest
            $like = "%{$query}%";
            $productsQuery->orderByRaw(
                "CASE
                    WHEN name LIKE ?       THEN 1
                    WHEN sub_type LIKE ?   THEN 2
                    WHEN description LIKE ? THEN 3
                    ELSE 4
                END",
                [$like, $like, $like]
            );
        } else {
            $productsQuery->orderBy('price', $sort === 'desc' ? 'desc' : 'asc');
        }

        $products  = $productsQuery->get();
        $countries = Product::visible()->distinct()->pluck('supplier_country')->filter();

        return view('products.search_results', compact('products', 'query', 'sort', 'minPrice', 'maxPrice', 'country', 'condition', 'countries'));
    }

    /**
     * Google Merchant Center XML product feed.
     */
    public function feed()
    {
        $products = Cache::remember(Product::catalogCacheKey('merchant_feed'), 60 * 60 * 6, function () {
            return Product::visible()->with('category')
                ->whereNotNull('image')
                ->get(['id', 'name', 'slug', 'description', 'price', 'image',
                       'condition', 'in_stock', 'supplier_country', 'category_id']);
        });

        $conditionMap = [
            'new'      => 'new',
            'like_new' => 'refurbished',
            'used'     => 'used',
        ];

        return response()
            ->view('products.feed', compact('products', 'conditionMap'))
            ->header('Content-Type', 'application/xml; charset=utf-8');
    }

    /**
     * Reset product views.
     */
    public function resetViews()
    {
        Product::query()->update(['views_count' => 0]);
        return redirect()->route('admin.products.index')->with('success', 'ყველა პროდუქტის ნახვა განულებულია!');
    }
}
