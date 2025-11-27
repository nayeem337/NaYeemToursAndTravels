<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;



class Booking extends Model
{
    

     use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'package_id',
    ];

    // Save booking via model method
    public static function newBooking($request){
        $booking = new Booking($request->only([
            'name',
            'phone',
        ]));

        // Assign package
        $booking->package_id = $request->package;

        $booking->save();
    }

    // Optional: relationship with Package
    public function package()
    {
        return $this->belongsTo(Package::class);
    }
    
    
}