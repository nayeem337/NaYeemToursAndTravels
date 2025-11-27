<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactUs extends Model
{
    


     // Allow these fields to be mass assigned
    protected $fillable = [
        'name', 
        'email', 
        'subject', 
        'phone',
        'comment'
    ];
    
    
    
}