<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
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

    public function test_disabled_variants_are_not_displayed_or_overwritten_by_product_edits(): void
    {
        $this->actingAs(new Admin(), 'admin');
        $data = [
            'category_id' => Category::create(['name' => 'Ice'])->id, 'name' => 'Cooler',
            'price' => 100, 'supplier_country' => 'DE', 'condition' => 'new', 'in_stock' => true,
        ];
        $variants = [['id' => 'blue', 'name' => 'Blue', 'hex' => '#0000ff', 'image' => 'saved.webp']];
        Storage::disk('public')->put('saved.webp', 'saved');
        $product = Product::create($data + ['variants' => $variants]);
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
        $this->assertSame($variants, $product->refresh()->variants);
        Storage::disk('public')->assertExists('saved.webp');
    }

    public function test_existing_colors_open_as_a_group_and_can_be_saved_alongside_voltage(): void
    {
        config(['catalog.variants' => true]);
        $this->actingAs(new Admin(), 'admin');
        $data = [
            'category_id' => Category::create(['name' => 'Freezers'])->id, 'name' => 'Chiller',
            'price' => 850, 'supplier_country' => 'IT', 'condition' => 'new', 'in_stock' => true,
        ];
        $color = ['id' => 'old-id', 'name' => 'შავი', 'hex' => '#111111'];
        $product = Product::create($data + ['variants' => [$color + ['image' => 'original.webp']]]);
        $this->get(route('admin.products.edit', $product))->assertOk()
            ->assertSee('value="ფერი"', false)->assertSee('original.webp');
        $this->put(route('admin.products.update', $product), $data + ['variants' => [
            ['name' => 'ფერი', 'swatches' => '1', 'options' => [$color]],
            ['name' => 'ძაბვა', 'options' => [['name' => '220 V'], ['name' => '380 V']]],
        ]])->assertSessionHasNoErrors();
        $this->assertSame('original.webp', $product->refresh()->variants[0]['image']);
        $this->get('/products/chiller')->assertOk()->assertSee('შავი')->assertSee('380 V');
    }

    public function test_optional_groups_keep_their_photos_when_edited_and_remove_unused_files(): void
    {
        config(['catalog.variants' => true]);
        $this->actingAs(new Admin(), 'admin');
        $data = [
            'category_id' => Category::create(['name' => 'Freezers'])->id, 'name' => 'Cooler',
            'price' => 850, 'supplier_country' => 'IT', 'condition' => 'new', 'variants_present' => 1,
        ];
        $this->post('/admin/products', $data + ['is_visible' => 0, 'variants' => [
            ['name' => 'ფერი', 'swatches' => '1', 'options' => [
                ['name' => 'თეთრი', 'hex' => '#ffffff'],
                ['name' => 'შავი', 'hex' => '#111111', 'photo' => UploadedFile::fake()->image('black.jpg')],
            ]],
            ['name' => 'ძაბვა', 'options' => [
                ['name' => '220 V', 'photo' => UploadedFile::fake()->image('220.jpg')],
                ['name' => '380 V', 'photo' => UploadedFile::fake()->image('380.jpg')],
            ]],
        ]])->assertSessionHasNoErrors();
        $product = Product::sole();
        $this->assertFalse($product->is_visible);
        $this->assertCount(4, $product->variants);
        $this->assertCount(2, $product->variantGroups());
        [, $black, $low, $high] = $product->variants;
        $images = array_column([$black, $low, $high], 'image');
        Storage::disk('public')->assertExists($images);
        $edit = route('admin.products.update', $product);
        $this->get($edit.'/edit')->assertOk()->assertSee($black['image'])->assertSee($high['image']);
        $this->put($edit, $data + ['variants' => [
            ['name' => 'ფერი', 'swatches' => '1', 'options' => [['name' => 'Red', 'hex' => 'bad']]],
            ['name' => 'ძაბვა', 'options' => [['name' => '220 V'], ['name' => '220 V']]],
        ]])->assertSessionHasErrors(['variants.0.options.0.hex', 'variants.1.options']);
        $this->put($edit, $data + ['is_visible' => 1, 'variants' => [
            ['name' => 'ფერი', 'swatches' => '1', 'options' => [
                ['id' => $black['id'], 'name' => 'გრაფიტი', 'hex' => '#212121'],
            ]],
            ['name' => 'ძაბვა', 'options' => [
                ['id' => $high['id'], 'name' => '380 V'],
                ['id' => $low['id'], 'name' => '220 V', 'remove_photo' => '1'],
            ]],
            ['name' => 'მოცულობა', 'options' => [['name' => '80 ლ'], ['name' => '120 ლ']]],
        ]])->assertSessionHasNoErrors();
        $this->assertSame($high['image'], $product->refresh()->variants[1]['image']);
        Storage::disk('public')->assertMissing($low['image']);
        $this->get('/products/cooler')->assertOk()->assertSee('გრაფიტი')->assertSee($black['image'])
            ->assertSee('380 V')->assertSee($high['image'])->assertSee('80 ლ')->assertDontSee('თეთრი');
        $this->put($edit, $data)->assertSessionHasNoErrors();
        $this->assertNull($product->refresh()->variants);
        Storage::disk('public')->assertMissing($images);
    }
}
