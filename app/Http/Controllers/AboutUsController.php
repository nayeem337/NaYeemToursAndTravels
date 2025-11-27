<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AboutUs;



class AboutUsController extends Controller
{

    public function index(){
        return view('admin.about_us.index');
    }



    public function store(Request $request){
    // 1. Validate request
       $validated = $request->validate([
        'title' => 'required|string|max:255',
        'slug' => 'nullable|string|max:255|unique:about_us,slug',
        'description' => 'nullable|string',
        'service_title' => 'nullable|string|max:255',
        'service_description' => 'nullable|string',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
    ]);

    // 2. Save About Us using model method
    AboutUs::newAboutUs($request);

    // 3. Redirect with success message
    return redirect('admin/about-us/list')->with('message', 'About Us added successfully!');
   }


   public function listAboutUs(){
      $aboutUs = AboutUs::all();
      return view('admin.about_us.listAboutUs', compact('aboutUs'));
    
    }


    public function editAboutUs($id){
    $about = AboutUs::findOrFail($id); // fetch About Us by ID
    return view('admin.about_us.edit', compact('about')); // use the same Blade as create
    }
    



    public function updateAboutUs(Request $request, $id){
    // 1. Validate request
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'slug' => 'nullable|string|max:255|unique:about_us,slug,' . $id,
        'description' => 'nullable|string',
        'service_title' => 'nullable|string|max:255',
        'service_description' => 'nullable|string',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
    ]);

    // 2. Update About Us using model method
    AboutUs::updateAboutUs($request, $id);

    // 3. Redirect with success message
    return redirect('admin/about-us/list')->with('message', 'About Us updated successfully!');
    }



    // public function delete($id){
    // $about = AboutUs::findOrFail($id);

    // // Delete image file if exists
    // if ($about->image && file_exists(public_path($about->image))) {
    //     unlink(public_path($about->image));
    // }

    // // Delete the About Us entry
    // $about->delete();

    // // Redirect back with success message
    // return redirect()->route('about-us.list')->with('message', 'About Us deleted successfully!');
    // }




    public function delete($id){
    // Call model method to delete About Us
    AboutUs::deleteAboutUs($id);

    // Redirect back with success message
    return redirect()->route('about-us.list')->with('message', 'About Us deleted successfully!');
    }

    
}