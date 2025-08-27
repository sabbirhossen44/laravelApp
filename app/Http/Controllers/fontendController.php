<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use App\Repositories\CategoryRepository;
use Illuminate\Http\Request;

class fontendController extends Controller
{
    public function index()
    {
          return view('welcome');
    }
    public function about()
    {
        return view('about');
    }
    public function category()
    {
        $categories = Category::all();
        return view('category', compact('categories'));
    }
    public function create()
    {
        return view('add');
    }
    public function storeCategory(CategoryRequest $request){
        $category = CategoryRepository::storeByRequest($request);
        return to_route('category')->withSuccess('Category Created successful!');
    }

    public function edit(Category $category){
        return view('edit', compact('category'));
    }

    public function update(CategoryRequest $request, Category $category){
        $category = CategoryRepository::updateByRequest($request, $category);
        return to_route('category')->withSuccess('Category Updated Successful!');
    }
}
