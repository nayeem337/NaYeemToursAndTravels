<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TermsAndConditions;

class TermsAndConditionsController extends Controller
{
    
    public function index() {
        return view('admin.TermsAndConditions.index');
    }


    
    public function store(Request $request){
    // 1. Validate request
     $validated = $request->validate([
        'title' => 'required|string|max:255',
        'slug' => 'nullable|string|max:255|unique:terms_and_conditions,slug',
        'description' => 'nullable|string',
    ]);

    // 2. Save Terms & Conditions using model method
     TermsAndConditions::newTermsAndConditions($request);

    // 3. Redirect with success message
     return redirect('admin/terms-and-conditions/list')->with('message', 'Terms And Conditions added successfully!');
     
   }


    // Display all Terms & Conditions
    public function list() {
        $terms = TermsAndConditions::latest()->paginate(10); // paginate if needed
        return view('admin.TermsAndConditions.list', compact('terms'));
    }




    public function edit($id) {
        $term = TermsAndConditions::findOrFail($id);
        return view('admin.TermsAndConditions.edit', compact('term'));
    }




    public function update(Request $request, $id){
    // 1. Validate request
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'slug' => 'nullable|string|max:255|unique:terms_and_conditions,slug,' . $id,
        'description' => 'nullable|string',
    ]);

    // 2. Update Terms & Conditions using model method
    TermsAndConditions::updateTermsAndConditions($request, $id);

    // 3. Redirect with success message
    return redirect('admin/terms-and-conditions/list')->with('message', 'Terms And Conditions updated successfully!');
    }
    



    public function delete($id){
    $term = TermsAndConditions::findOrFail($id);
    $term->delete();

    return redirect()->route('terms-and-conditions.list')->with('message', 'Terms & Conditions deleted successfully!');
    }



    
}