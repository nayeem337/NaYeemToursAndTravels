<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Package;
use App\Models\Category;
use Illuminate\Support\Facades\Session;



class PackageController extends Controller
{
    
    
 public function index(){
    return view('admin.package.index');
  
}


 public function listPackages(){
     $packages = Package::all();
    return view('admin.package.listPackages', compact('packages'));
  
}


 public function editPackages($id){
    $categories = Category::all();
    $package = Package::findOrFail($id); // fetch a single package
   // $package = Package::all();
   return view('admin.package.editPackages', compact('package', 'categories'));
  
}



public function store(Request $request)
    {
        // Validate request
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:packages,slug',
            'title' => 'required|string|max:255',
            'duration' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'hotel_name' => 'nullable|string|max:255',
            'facilities' => 'nullable|string',
            'short_description' => 'nullable|string',
            'long_description' => 'nullable|string',
            'iconic_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'other_image_1' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'other_image_2' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Save new package
        Package::newPackage($request);

        return back()->with('message', 'Package info created successfully!');
    }


    

    public function update(Request $request, $id)
{
    $package = Package::findOrFail($id);

    // Validate request
    $validated = $request->validate([
        'category_id' => 'required|exists:categories,id',
        'name' => 'required|string|max:255',
        'slug' => 'nullable|string|max:255|unique:packages,slug,' . $package->id,
        'title' => 'required|string|max:255',
        'duration' => 'required|string|max:255',
        'price' => 'required|numeric|min:0',
        'discount' => 'nullable|numeric|min:0',
        'hotel_name' => 'nullable|string|max:255',
        'facilities' => 'nullable|string',
        'short_description' => 'nullable|string',
        'long_description' => 'nullable|string',
        'iconic_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'other_image_1' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'other_image_2' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    // Update package
    Package::updatePackage($package, $request);

    return back()->with('message', 'Package info updated successfully!');
}


public function delete($id)
{
    $package = Package::findOrFail($id);

    // Optionally delete images from server
    $images = ['iconic_photo', 'cover_image', 'other_image_1', 'other_image_2'];
    foreach ($images as $image) {
        if ($package->$image && file_exists(public_path($package->$image))) {
            unlink(public_path($package->$image));
        }
    }

    $package->delete();

    return back()->with('message', 'Package deleted successfully!');
}




    
}