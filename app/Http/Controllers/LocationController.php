<?php


namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Location;


class LocationController extends Controller
{
    public function index()
    {
        $locations = Location::orderBy('position')->get();
        // dd($locations);
        return view('location.index', compact('locations'));
    }
    public function create()
    {
        return view('location.create');
    }


    public function store(Request $request)
    {
        // Validate the form data
        $request->validate([
            'title_el' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'title_it' => 'nullable|string|max:255',
            'summary_el' => 'nullable|string',
            'summary_en' => 'nullable|string',
            'summary_it' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'hide_accomodation' => 'nullable|boolean',
            'use_flight_no' => 'nullable|boolean',
            'situation' => 'required|string|in:active,inactive,not-visible',
        ]);


        // Store data in the database
        $location = new Location();
        $location->title_el = $request->title_el;
        $location->title_en = $request->title_en;
        $location->title_it = $request->title_it; 
        $location->summary_el = $request->summary_el;
        $location->summary_en = $request->summary_en;
        $location->summary_it = $request->summary_it;
        $location->price = $request->price;
        $location->hide_accommodation = $request->has('hide_accomodation') ? 1 : 0;
        $location->is_airport = $request->has('use_flight_no') ? 1 : 0;
        $location->status = $request->situation === 'active' ? 1 : ($request->situation === 'inactive' ? 0 : 2);
        $location->save();


        return redirect()->route('location.index')->with('success', 'Location added successfully.');
    }


    public function edit($id)
    {
        $location = Location::findOrFail($id); // Fetch location data from DB
        return view('location.edit', compact('location'));
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'title_el' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'title_it' => 'nullable|string|max:255',
            'summary_el' => 'nullable|string',
            'summary_en' => 'nullable|string',
            'summary_it' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'situation' => 'required|in:active,inactive,not-visible',
        ]);


        $location = Location::findOrFail($id);
        $location->title_el = $request->title_el;
        $location->title_en = $request->title_en;
        $location->title_it = $request->title_it;
        $location->summary_el = $request->summary_el;
        $location->summary_en = $request->summary_en;
        $location->summary_it = $request->summary_it;
        $location->price = $request->price;
        $location->hide_accommodation = $request->has('hide_accomodation');
        $location->is_airport = $request->has('use_flight_no');


        // Update status: Active = 1, Inactive = 0, Not Visible = 2
        $location->status = $request->situation === 'active' ? 1 : ($request->situation === 'inactive' ? 0 : 2);


        $location->save();


        return redirect()->route('location.index')->with('success', 'Location updated successfully.');
    }
    public function destroy($id)
    {
        $location = Location::findOrFail($id);
        $location->delete();
        return redirect()->route('location.index')->with('success', 'Location deleted successfully.');
    }

    public function deleteMultiple(Request $request)
    {
        $locationIds = $request->input('location_ids');


        if ($locationIds) {
            Location::whereIn('id', $locationIds)->delete();
            return redirect()->back()->with('success', 'Selected Location deleted successfully.');
        }
        return redirect()->back()->with('error', 'No Location selected for deletion.');
    }
    
    public function locationsort(Request $request)
    {
        $order = $request->input('order'); // array of [id, position]

        foreach ($order as $item) {
            Location::where('id', $item['id'])->update(['position' => $item['position']]);
        }

        return response()->json(['success' => true]);
    }
}

