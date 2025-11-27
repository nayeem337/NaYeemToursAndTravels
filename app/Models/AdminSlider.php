<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;


class AdminSlider extends Model
{
    

    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'short_description',
        'image',
    ];

    public static function newSlider($request){
        $slider = new AdminSlider($request->only([
            'title',
            'short_description',
        ]));

        // Generate slug if not provided
        if ($request->filled('slug')) {
            $slider->slug = Str::slug($request->slug);
        } else {
            $slider->slug = Str::slug($request->title) . '-' . time();
        }

        // Handle image upload
        if ($request->hasFile('image')) {
            $slider->image = self::uploadImage($request->file('image'), 'upload/sliders/');
        }

        $slider->save();
    }

    private static function uploadImage($image, $directory){
        $imageName = time() . '-' . $image->getClientOriginalName();
        $fullPath = public_path($directory);

        if (!file_exists($fullPath)) {
            mkdir($fullPath, 0777, true);
        }

        $image->move($fullPath, $imageName);

        return $directory . $imageName;
    }




    public static function updateSlider($request, $id){
    $slider = AdminSlider::findOrFail($id);

    // Update basic fields
    $slider->title = $request->title;
    $slider->short_description = $request->short_description;

    // Update slug if provided, else regenerate from title
    if ($request->filled('slug')) {
        $slider->slug = Str::slug($request->slug);
    } else {
        $slider->slug = Str::slug($request->title) . '-' . time();
    }

    // Handle image upload and replace old image if new one is provided
    if ($request->hasFile('image')) {
        // Delete old image if exists
        if ($slider->image && file_exists(public_path($slider->image))) {
            unlink(public_path($slider->image));
        }

        $slider->image = self::uploadImage($request->file('image'), 'upload/sliders/');
    }

    $slider->save();
}


public static function deleteSlider($id){
    $slider = AdminSlider::findOrFail($id);

    // Delete image if exists
    if ($slider->image && file_exists(public_path($slider->image))) {
        unlink(public_path($slider->image));
    }

    $slider->delete();
}



    
    
}