<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;


use App\Models\Blog;
use Illuminate\Support\Str;



class BlogController extends Controller
{


    public function index() {
        return view('admin.blog.index');
    }

    

    public function store(Request $request){
    // 1. Validate request
     $validated = $request->validate([
        'title' => 'required|string|max:255',
        'slug' => 'nullable|string|max:255|unique:blogs,slug',
        'author' => 'nullable|string|max:255',
        'publication_date' => 'nullable|date',
        'content' => 'nullable|string',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    ]);

    // 2. Save Blog using model method
    Blog::newBlog($request);

    // 3. Redirect with success message
    return redirect('admin/blogs/list')->with('message', 'Blog added successfully!');
   }



   public function blogList() {
    // Get all blogs, newest first
    $blogs = Blog::latest()->get();

    // Return a view with the blogs
    return view('admin.blog.list', compact('blogs'));
  }
  

  
    public function editBlogs($id) {
    $blog = Blog::findOrFail($id);
    return view('admin.blog.edit', compact('blog'));
   }



   


   public function update(Request $request, $id){
    // Find the blog
    $blog = Blog::findOrFail($id);

    // 1. Validate request
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'slug' => 'nullable|string|max:255|unique:blogs,slug,' . $blog->id,
        'author' => 'nullable|string|max:255',
        'publication_date' => 'nullable|date',
        'content' => 'nullable|string',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    ]);

    // 2. Update Blog using model method
    Blog::updateBlog($request, $blog);

    // 3. Redirect with success message
    return redirect('admin/blogs/list')->with('message', 'Blog updated successfully!');
   } 

   
   
   public function delete($id){
      $blog = Blog::findOrFail($id);

      // Use the model method to delete
      Blog::deleteBlog($blog);

     return redirect('admin/blogs/list')->with('message', 'Blog deleted successfully!');
  }


   


    
}