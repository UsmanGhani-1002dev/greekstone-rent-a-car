<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Car;
use App\Models\Car_Season;
use App\Models\CarCategory;
use App\Models\CmsUploads;
use App\Models\Features;
use App\Models\Seasons;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CarController extends Controller
{

    public function car_listing()
    {
       $cars = Car::orderBy('position')->paginate(20);
        $categories = CarCategory::all();
        $features = Features::all();
        return view('cars.index',[
            'cars' => $cars,
            'categories' => $categories,
            'features' => $features
        ]);
    }

    public function pricing_list(Request $request)
    {
        $season_name =$request->get('season_name', 'Off Season');

        $seasons = Seasons::select('id','title_en')->get();

        $season = Seasons::with('ranges')->where('title_en',$season_name)->first();

        if(!$season){
            return back()->withErrors(['error'=>'Season not found']);
        }

        $cars = Car::with(['seasons'=>function($query) use ($season) {
            $query->where('season_id',$season->id)
            ->orderBy('days','asc');
        }])->paginate(20);

        return view('cars.pricelist',[
            'cars' => $cars,
            'seasons' => $seasons,
            'season' => $season
        ]);
    }

    public function create()
    {
        $cars = Car::all();
        $categories = CarCategory::all();
        $features = Features::where('situation', 'active')->get();
        return view('cars.create', [
            'cars' => $cars,
            'categories' => $categories,
            'features' => $features
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title_el' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'title_it' => 'nullable|string|max:255', 
            'summary_title' => 'nullable|string|max:255',
            'positions' => 'required|integer',
            'doors' => 'required|integer',
            'air_conditioning' => 'required|string',
            'category_id' => 'required|integer',
            'type' => 'required|string',
            'motor' => 'nullable|string',
            'situation' => 'required|string',
            'offering' => 'nullable',
            'hot_deal' => 'nullable',
            'pictures' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', 
            'extras' => 'nullable|array',
            'extras.*' => 'integer|exists:features,id',
            'similar_car' => 'nullable|array', 
            'similar_car.*' => 'integer|exists:cars,id',
            'days' => 'nullable|array',
            'days.*' => 'nullable|integer|min:1',
            'prices' => 'nullable|array',
            'prices.*.*' => 'nullable|numeric|min:0',
        ]);

        $filePath = null;
        $fileName = null;
        $mimetype = null;
        $filesize = null;
        $height = null;
        $width = null;

        if ($request->hasFile('pictures')) {
            $file = $request->file('pictures');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('images', $fileName, 'public');

            $mimetype = $file->getMimeType();
            $filesize = $file->getSize();

            [$width, $height] = getimagesize($file);

            CmsUploads::create([
                'user_id' => Auth::id() ?? 1,
                'class' => 'Car',
                'foreign_id' => null,
                'filename' => $fileName,
                'fullpath' => $filePath,
                'safe' => 1,
                'mimetype' => $mimetype,
                'filesize' => $filesize,
                'height' => $height,
                'width' => $width,
                'position' => 0,
                'field' => 'images',
                'status' => 0,
            ]);
        }

        $offering = $request->has('offering') ? true : false;
        $hot_deal = $request->has('hot_deal') ? true : false;

        $car = new Car();
        $car->title_el = $validated['title_el'];
        $car->title = $validated['title'];
        $car->title_it = $validated['title_it'] ?? null; 
        $car->summary_en = $validated['summary_title'];
        $car->positions = $validated['positions'];
        $car->doors = $validated['doors'];
        $car->air_conditioning = $validated['air_conditioning'];
        $car->car_category_id = $validated['category_id'];
        $car->type = $validated['type'];
        $car->motor = $validated['motor'];
        $car->situation = $validated['situation'];
        $car->offering = $offering;
        $car->hot_deal = $hot_deal;
        $car->pictures = $filePath;

        $car->save();

        $car->features()->sync($request->input('extras', []));

        if ($request->filled('similar_car')) {
            $car->similarCars()->sync($request->input('similar_car')); // Use sync instead of attach to prevent duplicates
        }

        foreach ($request->days as $index => $day) {
            foreach ($request->prices as $season => $prices) {
                $seasonId = $this->getSeasonId($season);

                if (!$seasonId) {
                    throw new \Exception('Season ID not found in DB: ' . $season);
                }

                if (isset($prices[$index])) {
                    Car_Season::create([
                        'car_id' => $car->id,
                        'season_id' => $seasonId,
                        'days' => $day,
                        'price' => $prices[$index],
                    ]);
                }
            }
        }

        if ($filePath) {
            CmsUploads::where('filename', $fileName)->update(['foreign_id' => $car->id]);
        }

        return redirect()->route('car_listing')->with('success', 'Car added successfully!');
    }

    private function getSeasonId($seasonName)
    {
        $seasons = \DB::table('seasons')->pluck('title_en','id')->toArray();

        $seasonMapping = [
            'off_season' => 'Off season',
            'medium' => 'Middle', 
            'high' => 'High',
            'low' => 'Low',
            'extremely_high' => 'Extremely High',
        ];

        if(is_numeric($seasonName)){
            $seasonId = (int)$seasonName;
            if(!isset($seasons[$seasonId])){
                throw new \Exception('Season ID nor Found in DB:' . $seasonId);
            }
            return $seasonId;
        }

        if (!isset($seasonMapping[$seasonName])) {
           throw new \Exception('Season name not found in mapping: ' . $seasonName);
        }
    
        $seasonTitle = $seasonMapping[$seasonName];
        $season = \DB::table('seasons')->where('title_en', $seasonTitle)->first();
        
        if (!$season) {
            throw new \Exception('Season ID not found in DB: ' . $seasonTitle);
        }
    
        return $season->id;
    }
    

    public function edit($id)
    {
         $reservations = Booking::where('car_id', $id)->get();
        $features = Features::all();
        $cars = Car::all();
        $categories = CarCategory::all();

        // Find the car with related features, similar cars, and seasons
        $car = Car::with('features', 'similarCars', 'seasons')->findOrFail($id);
        $seasons = Seasons::all();

        // Get pricing for the car, grouped by season_id and days
        $pricing = $car->seasons->mapToGroups(function($season) {
            return [$season->pivot->days => [
                'season_id' => $season->id,
                'price' => $season->pivot->price,
            ]];
        });

        // Pass the collected data to the view
        return view('cars.edit', [
            'cars' => $cars,
            'car' => $car,
            'categories' => $categories,
            'features' => $features,
            'seasons' => $seasons,
            'pricing' => $pricing,  // Pricing grouped by season_id and days
            'reservations' => $reservations,
        ]);
    }

    
    public function update(Request $request, $id)
    {
        // Validate the request
        $validated = $request->validate([
            'title_el' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'title_it' => 'nullable|string|max:255',
            'summary_title' => 'nullable|string|max:255',
            'positions' => 'required|integer',
            'doors' => 'required|integer',
            'air_conditioning' => 'required|string',
            'category_id' => 'required|integer',
            'type' => 'required|string',
            'motor' => 'nullable|string',
            'situation' => 'required|string',
            'pictures' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'extras' => 'nullable|array',
            'extras.*' => 'integer|exists:features,id',
            'similar_car' => 'nullable|array',
            'similar_car.*' => 'integer|exists:cars,id',
            'days' => 'nullable|array',
            'days.*' => 'nullable|integer|min:1',
            'prices' => 'nullable|array',
            'prices.*.*' => 'nullable|numeric|min:0',
        ]);

        $car = Car::findOrFail($id);

        if ($request->input('remove_picture') == 1 && $car->pictures) {
            Storage::disk('public')->delete($car->pictures);
            $car->update(['pictures' => null]);
        }

        // Handle picture upload
        if ($request->hasFile('pictures')) {
            if ($car->pictures) {
                Storage::disk('public')->delete($car->pictures);

                CmsUploads::where('foreign_id', $car->id)
                    ->where('class', 'Car')
                    ->where('field', 'images')
                    ->delete();
            }

            // Upload new picture
            $file = $request->file('pictures');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('images', $fileName, 'public');

            [$width, $height] = getimagesize($file);
            $mimetype = $file->getMimeType();
            $filesize = $file->getSize();

            $car->pictures = $filePath;

            CmsUploads::updateOrCreate(
                [
                    'foreign_id' => $car->id,
                    'class' => 'Car',
                    'field' => 'images',
                ],
                [
                    'user_id' => Auth::id() ?? 1,
                    'filename' => $fileName,
                    'fullpath' => $filePath,
                    'safe' => 1,
                    'mimetype' => $mimetype,
                    'filesize' => $filesize,
                    'height' => $height,
                    'width' => $width,
                    'position' => 0,
                    'status' => 0,
                ]
            );
        }

        // Update the car details
        $car->update([
            'title_el' => $validated['title_el'],
            'title' => $validated['title'],
            'title_it' => $validated['title_it'] ?? null,
            'summary_en' => $validated['summary_title'],
            'positions' => $validated['positions'],
            'doors' => $validated['doors'],
            'air_conditioning' => $validated['air_conditioning'],
            'car_category_id' => $validated['category_id'],
            'type' => $validated['type'],
            'motor' => $validated['motor'],
            'situation' => $validated['situation'],
            'offering' => $request->has('offering') ? true : false,
            'hot_deal' => $request->has('hot_deal') ? true : false,
            'pictures' => $car->pictures
        ]);

        $car->features()->sync($request->input('extras', []));
        $car->similarCars()->sync($request->input('similar_car', []));

        if ($request->filled('days') && $request->filled('prices')) {
            foreach ($request->days as $index => $day) {
                foreach ($request->prices as $season => $prices) {
                    $seasonId = $this->getSeasonId($season);
        
                    if (!$seasonId) {
                        return back()->withErrors(['error' => 'Season ID not found for season: ' . $season]);
                    }
        
                    if (isset($prices[$index]) && $day !== null) {
                        Car_Season::updateOrCreate(
                            [
                                'car_id' => $car->id,
                                'season_id' => $seasonId,
                                'days' => $day,
                            ],
                            ['price' => $prices[$index]]
                        );
                    }
                }
            }
        }

        return redirect()->route('car_listing')->with('success', 'Car updated successfully!');
    }


    public function destroy($id)
    {
        $car = Car::findOrFail($id);

        $upload = CmsUploads::where('foreign_id', $car->id)->where('class', 'Car')->first();

        if ($upload) {
            if (Storage::disk('public')->exists($upload->fullpath)) {
                Storage::disk('public')->delete($upload->fullpath);
            }

            $upload->delete();
        }

        $car->delete();
        return redirect()->route('car_listing')->with('success', 'Car deleted successfully.');
    }
    
    public function bulkDelete(Request $request)
    {
        $selectedCars = $request->input('selected_cars');

        if ($selectedCars) {
            foreach ($selectedCars as $id) {
                $car = Car::findOrFail($id);

                $upload = CmsUploads::where('foreign_id', $car->id)->where('class', 'Car')->first();

                if ($upload) {
                    if (Storage::disk('public')->exists($upload->fullpath)) {
                        Storage::disk('public')->delete($upload->fullpath);
                    }

                    $upload->delete();
                }

                $car->delete();
            }

            return redirect()->route('car_listing')->with('success', 'Selected cars deleted successfully.');
        }

        return redirect()->route('car_listing')->with('error', 'No cars selected for deletion.');
    }
    
    public function ordersort(Request $request)
    {
        $order = $request->input('order'); // array of [id, position]

        foreach ($order as $item) {
            Car::where('id', $item['id'])->update(['position' => $item['position']]);
        }

        return response()->json(['success' => true]);
    }


}
