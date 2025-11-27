<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;




class FAQ extends Model
{
   
    use HasFactory;

    protected $fillable = [
        'question',
        'answer',
    ];

    /**
     * Save a new FAQ.
     */
    public static function newFAQ($request){
       FAQ::create([
            'question' => $request->question,
            'answer'   => $request->answer,
        ]);
    }



     /**
     * Update an existing FAQ by ID.
     */
    public static function updateFAQ($request, $id){
        $faq = FAQ::findOrFail($id);
        $faq->update([
            'question' => $request->question,
            'answer'   => $request->answer,
        ]);
    }



    public static function deleteFAQ($id){
        $faq = FAQ::findOrFail($id);
        $faq->delete();
    }


    
}