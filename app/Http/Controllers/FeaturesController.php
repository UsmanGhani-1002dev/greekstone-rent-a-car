<?php

namespace App\Http\Controllers;

use App\Models\Features;
use Illuminate\Http\Request;

class FeaturesController extends Controller
{
    public function features_listing(Request $request)
    {
        $perPage = $request->input('per_page', 20); 
        $features = Features::orderBy('display_order')->paginate($perPage);
        return view('car-features.index', compact('features', 'perPage'));
    }

    public function create()
    {
        return view('car-features.create'); 
    }

    public function store(Request $request)
{
    // Validate the request
    $request->validate([
        'title_el' => 'required|string|max:255',
        'title_en' => 'required|string|max:255',
        'title_it' => 'nullable|string|max:255',
        'price' => 'required|numeric',
        'charge_per_day' => 'nullable|boolean', 
        'situation' => 'nullable|in:active,inactive,not-visible', 
        'icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', 
        'summary_el' => 'nullable|string', 
        'summary_en' => 'nullable|string', 
        'summary_it' => 'nullable|string',
    ]);

    $iconPath = null;
    if ($request->hasFile('icon')) {
        $iconPath = $request->file('icon')->store('icons', 'public');
    }

    Features::create([
        'title_el' => $request->input('title_el'),
        'summary_el' => $request->input('summary_el', null), 
        'title_en' => $request->input('title_en'),
        'summary_en' => $request->input('summary_en', null), 
        'title_it' => $request->input('title_it', null),
        'summary_it' => $request->input('summary_it', null),
        'price' => $request->input('price'),
        'charge_per_day' => $request->input('charge_per_day', false),
        'icon' => $iconPath, 
        'situation' => $request->input('situation', 'inactive'), 
    ]);

    return redirect()->route('features_listing')->with('success', 'Car Feature created successfully!');
}

    public function edit($id)
    {
        $features = Features::findOrFail($id); 
        return view('car-features.edit', compact('features'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title_el' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'title_it' => 'nullable|string|max:255',
            'price' => 'required|numeric',
            'charge_per_day' => 'nullable|boolean', 
            'situation' => 'nullable|in:active,inactive,not-visible', 
            'icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', 
            'summary_el' => 'nullable|string', 
            'summary_en' => 'nullable|string',
            'summary_it' => 'nullable|string',
        ]);

        $features = Features::findOrFail($id);

        $iconPath = null;
        if ($request->hasFile('icon')) {
            $iconPath = $request->file('icon')->store('icons', 'public');
        }

        $features->update([
            'title_el' => $request->input('title_el'),
            'summary_el' => $request->input('summary_el', null), 
            'title_en' => $request->input('title_en'),
            'summary_en' => $request->input('summary_en', null), 
            'title_it' => $request->input('title_it', null),
            'summary_it' => $request->input('summary_it', null),
            'price' => $request->input('price'),
            'charge_per_day' => $request->input('charge_per_day', false),
            'icon' => $iconPath, 
            'situation' => $request->input('situation', 'inactive'), 
        ]);

        // Redirect back with a success message
    return redirect()->route('features_listing')->with('success', 'Car Features updated successfully!');
}


    public function destroy($id)
    {
        $feature = Features::findOrFail($id);
        $feature->delete();
        return redirect()->route('features_listing')->with('success', 'Feature deleted successfully.');
    }

    public function deleteMultiple(Request $request)
    {
        $features = $request->input('feature_ids');

        if ($features) {
            Features::whereIn('id', $features)->delete();
            return redirect()->back()->with('success', 'Selected Feature deleted successfully.');
        }

        return redirect()->back()->with('error', 'No Feature selected for deletion.');
    }
    
    public function reorder(Request $request)
    {
        foreach ($request->order as $item) {
            Features::where('id', $item['id'])->update(['display_order' => $item['position']]);
        }

        return response()->json(['success' => true]);
    }
    
}
