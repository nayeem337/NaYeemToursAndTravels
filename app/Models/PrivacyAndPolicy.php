<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Support\Str;

class PrivacyAndPolicy extends Model
{

    use HasFactory;


    protected $fillable = [
    'title',
     'slug', 
     'description'
    ];

    public static function newPrivacyPolicy($request){
        self::create([
            'title' => $request->title,
            'slug' => $request->slug ?? Str::slug($request->title),
            'description' => $request->description,
        ]);
    }


    
   public static function updatePrivacyPolicy($request, $id){
    $policy = PrivacyAndPolicy::findOrFail($id);

    $policy->update([
        'title'       => $request->title,
        'slug'        => $request->slug ?? Str::slug($request->title),
        'description' => $request->description,
    ]);
   }



   public static function deletePolicy($id){
    $policy = PrivacyAndPolicy::findOrFail($id);
    $policy->delete();
  }

    

    
}