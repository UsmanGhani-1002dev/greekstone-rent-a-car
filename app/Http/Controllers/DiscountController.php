<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Discount;
use Illuminate\Http\Request;

class DiscountController extends Controller
{
    public function index()
    {
        $discounts = Discount::with('bookings')->get(); 
        $booking = Booking::get()->first();

        return view('discount.index', compact('discounts','booking'));
    }
    
     public function create()
    {
        do {
            $prefix = ['GRI9', 'GRE9'][array_rand(['GRI9', 'GRE9'])];
            $fiveDigits = str_pad(rand(0, 99999), 5, '0', STR_PAD_LEFT);
            $lastTwoDigits = str_pad(rand(0, 99), 2, '0', STR_PAD_LEFT);
            $newCode = "{$prefix}{$fiveDigits}-1-{$lastTwoDigits}";
            $exists = Discount::where('code', $newCode)->exists();
        } while ($exists);
    
        return view('discount.create', compact('newCode'));
    }

        public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:255|unique:discounts,code',
            'discount' => 'required|numeric|min:0|max:100',
        ]);
        $discount = new Discount();
        $discount->code = $request->code;
        $discount->discount = $request->discount;
        $discount->counter = 0; 
        $discount->booking_id = null; 
        $discount->save();
        return redirect()->route('discount_index')->with('success', 'Discount created successfully!');
    }

    public function edit($id)
    {
        $discount = Discount::findOrFail($id);
        $bookings = $discount->bookings;

        return view('discount.edit', compact('discount', 'bookings'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'code' => 'required|string|max:255|unique:discounts,code,'.$id,
            'discount' => 'required|numeric|min:0|max:100',
        ]);
        
        $discount = Discount::findOrFail($id);
        $discount->code = $request->code;
        $discount->discount = $request->discount;
        $discount->counter = 0; 
        $discount->booking_id = null; 
        $discount->save();
        return redirect()->route('discount_index')->with('success', 'Discount Upadated successfully!');
    }

    public function destroy($id)
    {
        $discount = Discount::findOrFail($id);
        $discount->delete();
        return redirect()->route('discount_index')->with('error', 'Discount deleted successfully.');
    }

    public function deleteMultiple(Request $request)
    {
        $selectedCars = $request->input('discount_ids');

        if ($selectedCars) {
            Discount::whereIn('id', $selectedCars)->delete();

            return redirect()->route('discount_index')->with('error', 'Selected Discount have been deleted successfully.');
        }

        return redirect()->route('discount_index')->with('error', 'No Discount selected for deletion.');
    }



}
