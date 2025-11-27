<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;


use App\Models\AdminSlider;



class AdminSliderController extends Controller
{
    

    public function index(){
        return view('admin.slider.index');
    }



     public function store(Request $request){
        // 1. Validate request
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:admin_sliders,slug',
            'short_description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        // 2. Save slider using model method
        AdminSlider::newSlider($request);

        // 3. Redirect with success message
        return redirect()->route('sliders.list')->with('message', 'Slider added successfully!');
    }
    

    public function listSliders(){
        $sliders = AdminSlider::all();
        return view('admin.slider.listSlider', compact('sliders'));
    }



    public function editSlider($id){
        $slider = AdminSlider::findOrFail($id);
        return view('admin.slider.edit', compact('slider'));
    }


    public function updateSlider(Request $request, $id){
    // Validate request
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'slug' => 'nullable|string|max:255|unique:admin_sliders,slug,' . $id,
        'short_description' => 'nullable|string',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
    ]);

    // Update slider using model method
    AdminSlider::updateSlider($request, $id);

    return redirect()->route('sliders.list')->with('message', 'Slider updated successfully!');
}



public function delete($id){
    AdminSlider::deleteSlider($id);

    return redirect()->route('sliders.list')->with('message', 'Slider deleted successfully!');
}



   
    
}