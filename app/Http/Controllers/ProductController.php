<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::with('category')->get();
        return view('admin.products', compact('products'));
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
        // 1. ვალიდაცია
        $validatedData = $request->validate([
            'category_id'        => 'required|exists:categories,id',
            'name'               => 'required|string|max:255',
            'description'        => 'nullable|string',
            'features_text'      => 'nullable|string',
            'price'              => 'required|numeric|min:0',
            'supplier_country'   => 'required|string|max:255',
            'condition'          => 'required|in:new,like_new,used',
            'image'              => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'video_link'         => 'nullable|url|max:255',
            'sub_type'           => 'nullable|string|max:255',
            'gallery_images'     => 'nullable|array|max:10',
            'gallery_images.*'   => 'image|mimes:jpeg,png,jpg,gif,webp|max:4096',
        ]);

        $service = new ImageService();

        // 2. მთავარი სურათი
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $service->storeAsWebp($request->file('image'), 'products');
        }

        // 3. პროდუქტის შექმნა
        $product = Product::create([
            'category_id'      => $validatedData['category_id'],
            'name'             => $validatedData['name'],
            'description'      => $validatedData['description'],
            'features_text'    => $validatedData['features_text'] ?? null,
            'price'            => $validatedData['price'],
            'supplier_country' => $validatedData['supplier_country'],
            'condition'        => $validatedData['condition'],
            'in_stock'         => $request->has('in_stock'),
            'video_link'       => $validatedData['video_link'] ?? null,
            'sub_type'         => $validatedData['sub_type'] ?? null,
            'image'            => $imagePath,
        ]);

        // 4. გალერეის სურათები
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $i => $file) {
                \App\Models\ProductImage::create([
                    'product_id' => $product->id,
                    'image'      => $service->storeAsWebp($file, 'products'),
                    'sort_order' => $i,
                ]);
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'პროდუქტი წარმატებით დაემატა!');
    }

    /**
     * Compare selected products.
     */
    public function compare(Request $request)
    {
        $ids = array_filter(array_map('intval', explode(',', $request->input('ids', ''))));
        $products = Product::with('category')
            ->whereIn('id', $ids)
            ->whereNotNull('slug')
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
        $countries  = Product::whereNotNull('slug')->distinct()->pluck('supplier_country')->filter();

        $absMin = 0;
        $absMax = Product::whereNotNull('slug')->max('price') ?? 10000;

        $currMin = $request->input('min_price', $absMin);
        $currMax = $request->input('max_price', $absMax);

        $products = Product::with('category')
            ->whereNotNull('slug')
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

            $cacheKey = 'search_suggestions_' . mb_strtolower($query);

            $suggestions = Cache::remember($cacheKey, 120, function () use ($query) {
                $results = collect();

                // 1. Products — name + sub_type
                $products = Product::where(function ($q) use ($query) {
                        $q->where('name', 'LIKE', "%{$query}%")
                          ->orWhere('sub_type', 'LIKE', "%{$query}%");
                    })
                    ->whereNotNull('slug')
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
                ->header('Cache-Control', 'public, max-age=120');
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
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // 1. ვალიდაცია
        $validatedData = $request->validate([
            'category_id'       => 'required|exists:categories,id',
            'name'              => 'required|string|max:255',
            'description'       => 'nullable|string',
            'features_text'     => 'nullable|string', // ✅ ცვლილება: features-ის ნაცვლად
            'price'             => 'required|numeric|min:0',
            'supplier_country'  => 'required|string|max:255',
            'condition'         => 'required|in:new,like_new,used',
            'image'             => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'video_link'        => 'nullable|url|max:255',
            'sub_type'          => 'nullable|string|max:255',
        ]);
        
        $product = Product::findOrFail($id);
        
        // 2. სურათის ატვირთვა/განახლება
        $imagePath = $product->image;
        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $imagePath = (new ImageService())->storeAsWebp($request->file('image'), 'products');
        }

        // ❌ ძველი მახასიათებლების დამუშავების ლოგიკა წაშლილია
        
        // 3. პროდუქტის განახლება
        $product->update([
            'category_id'       => $validatedData['category_id'],
            'name'              => $validatedData['name'],
            'description'       => $validatedData['description'],
            'features_text'     => $validatedData['features_text'],
            'price'             => $validatedData['price'],
            'supplier_country'  => $validatedData['supplier_country'],
            'condition'         => $validatedData['condition'],
            'in_stock'          => $request->has('in_stock'),
            'video_link'        => $validatedData['video_link'],
            'sub_type'          => $validatedData['sub_type'],
            'image'             => $imagePath,
        ]);
        
        return redirect()->route('admin.products.index')->with('success', 'პროდუქტი წარმატებით განახლდა!');
    }
    
    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        
        $product->delete();
        
        return redirect()->route('admin.products.index')->with('success', 'პროდუქტი წარმატებით წაიშალა!');
    }
    
    /**
     * Display the specified product on the frontend.
     */
    public function show(Product $product)
    {
        $product->increment('views_count');
        $product->load('images');

        $similarProducts = Product::where('category_id', $product->category_id)
            ->whereNotNull('slug')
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

        $productsQuery = Product::with('category')
            ->whereNotNull('slug')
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
        $countries = Product::whereNotNull('slug')->distinct()->pluck('supplier_country')->filter();

        return view('products.search_results', compact('products', 'query', 'sort', 'minPrice', 'maxPrice', 'country', 'condition', 'countries'));
    }

    /**
     * Google Merchant Center XML product feed.
     */
    public function feed()
    {
        $products = Cache::remember('merchant_feed', 60 * 60 * 6, function () {
            return Product::with('category')
                ->whereNotNull('slug')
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