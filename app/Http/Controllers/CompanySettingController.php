<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\CompanySetting;
use Illuminate\Support\Facades\Storage;




class CompanySettingController extends Controller
{
    
   /**
     * Show the form for editing the company settings.
     */

    public function edit(){
        $setting = CompanySetting::first(); // Assuming one record; adjust if multiple
        return view('admin.company-settings.edit', compact('setting'));
    }




    
    public function update(Request $request){
    $request->validate([
        'phone_number' => 'nullable|string|max:20',
        'email' => 'nullable|email',
        'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'address' => 'nullable|string',
        'website_link' => 'nullable|url',
        'facebook_link' => 'nullable|url',
        'twitter_link' => 'nullable|url',
        'instagram_link' => 'nullable|url',
        'linkedin_link' => 'nullable|url',
    ]);

    $setting = CompanySetting::firstOrCreate([]);

    if ($request->hasFile('logo')) {
        // Delete old logo if it exists and is not default
        if ($setting->logo && $setting->logo !== 'logos/default-logo.png' && file_exists(public_path($setting->logo))) {
            unlink(public_path($setting->logo));
        }

        // Create new folder based on date
        $folder = 'logos/' . date('Y/m/d');
        $folderPath = public_path($folder);
        if (!file_exists($folderPath)) {
            mkdir($folderPath, 0755, true); // recursive mkdir
        }

        // Move uploaded file
        $file = $request->file('logo');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move($folderPath, $filename);

        // Save relative path to DB
        $setting->logo = $folder . '/' . $filename;
    }

    $setting->update($request->except('logo'));

    return back()->with('message', 'Company Settings updated successfully!');
   }




    
}