<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Category;
use App\Models\Package;
use App\Models\AdminSlider;
use App\Models\Booking;
use App\Models\AboutUs;
use App\Models\TermsAndConditions;
use App\Models\PrivacyAndPolicy;
use App\Models\FAQ;
use App\Models\Blog;
use App\Models\CompanySetting;




class FrontEndController extends Controller{
    

    public function index(){
         // $sliders = AdminSlider::latest()->get();
         
         $sliders = AdminSlider::get();
         return view('frontend.home.index', compact('sliders'));
    }




// for ive error

//     public function index()
// {
//     // Get sliders
//     $sliders = AdminSlider::get();

//     // Get categories for dropdown
//     $categories = Category::all();

//     return view('frontend.home.index', compact('sliders', 'categories'));
// }


    

    
    // id based About Us
    
    public function aboutUs(){
    // Get the first About Us entry (or latest)
    $about = AboutUs::latest()->first();

    return view('frontend.home.aboutUs', compact('about'));
    }



  // Using Slug About Us Detail

    public function aboutUsDetail($slug){
    // Get About Us entry by slug
    $about = AboutUs::where('slug', $slug)->firstOrFail();

    return view('frontend.home.aboutUsDetail', compact('about'));
   }
    


     // Using Slug About Us Service Detail

    public function aboutUs_ServiceDetail($slug){
    $about = AboutUs::where('slug', $slug)->firstOrFail();
    return view('frontend.home.aboutUs_Service_Detail', compact('about'));
    }



    //slug

    // public function aboutUs($slug){
    //    $about = AboutUs::where('slug', $slug)->firstOrFail();

    //    return view('frontend.home.aboutUs', compact('about'));
    // }





    public function contactUs() {
       $companySetting = CompanySetting::first();
       return view('frontend.home.contactUs', compact('companySetting'));
    }


    

  // Show packages by category
  
    public function packagesByCategory($slug){
      $category = Category::with('packages')->where('slug', $slug)->firstOrFail();
      return view('frontend.home.packages', compact('category'));
   }






// for ive error

// Show packages by category
// public function packagesByCategory($slug)
// {
//     // Current category with its packages
//     $category = Category::with('packages')->where('slug', $slug)->firstOrFail();

//     // Get all categories for dropdown
//     $categories = Category::all();

//     return view('frontend.home.packages', compact('category', 'categories'));
// }





   public function blogs(){
   // this fetches all blogs
    $blogs = Blog::latest()->paginate(15); // show 3 blogs per page
    return view('frontend.home.blogs', compact('blogs'));
   }



   // Slug based Blog Details ->Read More Button
   
    public function blogDetail($slug){
       $blog = Blog::where('slug', $slug)->firstOrFail();    // Get blog by slug
       return view('frontend.home.singleBlogDetail', compact('blog'));
    }


    

   // ID based Blog Details ->Read More Button
   
  //    public function blogDetail($id){
  //      $blog = Blog::findOrFail($id); // Get single blog by ID
  //      return view('frontend.home.singleBlogDetail', compact('blog'));
 //    }
   



    // withOut SLUG

     public function termsAndConditions(){
    // Fetch the latest Terms & Conditions from DB
      $terms = TermsAndConditions::latest()->first();

     return view('frontend.home.termsandConditions', compact('terms'));
     }
  



    
   // slug
   
//    public function termsAndConditions($slug = null){
//     if ($slug) {
//         // Fetch by slug
//         $terms = \App\Models\TermsAndConditions::where('slug', $slug)->firstOrFail();
//     } else {
//         // No slug => fetch the latest
//         $terms = \App\Models\TermsAndConditions::latest()->firstOrFail();
//     }

//     return view('frontend.home.termsandConditions', compact('terms'));
// }  




   
    
    public function privacyAndPolicy(){
        // Get the latest privacy policy
      $policy = PrivacyAndPolicy::latest()->first();

       return view('frontend.home.privacyAndPolicy', compact('policy'));
    }



    public function faq(){
    // Fetch all FAQs from the database, newest first
    $faqs = FAQ::latest()->get();

    // Pass FAQs to the view
    return view('frontend.home.faq', compact('faqs'));
    }





    // public function bookNow(){
    //     $packages = Package::all();  // Fetch all packages from database
    // return view('frontend.home.bookNow', compact('packages'));
    // }

    

   public function bookNow($package_id = null) {
      $packages = Package::all();   // fallback if user wants to select
      $selectedPackage = null;

    if($package_id) {
        $selectedPackage = Package::find($package_id);
        if(!$selectedPackage) {
            return redirect()->route('book.now'); // fallback if package not found
        }
    }

    return view('frontend.home.bookNow', compact('packages', 'selectedPackage'));
   }



    public function store(Request $request){
    // 1. Validate request
    $validated = $request->validate([
        'name' => [
            'required',
            'string',
            'min:2',
            'max:255',
            'regex:/^[a-zA-Z\s]+$/', // Only letters and spaces
        ],
        'phone' => [
            'required',
            'string',
            'max:20',
            'regex:/^(\+?\d{1,3}[- ]?)?\d{7,15}$/', // Allows +880..., 017..., etc.
        ],
        'package' => [
            'required',
            'integer',
            'exists:packages,id',
        ],
    ], [
        // Custom error messages (optional)
        'name.regex'   => 'Name may only contain letters and spaces.',
        'phone.regex'  => 'Enter a valid phone number.',
        'package.exists' => 'Selected package does not exist.',
    ]);

    // 2. Save booking using model method
    Booking::newBooking($request);

    // 3. Redirect with success message
    return redirect()->back()->with('message', 'Booking submitted successfully!');
    }




   // Store booking
    // public function store(Request $request){
    //     // 1. Validate request
    //       $validated = $request->validate([
    //         'name'     => 'required|string|max:255',
    //         'phone'    => 'required|string|max:20',
    //         'package'  => 'required|exists:packages,id',
    //     ]);

    //     // 2. Save booking using model method
    //     Booking::newBooking($request);

    //     // 3. Redirect with success message
    //     return redirect()->back()->with('message', 'Booking submitted successfully!');
    // }


    
    public function packageDetails($slug){
    // Get the main package or throw 404
        $package = Package::where('slug', $slug)->firstOrFail();

    // Get 3 latest other packages (excluding current one)
        $otherPackages = Package::where('slug', '!=', $slug)
        ->latest()   
        ->take(3)
        ->get();

    return view('frontend.home.packageDetails', compact('package', 'otherPackages'));
   }



   
}