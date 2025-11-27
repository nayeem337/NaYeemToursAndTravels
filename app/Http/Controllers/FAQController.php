<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\FAQ;


class FAQController extends Controller
{
    
    public function index() {
        return view('admin.faq.index');
    }



    public function store(Request $request){
        // 1. Validate request
        $validated = $request->validate([
            'question' => 'required|string|max:255',
            'answer'   => 'nullable|string',
        ]);

        // 2. Save FAQ using model method
        FAQ::newFAQ($request);

        // 3. Redirect with success message
        return redirect('admin/faq/list')->with('message', 'FAQ added successfully!');
    }


     public function list(){
        // Get all FAQs from the model
        $faqs = FAQ::all(); // or FAQ::latest()->get() to get newest first

        // Return a view with the FAQs
        return view('admin.faq.list', compact('faqs'));
    }


     public function edit($id){
        // 1. Get the FAQ by ID
        $faq = FAQ::findOrFail($id);

        // 2. Return the edit view with the FAQ
        return view('admin.faq.edit', compact('faq'));
    }



    public function update(Request $request, $id){
    // 1. Validate request
    $validated = $request->validate([
        'question' => 'required|string|max:255',
        'answer'   => 'nullable|string',
    ]);

    // 2. Update FAQ using model method
    FAQ::updateFAQ($request, $id);

    // 3. Redirect with success message
    return redirect('admin/faq/list')->with('message', 'FAQ updated successfully!');
  }



   public function delete($id){
    // 1. Delete FAQ using model method
    FAQ::deleteFAQ($id);

    // 2. Redirect back with success message
    return redirect('admin/faq/list')->with('message', 'FAQ deleted successfully!');
   }


    
}