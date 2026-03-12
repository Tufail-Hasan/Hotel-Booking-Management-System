<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\Booking;

class AvailabilityController extends Controller
{

    public function index()
    {
        $rooms = [];
        return view('availability.index', compact('rooms'));
    }


    public function check(Request $request)
    {

        $check_in = $request->check_in;
        $check_out = $request->check_out;

        $rooms = Room::whereDoesntHave('bookings', function($query) use ($check_in,$check_out){

            $query->whereBetween('check_in',[$check_in,$check_out])
                  ->orWhereBetween('check_out',[$check_in,$check_out]);

        })->get();

        return view('availability.index', compact('rooms'));

    }

}
