<?php
namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Booking;
use Illuminate\Http\Request;

class PaymentController extends Controller
{

    public function index()
    {
        $payments = Payment::with('booking')->latest()->get();

        return view('payments.index', compact('payments'));
    }


    public function create()
    {
        $bookings = Booking::all();

        return view('payments.create', compact('bookings'));
    }


    public function store(Request $request)
    {

        $request->validate([
            'booking_id'=>'required',
            'amount'=>'required',
            'payment_method'=>'required'
        ]);

        Payment::create($request->all());

        return redirect()->route('payments.index')
        ->with('success','Payment Added Successfully');

    }


    public function edit(Payment $payment)
    {
        $bookings = Booking::all();

        return view('payments.edit', compact('payment','bookings'));
    }


    public function update(Request $request, Payment $payment)
    {

        $payment->update($request->all());

        return redirect()->route('payments.index')
        ->with('success','Payment Updated Successfully');

    }


    public function destroy(Payment $payment)
    {

        $payment->delete();

        return redirect()->route('payments.index')
        ->with('success','Payment Deleted Successfully');

    }

}
