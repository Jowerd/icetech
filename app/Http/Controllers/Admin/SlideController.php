<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Slide;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SlideController extends Controller
{
    public function index()
    {
        $slides = Slide::orderBy('order')->orderBy('id')->get();
        return view('admin.slides.index', compact('slides'));
    }

    public function create()
    {
        $slide = new Slide(['order' => min(255, (Slide::max('order') ?? -1) + 1)]);
        return view('admin.slides.form', compact('slide'));
    }

    private function slideData(Request $request): array
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
            'button_text' => 'nullable|string|max:100',
            'button_url'  => ['nullable', 'string', 'max:255', 'regex:~^(?:/(?!/)|https?://|#)~i'],
            'order'       => 'nullable|integer|min:0|max:255',
            'is_active'   => 'nullable|boolean',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ], [
            'button_url.regex' => 'გამოიყენეთ შიდა ბმული / ნიშნით ან სრული მისამართი https:// პრეფიქსით.',
            'image.max' => 'სურათის ზომა არ უნდა აღემატებოდეს 4 მბ-ს.',
        ]);

        $data['order'] = $data['order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active');
        unset($data['image']);
        if ($request->hasFile('image')) {
            $data['image'] = (new ImageService())->storeAsWebp($request->file('image'), 'slides');
        }

        return $data;
    }

    public function store(Request $request)
    {
        Slide::create($this->slideData($request));

        return redirect()->route('admin.slides.index')->with('success', 'სლაიდი წარმატებით დაემატა!');
    }

    public function edit(Slide $slide)
    {
        return view('admin.slides.form', compact('slide'));
    }

    public function update(Request $request, Slide $slide)
    {
        $previousImage = $slide->image;
        $slide->update($this->slideData($request));

        if ($previousImage && $previousImage !== $slide->image) {
            Storage::disk('public')->delete($previousImage);
        }

        return redirect()->route('admin.slides.index')->with('success', 'სლაიდი წარმატებით განახლდა!');
    }

    public function destroy(Slide $slide)
    {
        if ($slide->image) {
            Storage::disk('public')->delete($slide->image);
        }
        $slide->delete();

        return redirect()->route('admin.slides.index')->with('success', 'სლაიდი წაიშალა!');
    }
}
