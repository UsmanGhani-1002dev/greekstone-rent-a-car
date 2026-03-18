<?php

namespace App\Http\Controllers;

use App\Models\CarCategory;
use App\Models\CarCategoryStopSale;
use Illuminate\Http\Request;

class CarCategoryController extends Controller
{
    public function index()
    {
        $categories = CarCategory::orderBy('name')->paginate(20);
        return view('car-categories.index', compact('categories'));
    }

    public function create()
    {
        return view('car-categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'credit_card_discount' => 'nullable|numeric|min:0|max:100',
            'cash_discount' => 'nullable|numeric|min:0|max:100',
            'stop_sales_from' => 'nullable|array',
            'stop_sales_to' => 'nullable|array',
        ]);
    
        // Step 1: Create Car Category
        $category = CarCategory::create([
            'name' => $request->input('name'),
            'credit_card_discount' => $request->input('credit_card_discount'),
            'cash_discount' => $request->input('cash_discount'),
        ]);
    
        // Step 2: Save each stop sales range
        $fromDates = $request->input('stop_sales_from', []);
        $toDates = $request->input('stop_sales_to', []);
    
        foreach ($fromDates as $i => $from) {
            $to = $toDates[$i] ?? $from;
    
            CarCategoryStopSale::create([
                'car_category_id' => $category->id,
                'stop_sales_from' => $from,
                'stop_sales_to' => $to,
            ]);
        }
    
        return redirect()->route('car_category')->with('success', 'Car Category created successfully with stop sales dates!');
    }

    public function edit($id)
    {
        $category = CarCategory::with('stopSales')->findOrFail($id); 
        return view('car-categories.edit', compact('category'));
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'credit_card_discount' => 'nullable|numeric|min:0|max:100',
            'cash_discount' => 'nullable|numeric|min:0|max:100',
            'stop_sales_from' => 'nullable|array',
            'stop_sales_to' => 'nullable|array',
        ]);
    
        $category = CarCategory::findOrFail($id);
    
        // Update main car category
        $category->update([
            'name' => $request->input('name'),
            'credit_card_discount' => $request->input('credit_card_discount'),
            'cash_discount' => $request->input('cash_discount'),
        ]);
    
        // Delete old stop sale ranges
        $category->stopSales()->delete();
    
        // Save new stop sale ranges
        $fromDates = $request->input('stop_sales_from', []);
        $toDates = $request->input('stop_sales_to', []);
    
        foreach ($fromDates as $i => $from) {
            $to = $toDates[$i] ?? $from;
    
            CarCategoryStopSale::create([
                'car_category_id' => $category->id,
                'stop_sales_from' => $from,
                'stop_sales_to' => $to,
            ]);
        }
    
        return redirect()->route('car_category')->with('success', 'Car Category updated successfully!');
    }
    
    public function destroy($id)
    {
        $category = CarCategory::findOrFail($id);
        $category->delete();  
        return redirect()->route('car_category')->with('success', 'Category deleted successfully.');
    }

    public function deleteMultiple(Request $request)
    {
        $bannerIds = $request->input('category_ids');
    
        if ($bannerIds) {
            CarCategory::whereIn('id', $bannerIds)->delete();
            return redirect()->back()->with('error', 'Selected Category deleted successfully.');
        }
    
        return redirect()->back()->with('error', 'No Category selected for deletion.');
    }
}
