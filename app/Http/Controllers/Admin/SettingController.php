<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::all();
        return view('admin.settings.general_el', compact('settings'));
    }

    public function store(Request $request)
    {
        $data = $request->except('_token', 'logo_image');

        // Ensure empty array is saved if no payment_methods were selected
        if (!$request->has('payment_methods')) {
            $data['payment_methods'] = [];
        }

        foreach ($data as $key => $value) {
            // If the value is an array, encode it
            if (is_array($value)) {
                $value = json_encode($value);
            }

            set_setting($key, $value);
        }

        if ($request->hasFile('logo_image')) {
            $file = $request->file('logo_image');

            $logoPath = $file->store('logos', 'public');
            set_setting('logo_image', $logoPath);

            $originalName = $file->getClientOriginalName();
            set_setting('logo_image_original', $originalName);
        }

        return redirect()->back()->with('success', 'Settings updated successfully.');
    }

    public function deleteLogo(Request $request)
{
    // Get the current logo image path
    $logoImage = get_setting('logo_image');

    if ($logoImage && Storage::disk('public')->exists($logoImage)) {
        // Delete the image from storage
        Storage::disk('public')->delete($logoImage);
    }

    // Remove the logo setting
    set_setting('logo_image', null);
    set_setting('logo_image_original', null);

    return response()->json(['success' => 'Logo deleted successfully']);
}

    public function general_en()
    {
        return view('admin.settings.general_en');
    }

    public function map()
    {
        return view('admin.settings.googlemap');
    }

    public function functions(){
        return view('admin.settings.functions');
    }

    public function application(){
        $locations = Location::all(); 
        return view('admin.settings.application',compact('locations'));
    }

    public function cardlink(){
        return view('admin.settings.cardlink');
    }

}
