<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;
use App\Models\Rating;
use App\Http\Requests\BlogRequest;
use Illuminate\Support\Facades\Auth;

class BlogListController extends Controller
{
    /**
     * Display a listing of the resource.
     */


    public function index()
    {
        $blogs = Blog::latest()->paginate(3);
        foreach ($blogs as $blog) {
            $blog->avg_rate = round($blog->ratings()->avg('rate'), 1); // Tính điểm trung bình
            $blog->user_rate = Auth::check()
                ? $blog->ratings()->where('user_id', Auth::id())->value('rate') // Người dùng đã đánh mấy sao
                : null;
        }
        return view('frontend.blog.blog-list', compact('blogs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(BlogRequest $request) {}

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $blog = Blog::findOrFail($id);
        $blog->avg_rate = round($blog->ratings()->avg('rate'), 1);
        $blog->user_rate = Auth::check()
            ? $blog->ratings()->where('user_id', Auth::id())->value('rate')
            : null;
        $previous = Blog::where('id', '<', $blog->id)->orderBy('id', 'desc')->first();
        $next = Blog::where('id', '>', $blog->id)->orderBy('id')->first();

        return view('frontend.blog.blog-detail', compact('blog', 'previous', 'next'));
    }
    // 
    public function ajaxRate(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'Bạn chưa đăng nhập'], 401);
        }

        $request->validate([
            'rate' => 'required|integer|min:1|max:5',
            'id_blog' => 'required|exists:blogs,id',
        ]);

        Rating::create([
            'user_id' => Auth::id(),
            'blog_id' => $request->id_blog,
            'rate'    => $request->rate
        ]);

        // Tính điểm trung bình
        $avg = Rating::where('blog_id', $request->id_blog)->avg('rate');
        $avgRounded = round($avg, 1); // Làm tròn 1 chữ số thập phân

        return response()->json([
            'success' => true,
            'average' => $avgRounded,
            'message' => 'Đánh giá thành công!',
        ]);
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id) {}

    /**
     * Update the specified resource in storage.
     */
    public function update(BlogRequest  $request, string $id) {}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id) {}
}
