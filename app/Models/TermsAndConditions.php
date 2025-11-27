<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Support\Str;



class TermsAndConditions extends Model
{
    
    use HasFactory;

    protected $fillable = [
        'title',
         'slug',
          'description'
        ];

    public static function newTermsAndConditions($request)
    {
        self::create([
            'title' => $request->title,
            'slug' => $request->slug ?? Str::slug($request->title),
            'description' => $request->description,
        ]);
    }




    public static function updateTermsAndConditions($request, $id){
    $term = TermsAndConditions::findOrFail($id);

    $term->update([
        'title' => $request->title,
        'slug' => $request->slug ?? \Illuminate\Support\Str::slug($request->title),
        'description' => $request->description,
    ]);
    
   }



    
}