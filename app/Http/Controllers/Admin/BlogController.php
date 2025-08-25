<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;
use App\Http\Requests\BlogRequest;
use Illuminate\Support\Facades\Auth;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $blogs = Blog::paginate(5);
        return view('admin.blog.blog', compact('blogs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.blog.add-blog');
    }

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

        Blog::create([
            'title'       => $request->title,
            'image'       => $imageName,
            'description' => $request->description,
            'content'     => $request->content,
            'author'      => $author,
        ]);

        return redirect()->route('admin.blog')->with('success', 'Blog created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id) {}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $blog = Blog::find($id);
        if (!$blog) {
            return view('admin.blog');
        }
        return view('admin.blog.update-blog', compact('blog'));
    }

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

        return redirect()->route('admin.blog')->with('success', 'Blog updated successfully!');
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

        return redirect()->route('admin.blog')->with('success', 'Blog deleted successfully!');
    }
}
