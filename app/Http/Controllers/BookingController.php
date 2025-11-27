<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Booking;  
use App\Models\Package;   



class BookingController extends Controller
{
    // public function index(){
    //     $bookings = Booking::get();  // Fetch all bookings from the database
    //     return view('admin.bookingList.index', compact('bookings'));
    // }
    


    public function index(){
    // Fetch bookings with pagination (10 per page, you can change the number)
    $bookings = Booking::with('package')->latest()->paginate(10);

    return view('admin.bookingList.index', compact('bookings'));
    }
    

    public function delete($id){
    $booking = Booking::findOrFail($id);
    $booking->delete();

    return redirect()->route('booking.info')->with('message', 'Booking deleted successfully!');
    
   }


}