<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    /**
     * Display menus list.
     */
    public function index(): View
    {
        $menus = Menu::with('category')->latest()->paginate(15);
        return view('admin.menus.index', compact('menus'));
    }

    /**
     * Show create form.
     */
    public function create(): View
    {
        $categories = Category::where('is_active', true)->get();
        return view('admin.menus.create', compact('categories'));
    }

    /**
     * Store new menu.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'image_url' => 'nullable|url|max:2048',
            'is_available' => 'boolean',
        ]);

        // Handle image: file upload takes priority over URL
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('menus', 'public');
        } elseif ($request->filled('image_url')) {
            $validated['image'] = $request->input('image_url');
        }
        unset($validated['image_url']);

        $validated['is_available'] = $request->boolean('is_available', true);
        Menu::create($validated);

        return redirect()->route('admin.menus.index')
            ->with('success', 'Menu berhasil ditambahkan.');
    }

    /**
     * Show edit form.
     */
    public function edit(Menu $menu): View
    {
        $categories = Category::where('is_active', true)->get();
        return view('admin.menus.edit', compact('menu', 'categories'));
    }

    /**
     * Update menu.
     */
    public function update(Request $request, Menu $menu): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'image_url' => 'nullable|url|max:2048',
            'is_available' => 'boolean',
        ]);

        // Handle image: file upload takes priority over URL
        if ($request->hasFile('image')) {
            // Delete old local image (not URL)
            if ($menu->image && !str_starts_with($menu->image, 'http')) {
                Storage::disk('public')->delete($menu->image);
            }
            $validated['image'] = $request->file('image')->store('menus', 'public');
        } elseif ($request->filled('image_url')) {
            // Delete old local image if switching to URL
            if ($menu->image && !str_starts_with($menu->image, 'http')) {
                Storage::disk('public')->delete($menu->image);
            }
            $validated['image'] = $request->input('image_url');
        } elseif ($request->input('remove_image') === '1') {
            if ($menu->image && !str_starts_with($menu->image, 'http')) {
                Storage::disk('public')->delete($menu->image);
            }
            $validated['image'] = null;
        } else {
            // Keep existing image
            unset($validated['image']);
        }
        unset($validated['image_url']);

        $validated['is_available'] = $request->boolean('is_available', true);
        $menu->update($validated);

        return redirect()->route('admin.menus.index')
            ->with('success', 'Menu berhasil diperbarui.');
    }

    /**
     * Delete menu.
     */
    public function destroy(Menu $menu): RedirectResponse
    {
        // Delete image
        if ($menu->image) {
            Storage::disk('public')->delete($menu->image);
        }

        $menu->delete();

        return redirect()->route('admin.menus.index')
            ->with('success', 'Menu deleted successfully.');
    }
}
