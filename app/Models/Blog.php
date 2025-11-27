<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Support\Str;




class Blog extends Model
{

    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'author',
        'publication_date',
        'content',
        'image',
    ];

    public static function newBlog($request){
        $blog = Blog::create([
            'title' => $request->title,
            'slug' => $request->slug ?? Str::slug($request->title),
            'author' => $request->author,
            'publication_date' => $request->publication_date,
            'content' => $request->content,
            'image' => null, // we will handle file upload separately
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            $imageName = time() . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('upload/blogs'), $imageName);
            $blog->update(['image' => $imageName]);
        }

        return $blog;
    }

    


    public static function updateBlog($request, $blog){
    // Update basic fields
    $blog->update([
        'title' => $request->title,
        'slug' => $request->slug ?? Str::slug($request->title),
        'author' => $request->author,
        'publication_date' => $request->publication_date,
        'content' => $request->content,
    ]);

    // Handle image upload
    if ($request->hasFile('image')) {
        // Optional: delete old image
        if ($blog->image && file_exists(public_path('upload/blogs/' . $blog->image))) {
            unlink(public_path('upload/blogs/' . $blog->image));
        }

        $imageName = time() . '_' . $request->file('image')->getClientOriginalName();
        $request->file('image')->move(public_path('upload/blogs'), $imageName);
        $blog->update(['image' => $imageName]);
    }

    return $blog;
   }


    public static function deleteBlog($blog){
    // Delete image if exists
    if ($blog->image && file_exists(public_path('upload/blogs/' . $blog->image))) {
        unlink(public_path('upload/blogs/' . $blog->image));
    }

    // Delete blog record
    $blog->delete();
   }


    
    
}