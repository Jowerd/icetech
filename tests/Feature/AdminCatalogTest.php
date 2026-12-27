<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCatalogTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Queue::fake();
        Storage::fake('public');
        config([
            'database.default' => 'catalog_test',
            'database.connections.catalog_test' => ['driver' => 'sqlite', 'database' => ':memory:'],
        ]);
        (require database_path('migrations/2025_03_13_121559_create_categories_table.php'))->up();
        (require database_path('migrations/2025_03_13_121614_create_products_table.php'))->up();
        Schema::table('categories', function (Blueprint $table) {
            $table->string('slug');
        });
        Schema::table('products', function (Blueprint $table) {
            foreach (['slug', 'condition', 'supplier_country', 'sub_type', 'features_text', 'video_link'] as $field) {
                $table->string($field)->nullable();
            }
            $table->boolean('in_stock');
            $table->integer('views_count')->default(0);
        });
        (require database_path('migrations/2026_04_30_000001_create_product_images_table.php'))->up();
        (require database_path('migrations/2026_12_27_000001_add_visibility_and_colors_to_products.php'))->up();
        (require database_path('migrations/2026_12_27_000002_generalize_product_variants.php'))->up();
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id');
            $table->boolean('is_approved');
            $table->timestamps();
        });
    }

    public function test_admin_can_add_a_category_and_an_in_stock_product_from_the_lists(): void
    {
        $this->get(route('admin.products.create'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.categories.create'))->assertRedirect(route('admin.login'));
        $this->actingAs(new Admin(), 'admin');

        $this->get(route('admin.categories.index'))->assertOk()->assertSee(route('admin.categories.create'));
        $this->get(route('admin.categories.create'))->assertOk()->assertSee(route('admin.categories.store'));
        $this->post(route('admin.categories.store'), ['name' => 'Freezers'])
            ->assertSessionHasNoErrors()->assertRedirect(route('admin.categories.index'));
        $this->get(route('admin.categories.index'))->assertOk()->assertSee('Freezers');

        $this->get(route('admin.products.index'))->assertOk()->assertSee(route('admin.products.create'));
        $this->get(route('admin.products.create'))->assertOk()->assertSee('Freezers')->assertSee('name="in_stock"', false);
        $this->post(route('admin.products.store'), [
            'category_id' => Category::sole()->id,
            'name' => 'Test freezer',
            'price' => 850,
            'description' => '',
            'supplier_country' => 'DE',
            'condition' => 'new',
            'in_stock' => '1',
        ])->assertSessionHasNoErrors()->assertRedirect(route('admin.products.index'));
        $this->assertTrue(Product::sole()->in_stock);
        $this->assertTrue(Product::sole()->is_visible);
        $this->get(route('admin.products.index'))->assertOk()->assertSee('Test freezer')->assertSee('Freezers');
    }

    public function test_hiding_a_product_removes_it_from_storefront_and_cached_results_until_restored(): void
    {
        $category = Category::create(['name' => 'Freezers']);
        $product = Product::create([
            'category_id' => $category->id, 'name' => 'Polar X1', 'price' => 125,
            'supplier_country' => 'DE', 'condition' => 'new', 'image' => 'test.webp', 'in_stock' => true,
        ]);
        $toggle = route('admin.products.visibility', $product);
        $url = route('products.show', $product->slug);
        $compare = '/compare?ids='.$product->id;
        $this->patch($toggle, ['is_visible' => 0])->assertRedirect(route('admin.login'));
        $this->get($url)->assertOk()->assertDontSee('class="product-variants"', false);
        $this->get('/products/feed.xml')->assertOk()->assertSee('Polar X1');
        $this->postJson('/api/products/suggestions', ['query' => 'Polar'])->assertJsonCount(1, 'suggestions');
        $this->actingAs(new Admin(), 'admin')->patch($toggle, ['is_visible' => 0])->assertSessionHasNoErrors();
        $this->get('/admin/products')->assertOk()->assertSee('Polar X1')->assertSee('დამალულია')->assertSee('გამოჩენა');
        $this->get('/admin/products/'.$product->id.'/edit')->assertOk()->assertSee('Polar X1');
        $this->get($url)->assertNotFound();
        foreach (['/products', '/products/search?query=Polar', '/categories/freezers', $compare, '/products/feed.xml'] as $page) {
            $this->get($page)->assertOk()->assertDontSee('Polar X1');
        }
        $this->getJson($compare)->assertExactJson([]);
        $this->postJson('/api/products/suggestions', ['query' => 'Polar'])->assertJsonCount(0, 'suggestions');
        $this->assertTrue($product->refresh()->in_stock);
        $this->assertSame(1, $product->views_count);
        $this->patchJson($toggle, ['is_visible' => 1])->assertOk()->assertExactJson(['is_visible' => true]);
        $this->get($url)->assertOk();
        $this->getJson($compare)->assertExactJson([$product->id]);
        $this->get('/products/feed.xml')->assertSee('Polar X1');
    }

    public function test_visibility_and_product_edits_preserve_legacy_data_without_exposing_it(): void
    {
        $this->actingAs(new Admin(), 'admin');
        $data = [
            'category_id' => Category::create(['name' => 'Ice'])->id, 'name' => 'Cooler',
            'price' => 100, 'supplier_country' => 'DE', 'condition' => 'new', 'in_stock' => true,
        ];
        $variants = [['id' => 'blue', 'name' => 'Blue', 'hex' => '#0000ff', 'image' => 'saved.webp']];
        Storage::disk('public')->put('saved.webp', 'saved');
        $this->assertFalse(Schema::hasColumn('products', 'variants'));
        $this->assertFalse(Schema::hasColumn('products', 'color_variants'));
        Schema::table('products', fn (Blueprint $table) => $table->json('variants')->nullable());
        $product = Product::create($data);
        $product->forceFill(['variants' => json_encode($variants)])->save();
        foreach (['/admin/products/create', route('admin.products.edit', $product)] as $url) {
            $this->get($url)->assertOk()->assertSee('name="is_visible"', false)
                ->assertDontSee('variant-editor')->assertDontSee('admin-variants.js');
        }
        foreach (['/products', '/products/cooler'] as $url) {
            $this->get($url)->assertOk()->assertDontSee('saved.webp')
                ->assertDontSee('card-colors')->assertDontSee('product-variants');
        }
        $this->put(route('admin.products.update', $product), $data + ['variants_present' => 1, 'variants' => []])
            ->assertSessionHasNoErrors();
        $this->patchJson(route('admin.products.visibility', $product), ['is_visible' => 0])
            ->assertOk()->assertExactJson(['is_visible' => false]);
        $this->assertSame($variants, json_decode($product->refresh()->variants, true));
        Storage::disk('public')->assertExists('saved.webp');
    }
}
