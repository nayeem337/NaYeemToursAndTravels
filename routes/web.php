<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FrontEndController;
use App\Http\Controllers\CategoryController;

use App\Http\Controllers\CompanySettingController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\AdminSliderController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AboutUsController;
use App\Http\Controllers\TermsAndConditionsController;
use App\Http\Controllers\PrivacyAndPolicyController;
use App\Http\Controllers\FAQController;
use App\Http\Controllers\ContactUsController;
use App\Http\Controllers\BlogController;



// Frontend Route

  Route::get('/', [FrontEndController::class, 'index'])->name('home');
  
  Route::get('/about-us', [FrontEndController::class, 'aboutUs'])->name('about.us'); // id
  
  // Route::get('/about-us/{slug}', [FrontEndController::class, 'aboutUs'])->name('about.us'); // slug


  // Using Slug About Us Details Read More button 
  Route::get('/about-us/{slug}', [FrontEndController::class, 'aboutUsDetail'])->name('about.us.detail'); 

  
  // Using Slug About Us Service Detail
  Route::get('/about-us-service/{slug}', [FrontEndController::class, 'aboutUs_ServiceDetail'])->name('about.us.service.detail'); 

  



  
  Route::get('/contact-us', [FrontEndController::class, 'contactUs'])->name('contact.us');

  // POST route for saving contact form
  Route::post('/contact-us-submit', [ContactUsController::class, 'store'])->name('contact.submit');
  

  //Route::get('/package', [FrontEndController::class, 'packages'])->name('package');
  Route::get('/package/{slug}', [FrontEndController::class, 'packagesByCategory'])->name('package.category');
  

  
  Route::get('/blogs', [FrontEndController::class, 'blogs'])->name('blogs');
  Route::get('/blogs/{slug}', [FrontEndController::class, 'blogDetail'])->name('blog.detail'); // Slug based Blog Details ->Read More Button
  
  // Route::get('/blogs/{id}', [FrontEndController::class, 'blogDetail'])->name('blog.detail'); // ID based Blog Details ->Read More Button


  Route::get('/terms-and-conditions', [FrontEndController::class, 'termsandConditions'])->name('terms-and-conditions'); 


  // Route::get('/terms-and-conditions/{slug}', [FrontEndController::class, 'termsAndConditions'])
  //   ->name('terms-and-conditions'); // slug


  
  
  Route::get('/privacy-and-policy', [FrontEndController::class, 'privacyAndPolicy'])->name('privacy.and.policy');
  

  
  // Route::get('/book-now', [FrontEndController::class, 'bookNow'])->name('book.now'); // package id optional
  Route::get('/book-now/{package_id?}', [FrontEndController::class, 'bookNow'])->name('book.now'); // 
  


  Route::post('/book-now', [FrontEndController::class, 'store'])->name('booking.store'); //booking form submit
  
  Route::get('/faq', [FrontEndController::class, 'faq'])->name('faq');

  // Route::get('/package-details', [FrontEndController::class, 'packageDetails'])->name('package.details');
  Route::get('/package-details/{slug}', [FrontEndController::class, 'packageDetails'])->name('package.details');

 

// Frontend Route




 
//  ***** Backend Admin Routes ******

Route::prefix('admin')->middleware('auth')->group(function () {

    // Profile
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Dashboard

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Category Routes
    
    Route::get('/add-category', [CategoryController::class, 'index'])->name('category.add');
    Route::post('/category', [CategoryController::class, 'store'])->name('category.store');
    Route::get('/category/{id}/edit', [CategoryController::class, 'edit'])->name('category.edit');
    Route::post('/category/{id}', [CategoryController::class, 'update'])->name('category.update');
    Route::delete('/category/{id}', [CategoryController::class, 'destroy'])->name('category.destroy');

    // Package Routes
    
    Route::get('/packages', [PackageController::class, 'index'])->name('package.index');
    Route::post('/packages', [PackageController::class, 'store'])->name('package.store');
    Route::get('/packages/list', [PackageController::class, 'listPackages'])->name('packages.list');
    Route::get('/packages/{id}/edit', [PackageController::class, 'editPackages'])->name('package.edit');
    Route::post('/packages/{id}/update', [PackageController::class, 'update'])->name('package.update');
    Route::delete('/packages/{id}', [PackageController::class, 'delete'])->name('package.delete');


    // Blog

    Route::get('/blogs', [BlogController::class, 'index'])->name('blogs.index');
    Route::post('/blogs', [BlogController::class, 'store'])->name('blogs.store');
    Route::get('/blogs/list', [BlogController::class, 'blogList'])->name('blogs.list');
    Route::get('/blogs/{id}/edit', [BlogController::class, 'editBlogs'])->name('blogs.edit');
    Route::post('/blogs/{id}/update', [BlogController::class, 'update'])->name('blogs.update');
    Route::delete('/blogs/{id}', [BlogController::class, 'delete'])->name('blogs.delete');


    // Slider Routes
    
    Route::get('/slider', [AdminSliderController::class, 'index'])->name('slider.index');
    Route::post('/slider', [AdminSliderController::class, 'store'])->name('slider.store');
    Route::get('/sliders/list', [AdminSliderController::class, 'listSliders'])->name('sliders.list');
    Route::get('/slider/{id}/edit', [AdminSliderController::class, 'editSlider'])->name('slider.edit');
    Route::post('/slider/{id}', [AdminSliderController::class, 'updateSlider'])->name('slider.update');
    Route::delete('/slider/{id}', [AdminSliderController::class, 'delete'])->name('slider.delete');


    // Booking Info
    
    Route::get('/booking-info', [BookingController::class, 'index'])->name('booking.info');
    Route::delete('/booking-delete/{id}', [BookingController::class, 'delete'])->name('booking.delete');



     // Contact Info
    
    Route::get('/contact-info', [ContactUsController::class, 'index'])->name('contact.info');
    Route::delete('/contact-delete/{id}', [ContactUsController::class, 'delete'])->name('contact.delete');


    // About Us
    
    Route::get('/about-us', [AboutUsController::class, 'index'])->name('about-us.index');
    Route::post('/about-us', [AboutUsController::class, 'store'])->name('about-us.store');
    Route::get('/about-us/list', [AboutUsController::class, 'listAboutUs'])->name('about-us.list');
    Route::get('/about-us/{id}/edit', [AboutUsController::class, 'editAboutUs'])->name('about-us.edit');
    Route::post('/about-us/{id}', [AboutUsController::class, 'updateAboutUs'])->name('about-us.update');
    Route::delete('/about-us/{id}', [AboutUsController::class, 'delete'])->name('about-us.delete');



   // Terms and Conditions
   
    Route::get('/terms-and-conditions', [TermsAndConditionsController::class, 'index'])->name('terms-and-conditions.index');
    Route::post('/terms-and-conditions', [TermsAndConditionsController::class, 'store'])->name('terms-and-conditions.store');
    Route::get('/terms-and-conditions/list', [TermsAndConditionsController::class, 'list'])->name('terms-and-conditions.list');
    Route::get('/terms-and-conditions/{id}/edit', [TermsAndConditionsController::class, 'edit'])->name('terms-and-conditions.edit');
    Route::post('/terms-and-conditions/{id}', [TermsAndConditionsController::class, 'update'])->name('terms-and-conditions.update');
    Route::delete('/terms-and-conditions/{id}', [TermsAndConditionsController::class, 'delete'])->name('terms-and-conditions.delete');


    
    // Privacy And Policy

    Route::get('/privacy-and-policy', [PrivacyAndPolicyController::class, 'index'])->name('privacy-and-policy.index');
    Route::post('/privacy-and-policy', [PrivacyAndPolicyController::class, 'store'])->name('privacy-and-policy.store');
    Route::get('/privacy-and-policy/list', [PrivacyAndPolicyController::class, 'list'])->name('privacy-and-policy.list');
    Route::get('/privacy-and-policy/{id}/edit', [PrivacyAndPolicyController::class, 'edit'])->name('privacy-and-policy.edit');
    Route::post('/privacy-and-policy/{id}', [PrivacyAndPolicyController::class, 'update'])->name('privacy-and-policy.update');
    Route::delete('/privacy-and-policy/{id}', [PrivacyAndPolicyController::class, 'delete'])->name('privacy-and-policy.delete');


    
    // FAQ

    Route::get('/faq', [FAQController::class, 'index'])->name('faq.index');
    Route::post('/faq-add', [FAQController::class, 'store'])->name('faq.store');
    Route::get('/faq/list', [FAQController::class, 'list'])->name('faq.list');
    Route::get('/faq/{id}/edit', [FAQController::class, 'edit'])->name('faq.edit');
    Route::post('/faq/{id}', [FAQController::class, 'update'])->name('faq.update');
    Route::delete('/faq/{id}', [FAQController::class, 'delete'])->name('faq.delete');


    

    
    

    
    
    // Company Settings (Edit Seeder Data)
    
     Route::get('/company-settings-edit', [CompanySettingController::class, 'edit'])->name('company.settings');
     Route::put('/company-settings', [CompanySettingController::class, 'update'])->name('company-settings.update');

     

});


// Backend Admin Dashboard Route

require __DIR__.'/auth.php';