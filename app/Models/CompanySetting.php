<?php

namespace App\Models;



use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class CompanySetting extends Model
{
    


use HasFactory;

    protected $fillable = [
        'phone_number',
        'email', 
        'logo', 
        'address', 
        'website_link',
        'facebook_link', 
        'twitter_link',
        'instagram_link',
        'linkedin_link'
    ];

    
    
    
}