<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Slide;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SlideManagementTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config([
            'database.default' => 'slide_test',
            'database.connections.slide_test' => ['driver' => 'sqlite', 'database' => ':memory:'],
        ]);
        (require database_path('migrations/2026_03_31_142244_create_slides_table.php'))->up();
        Storage::fake('public');
    }

    public function test_admin_can_upload_sort_hide_and_remove_banners(): void
    {
        $this->get(route('admin.slides.create'))->assertRedirect(route('admin.login'));
        $this->actingAs(new Admin(), 'admin');
        $this->get(route('admin.slides.create'))->assertOk()->assertSee('name="image"', false);
        $this->post(route('admin.slides.store'), [
            'title' => 'Kitchen',
            'image' => UploadedFile::fake()->image('kitchen.jpg', 480, 200),
            'button_url' => '/products',
            'is_active' => '0',
            'order' => '1',
        ])->assertSessionHasNoErrors()->assertRedirect(route('admin.slides.index'));

        $slide = Slide::sole();
        $path = $slide->image;
        Storage::disk('public')->assertExists($path);
        $this->assertFalse($slide->is_active);
        $this->assertCount(0, Slide::active()->get());

        $this->put(route('admin.slides.update', $slide), [
            'title' => 'Kitchen',
            'order' => 1,
            'is_active' => '1',
        ])->assertSessionHasNoErrors();
        $this->assertSame($path, $slide->refresh()->image);
        $this->post(route('admin.slides.store'), [
            'title' => 'Freezers',
            'is_active' => '1',
            'order' => 0,
        ])->assertSessionHasNoErrors();
        $this->assertSame(['Freezers', 'Kitchen'], Slide::active()->pluck('title')->all());
        $this->get(route('admin.slides.index'))->assertOk()->assertSeeInOrder(['Freezers', 'Kitchen']);

        $this->put(route('admin.slides.update', $slide), [
            'title' => 'Kitchen',
            'is_active' => '0',
        ])->assertSessionHasNoErrors();
        $this->assertSame(['Freezers'], Slide::active()->pluck('title')->all());
        $this->delete(route('admin.slides.destroy', $slide))->assertRedirect(route('admin.slides.index'));
        Storage::disk('public')->assertMissing($path);
    }
}
