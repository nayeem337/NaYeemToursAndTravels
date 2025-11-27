<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PrivacyAndPolicy;

class PrivacyAndPolicyController extends Controller{
    

    

    public function index() {
        return view('admin.PrivacyAndPolicy.index');
    }


    
   public function store(Request $request){
      // 1. Validate request
     $validated = $request->validate([
        'title' => 'required|string|max:255',
        'slug' => 'nullable|string|max:255|unique:privacy_and_policies,slug',
        'description' => 'nullable|string',
      ]);

      // 2. Save Privacy & Policy using model method
      PrivacyAndPolicy::newPrivacyPolicy($request);

      // 3. Redirect with success message
      return redirect('admin/privacy-and-policy/list')
        ->with('message', 'Privacy And Policy added successfully!');

    }


    
   public function list(){
    // Get all privacy policies, latest first, with pagination
      $policies = PrivacyAndPolicy::latest()->paginate(10);

    // Return the admin view with policies
      return view('admin.PrivacyAndPolicy.list', compact('policies'));
   }



    public function edit($id){
      // Find the privacy policy by ID or fail
      $policy = PrivacyAndPolicy::findOrFail($id);

      // Return the edit view with the policy
      return view('admin.PrivacyAndPolicy.edit', compact('policy'));
    }





    public function update(Request $request, $id){
      // 1. Validate request
      $validated = $request->validate([
        'title'       => 'required|string|max:255',
        'slug'        => 'nullable|string|max:255|unique:privacy_and_policies,slug,' . $id,
        'description' => 'nullable|string',
      ]);

    // 2. Update using model method
     PrivacyAndPolicy::updatePrivacyPolicy($request, $id);

    // 3. Redirect with success message
     return redirect('admin/privacy-and-policy/list')
        ->with('message', 'Privacy And Policy updated successfully!');
    }
    

   public function delete($id){
   PrivacyAndPolicy::deletePolicy($id);

   return redirect()->back()->with('message', 'Privacy And Policy deleted successfully!');
    }


    
  }  