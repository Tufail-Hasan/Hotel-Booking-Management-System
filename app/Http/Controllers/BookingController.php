<?php
namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Room;
use Illuminate\Http\Request;

class BookingController extends Controller
{

    public function index()
    {
        $bookings = Booking::with('customer','room')->latest()->get();

        return view('bookings.index', compact('bookings'));
    }


    public function create()
    {
        $customers = Customer::all();
        $rooms = Room::all();

        return view('bookings.create', compact('customers','rooms'));
    }


    public function store(Request $request)
    {

        $request->validate([
            'customer_id'=>'required',
            'room_id'=>'required',
            'check_in'=>'required',
            'check_out'=>'required',
            'total_price'=>'required'
        ]);

        Booking::create($request->all());

        return redirect()->route('bookings.index')
        ->with('success','Booking Created Successfully');

    }


    public function edit(Booking $booking)
    {
        $customers = Customer::all();
        $rooms = Room::all();

        return view('bookings.edit', compact('booking','customers','rooms'));
    }


    public function update(Request $request, Booking $booking)
    {

        $booking->update($request->all());

        return redirect()->route('bookings.index')
        ->with('success','Booking Updated Successfully');

    }


    public function destroy(Booking $booking)
    {

        $booking->delete();

        return redirect()->route('bookings.index')
        ->with('success','Booking Deleted Successfully');

    }

}
