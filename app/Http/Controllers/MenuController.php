<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MenuController extends Controller
{
    /**
     * Display menu list.
     */
    public function index(Request $request): View
    {
        $categories = Category::where('is_active', true)
            ->with(['menus' => function ($query) {
                $query->where('is_available', true);
            }])
            ->get();
        
        $menus = Menu::where('is_available', true)
            ->with('category')
            ->when($request->category_id, function ($query, $categoryId) {
                return $query->where('category_id', $categoryId);
            })
            ->get();
        
        return view('menu.index', compact('menus', 'categories'));
    }
}
