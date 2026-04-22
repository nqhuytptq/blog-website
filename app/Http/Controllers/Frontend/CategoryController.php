<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Categories;
use App\Models\Posts;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function show($id)
    {
        $category = Categories::find($id);
        if ($category == null || $category->status == 0) {
            return redirect('/');
        }

        $categories = Categories::where('status', 1)->get();

            $posts = Posts::where('status', 1)
            ->where('category_id', $id)
          ->orderBy('created_at', 'desc')
            ->paginate(8);

        return view('list', [
            'category' => $category,
          'categories' => $categories,
            'posts' => $posts
        ]);
    }
}
