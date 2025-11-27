<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;


use App\Models\ContactUs;



class ContactUsController extends Controller{
    


   
   public function index(){
    // Fetch contact messages with pagination (10 per page)
    $contacts = ContactUs::latest()->paginate(10);

    return view('admin.contactList.index', compact('contacts'));
   }



    
   public function store(Request $request){
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'comment' => 'nullable|string',
        ]);

        ContactUs::create($validated);

        return redirect()->back()->with('success', 'Your message has been saved!');
    }



    public function delete($id){
    $contact = ContactUs::findOrFail($id);
    $contact->delete();

    return redirect()->route('contact.info')->with('message', 'Contact deleted successfully!');
   }



    
}