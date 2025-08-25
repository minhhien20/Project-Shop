<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;
use App\Models\Rating;
use App\Models\Comments;
use App\Http\Requests\BlogRequest;
use Illuminate\Support\Facades\Auth;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->middleware('auth:sanctum')->except(['index', 'show']);
    }

    public function index()
    {
        $blogs = Blog::paginate(5);
        return response()->json([
            'status' => 200,
            'data'   => $blogs
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(BlogRequest $request)
    {
        $author = Auth::check() ? Auth::user()->name : 'Admin';

        $imageName = null;
        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $image = $request->file('image');
            $imageName = time() . "_" . uniqid() . "." . $image->getClientOriginalExtension();
            $image->move(public_path('upload/admin/blog'), $imageName);
        }

        $blog =  Blog::create([
            'title'       => $request->title,
            'image'       => $imageName,
            'description' => $request->description,
            'content'     => $request->content,
            'author'      => $author,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Blog created successfully!',
            'data'    => $blog,
            'image_url' => $imageName
                ? asset('upload/admin/blog/' . $imageName)
                : asset('upload/admin/blog/default.jpg')
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $blog = Blog::find($id);
        $previous = Blog::where('id', '<', $blog->id)->orderBy('id', 'desc')->first();
        $next = Blog::where('id', '>', $blog->id)->orderBy('id')->first();
        if (!$blog) {
            return response()->json([
                'status' => false,
                'message' => 'Blog not found'
            ], 404);
        }
        return response()->json([
            'status' => true,
            'data'   => $blog,
            'previous' => $previous,
            'next' => $next
        ], 200);
    }

    public function rate(Request $request)
    {
        if (!Auth::check()) {
            return response()->json([
                'status' => false,
                'message' => 'User is not login',
            ], 400);
        }
        $request->validate([
            'rate' => 'required|integer|min:1|max:5',
            'id_blog' => 'required|exists:blog,id'
        ]);
        $rate = Rating::create([
            'user_id' => Auth::id(),
            'blog_id' => $request->id_blog,
            'rate' => $request->rate,
        ]);
        $avg = round((Rating::where('blog_id', $request->id_blog)->avg('rate')), 1);
        return response()->json([
            'status' => true,
            'rate' => $rate,
            'avage' => $avg
        ]);
    }
    public function comment(Request $request)
    {
        $comment = Comments::create([
            'blog_id' => $request->blog_id,
            'user_id' => Auth::id(),
            'content' => $request->content,
            'parent_id' => $request->parent_id,
        ]);

        $comment->load(['user', 'replies.user']);

        return response()->json([
            'comment' => $comment,
            'user' => Auth::user(),
            'avatar' => $comment->user->avatar
                ? asset('/upload/user/avatar/' . $comment->user->avatar)
                : asset('/upload/user/avatar/default.jpg')
        ]);
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id) {}

    /**
     * Update the specified resource in storage.
     */
    public function update(BlogRequest  $request, string $id)
    {
        $blog = Blog::findOrFail($id);

        $imageName = $blog->image;

        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            if ($blog->image && file_exists(public_path('upload/admin/blog/' . $blog->image))) {
                unlink(public_path('upload/admin/blog/' . $blog->image));
            }
            $image = $request->file('image');
            $imageName = time() . "_" . uniqid() . "." . $image->getClientOriginalExtension();
            $image->move(public_path('upload/admin/blog'), $imageName);
        }

        $blog->update([
            'title' => $request->title,
            'image' => $imageName,
            'description' => $request->description,
            'content' => $request->content,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Blog updated successfully!',
            'data'    => $blog,
            'image_url' => $imageName
                ? asset('upload/admin/blog/' . $imageName)
                : asset('upload/admin/blog/default.jpg')
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $blog = Blog::findOrFail($id);

        if ($blog->image && file_exists(public_path('upload/admin/blog/' . $blog->image))) {
            unlink(public_path('upload/admin/blog/' . $blog->image));
        }

        $blog->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Blog deleted successfully!'
        ]);
    }
}
