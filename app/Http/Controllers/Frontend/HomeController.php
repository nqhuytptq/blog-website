<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Categories;
use App\Models\Posts;


class HomeController extends Controller
{
    public function index()
    {
        $categories = Categories::where('status', 1)->get();

        $tat_ca = Posts::where('status', 1)
            ->get();
        foreach ($tat_ca as $bai) {
            $bai->like_posts_count = count(
                $bai->likePosts
            );
        }


        $topPosts = $tat_ca->sortByDesc('like_posts_count')
            ->take(3);

        $videoCat = Categories::where('name', 'Video')->first();
        $videoPosts = [];
        if ($videoCat) {
            $videoPosts = Posts::where('status', 1)->where('category_id', $videoCat->id)
                ->orderBy('created_at', 'desc')->get();
        }

        $latestPosts = Posts::where('status', 1)
            ->orderBy('created_at', 'desc')
            ->paginate(6);

        return view('welcome', [
            'categories' => $categories,
            'bannerPosts' => $topPosts,
            'featuredPosts' => $topPosts,
            'videoPosts' => $videoPosts,
            'videoCat' => $videoCat,
            'latestPosts' => $latestPosts
        ]);
    }
}
