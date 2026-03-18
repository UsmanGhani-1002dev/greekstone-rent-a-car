<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\Setting;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
     public function paymentindex(Request $request)
    {
        $perPage = Setting::where('key', 'management_items_per_page')->value('value') ?? 15; // Default 15 if not found
   
        $paymentsQuery = Payment::latest();

        if ($request->filled('booking_id')) {
            $paymentsQuery->where('booking_id', $request->booking_id);
        }

        if ($request->filled('created_start')) {
            $paymentsQuery->whereDate('created_at', '>=', $request->created_start);
        }

        if ($request->filled('type')) {
            $paymentsQuery->where('type', 'like', '%' . $request->type . '%');
        }

        if ($request->filled('amount')) {
            $paymentsQuery->where('amount', 'like', '%' . $request->amount . '%');
        }

        if ($request->filled('first_name')) {
            $paymentsQuery->where('first_name', 'like', '%' . $request->first_name . '%');
        }
 
        if ($request->filled('last_name')) {
            $paymentsQuery->whereHas('booking', function($q) use ($request) {
                $q->where('last_name', 'like', '%' . $request->last_name . '%');
            });
        }

        if ($request->filled('reference')) {
            $paymentsQuery->where('reference', 'like', '%' . $request->reference . '%');
        }
   
        if ($request->filled('status')) {
            $paymentsQuery->where('status', $request->status);
        }
   
        $payments = $paymentsQuery->paginate($perPage);
   
        $bookings = Booking::all();
   
        return view('payment.index', compact('payments', 'bookings'));
    }
   

    public function paymentedit($id){
        $payments = Payment::findOrFail($id);
        $bookings = Booking::all();
        return view('payment.view', compact('payments', 'bookings'));
    }

    public function destroy($id){
        $payment = Payment::findOrFail($id);
        $payment->delete();
        return redirect()->route('paymentindex')->with('success', 'Payment deleted successfully');
    }

    public function deleteMultiple(Request $request)
    {
        $paymentID = $request->input('payment_ids');


        if ($paymentID) {
            Payment::whereIn('id', $paymentID)->delete();
            return redirect()->back()->with('success', 'Selected Payment deleted successfully.');
        }
        return redirect()->back()->with('error', 'No Payment selected for deletion.');
    }
}
