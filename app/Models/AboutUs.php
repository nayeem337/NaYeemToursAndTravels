<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;


class AboutUs extends Model
{
    
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'image',
        'description',
        'service_title',
        'service_description',
    ];

    public static function newAboutUs($request)
    {
        $about = new AboutUs();
        $about->title = $request->title;
        $about->slug = $request->slug ? Str::slug($request->slug) : Str::slug($request->title);
        $about->description = $request->description;
        $about->service_title = $request->service_title;
        $about->service_description = $request->service_description;

        // Handle image upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('upload/about-us'), $imageName);
            $about->image = 'upload/about-us/' . $imageName;
        }

        $about->save();
    }


    
    public static function updateAboutUs($request, $id){
        $about = AboutUs::findOrFail($id);

        $about->title = $request->title;
        $about->slug = $request->slug ?? \Str::slug($request->title);
        $about->description = $request->description;
        $about->service_title = $request->service_title;
        $about->service_description = $request->service_description;

    // Handle image upload
    if ($request->hasFile('image')) {
        // Delete old image if exists
        if ($about->image && file_exists(public_path($about->image))) {
            unlink(public_path($about->image));
        }
        $image = $request->file('image');
        $imageName = time() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path('upload/about-us'), $imageName);
        $about->image = 'upload/about-us/' . $imageName;
    }

    $about->save();
   }


   
   
   public static function deleteAboutUs($id){
    $about = AboutUs::findOrFail($id);

    // Delete image file if exists
    if ($about->image && file_exists(public_path($about->image))) {
        unlink(public_path($about->image));
    }

    // Delete the About Us entry
    $about->delete();
    }
    


   
}