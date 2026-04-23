<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Posts;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    public function show($id)
    {
        $post = Posts::find($id);
        if ($post == null) {
            echo "Bài viết không tồn tại";
            die();
        }
        if ($post->status == 0) {
            echo "Bài viết đã bị ẩn";
            die;
        }

        $list_lien_quan = Posts::where(
            'category_id'
            ,
            $post->category_id
        )->orderBy('created_at', 'desc')->get();
        $array_lien_quan = [];
        $dem = 0;
        foreach ($list_lien_quan as $rp) {
            if ($rp->id != $post->id) {
                array_push($array_lien_quan, $rp);
                $dem++;
                if ($dem == 4) {
                    break;
                }
            }
        }

        $relatedPosts = collect($array_lien_quan);
        $all_posts = Posts::all();
        foreach (
            $all_posts as $bai_viet) {
            $bai_viet->like_posts_count = count(
                $bai_viet->likePosts
            );
        }
        $trendingPosts = $all_posts->sortByDesc('like_posts_count')
            ->take(4);

        $isLiked = false;
        if (Auth::check() == true) {
            $user = Auth::user();
            $danh_sach_like = $post->likePosts;
            foreach ($danh_sach_like as $nguoi_like) {
                if ($nguoi_like->id == $user->id) {
                    $isLiked = true;
                }
            }
        }
        $likeCount = count($post->likePosts);

        return view('view', [
            'post' => $post,
            'relatedPosts' => $relatedPosts,
            'trendingPosts' => $trendingPosts,
            'isLiked' => $isLiked,
            'likeCount' => $likeCount
        ]);
    }


    public function toggleLike(Request $request, $id)
    {
        if (Auth::check() == false) {
            return response()->json([
                'success' => false,
                'message' => 'Người dùng chưa đăng nhập',
            ]);
        }

        $post = Posts::find($id);
        $user_id = Auth::user()->id;
        $da_like_roi = false;

        $danh_sach_liker = $post->likePosts;
        foreach (
            $danh_sach_liker as $liker) {
            if ($liker->id == $user_id) {
                $da_like_roi = true;
            }
        }

        if ($da_like_roi == true) {
            $post->likePosts()
                ->detach($user_id);
            $liked = false;
        } else {
            $post->likePosts()->attach($user_id);
            $liked = true;
        }


        $likeCount = count($post->likePosts);
        if ($da_like_roi == true) {
            $likeCount = $likeCount
                - 1;
        } else {
            $likeCount = $likeCount + 1;
        }

        return response()->json([
            'success' => true,
            'liked' => $liked,
            'count' => $likeCount,
        ]);
    }
}
