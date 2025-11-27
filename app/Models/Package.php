<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


use Illuminate\Support\Str;
use App\Models\Package; 


class Package extends Model
{
    
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'title',
        'duration',
        'price',
        'discount',
        'hotel_name',
        'facilities',
        'short_description',
        'long_description',
        'iconic_photo',
        'cover_image',
        'other_image_1',
        'other_image_2',
    ];

    public static function newPackage($request)
    {
        
        $package = new Package($request->only([
            'category_id',
            'name',
            'slug',
            'title',
            'duration',
            'price',
            'discount',
            'hotel_name',
            'facilities',
            'short_description',
            'long_description',
        ]));

        // Generate slug if not provided
        if ($request->filled('slug')) {
            $package->slug = Str::slug($request->slug);
        } else {
            $package->slug = Str::slug($request->name) . '-' . time();
        }

        // Save images
        if ($request->hasFile('iconic_photo')) {
            $package->iconic_photo = self::uploadImage($request->file('iconic_photo'), 'upload/package-images/iconic/');
        }

        if ($request->hasFile('cover_image')) {
            $package->cover_image = self::uploadImage($request->file('cover_image'), 'upload/package-images/cover/');
        }

        if ($request->hasFile('other_image_1')) {
            $package->other_image_1 = self::uploadImage($request->file('other_image_1'), 'upload/package-images/others/');
        }

        if ($request->hasFile('other_image_2')) {
            $package->other_image_2 = self::uploadImage($request->file('other_image_2'), 'upload/package-images/others/');
        }

        $package->save();
    }

    private static function uploadImage($image, $directory)
    {
        $imageName = time() . '-' . $image->getClientOriginalName();
        $fullPath = public_path($directory);

        if (!file_exists($fullPath)) {
            mkdir($fullPath, 0777, true);
        }

        $image->move($fullPath, $imageName);

        return $directory . $imageName;
    }




    public static function updatePackage($package, $request)
{
    $package->fill($request->only([
        'category_id',
        'name',
        'title',
        'duration',
        'price',
        'discount',
        'hotel_name',
        'facilities',
        'short_description',
        'long_description',
    ]));

    // Update slug if provided or regenerate
    if ($request->filled('slug')) {
        $package->slug = Str::slug($request->slug);
    } else {
        $package->slug = Str::slug($request->name) . '-' . time();
    }

    // Update images if new files are uploaded
    if ($request->hasFile('iconic_photo')) {
        $package->iconic_photo = self::uploadImage($request->file('iconic_photo'), 'upload/package-images/iconic/');
    }

    if ($request->hasFile('cover_image')) {
        $package->cover_image = self::uploadImage($request->file('cover_image'), 'upload/package-images/cover/');
    }

    if ($request->hasFile('other_image_1')) {
        $package->other_image_1 = self::uploadImage($request->file('other_image_1'), 'upload/package-images/others/');
    }

    if ($request->hasFile('other_image_2')) {
        $package->other_image_2 = self::uploadImage($request->file('other_image_2'), 'upload/package-images/others/');
    }

    $package->save();
}



    

    /**
     * Relation with Category
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    
}