<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Car;
use App\Models\Location;
use App\Models\CarCategory;
use App\Models\Discount;
use App\Models\CmsInfo;
use App\Models\CmsMenu;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        
        $keys = [
            'Why Choose Greekstones?',
            'Why Choose Card 1',
            'Why Choose Card 2',
            'Why Choose Card 3',
            'Why Choose Card 4',
            'aboutus',
            'service_section',
            'service_Card_1',
            'service_Card_2',
            'service_Card_3',
            'Area Guide',
            'Our Locations top',
            'location_1',
            'location_2', 
            'location_3',
            'location_4',
            'location_5',
            'location_6',
            'faq_1_home',
            'faq_2_home',
            'faq_3_home',
            'faq_4_home',
            'faq_5_home',
            'review',
            'rental_benefits',
            'feature1',
            'feature2',
            'feature3',
            'feature4',
            'vehicles',
        ];
        
        $locale = session('locale','en');
        
        $cmsSection = CmsInfo::whereIn('key', $keys)
            ->where('status', 'active')
            ->get()->map(function ($item) use ($locale){
                $item->title = $item["title_{$locale}"] ?? $item->title_en;
                 $item->subtitle = $item["subtitle_{$locale}"] ?? $item->subtitle_en;
                 $textLocalized = $item["text_{$locale}"] ?? null;
                $item->text = html_entity_decode($textLocalized ?: $item->text_en);

                // Debug specific item
                if ($item->key === 'rental_benefits') {
                    error_log('Rental Benefits Content: ' . $item->text_en);
                }

                return $item;
            })->keyBy('key');
            
        // Filter out location items separately
        $cmsLocations = $cmsSection->filter(function($item) {
            return strpos($item->key, 'location_') === 0;
        })->sortBy('position'); // Use position field for ordering

        $locations = Location::where('status', '1')->orderBy('title_en')->get()->map(function ($location) use ($locale) {
            $location->title = $location["title_{$locale}"] ?? $location->title_en;
            return $location;
        });
        
        $discount = Discount::all();

        $discountCodes = $discount->pluck('code')->toJson();
        
        $logoPath = get_setting('logo_image');
        
        $cars = Car::where('situation','active')->orderBy('position','desc')->take(8)->get()
         ->map(function ($car) use ($locale) {
            $car->title = $locale === 'en' ? $car->title : ($car["title_{$locale}"] ?? $car->title);
            $car->summary = $locale === 'en' ? $car->summary : ($car["summary_{$locale}"] ?? $car->summary);
            $car->text = $locale === 'en' ? $car->text : ($car["text_{$locale}"] ?? $car->text);
            return $car;
        });
        
        $banners = Banner::where('status', 'active')->orderBy('position')
        ->get()->map(function ($banner) use($locale){
            $banner->title = $banner["title_{$locale}"] ?? $banner["title_en"];
            $banner->subtitle = $banner["subtitle_{$locale}"] ?? $banner["subtitle_en"];
            $banner->summary = html_entity_decode($banner["summary_{$locale}"] ?: $banner["summary_en"]);
            return $banner;
        });
        
        return view('home',compact('banners','cars','logoPath','locations','discountCodes','cmsSection','cmsLocations'));
    }
    
    public function all_cars(){
        $locale = session('locale', 'en');
        $locations = Location::all();
        $cars = Car::where('situation', 'active')->orderBy('created_at', 'desc')->get();
        $categories = Car::whereNotNull('type')->distinct()->pluck('type');
        return view('all_cars', compact('locations','cars','categories'));
    }

   public function filterCars(Request $request) {
        $locale = session('locale', 'en');

        // Top Heading
        $cmsSection = CmsInfo::where('key', 'vehicles')->first();
        if ($cmsSection) {
            $cmsSection->title = $cmsSection["title_{$locale}"] ?? $cmsSection->title_en;
            $cmsSection->subtitle = $cmsSection["subtitle_{$locale}"] ?? $cmsSection->subtitle_en;
        }


        $locations = Location::all();
        $categoryFilter = $request->input('category');
    
        $query = Car::where('situation', 'active')->with('category');
    
        if (!empty($categoryFilter)) {
            $query->whereHas('category', function($q) use ($categoryFilter) {
                $q->where('name', $categoryFilter);
            });
        }
    
        $cars = $query->orderBy(
            CarCategory::select('name')
                ->whereColumn('car_categories.id', 'cars.car_category_id')
        )
        ->orderBy('created_at', 'desc')
        ->get()
        ->map(function ($car) use ($locale) {
            $car->title = $locale === 'en' ? $car->title : ($car["title_{$locale}"] ?? $car->title);
            $car->summary = $car["summary_{$locale}"] ?? $car["summary_en"];
            $car->text = $car["text_{$locale}"] ?? $car["text_en"];
            return $car;
        });
    
        $categories = CarCategory::orderBy('name')->pluck('name');
    
        return view('all_cars', compact('locations', 'cars', 'categories', 'cmsSection'));
    }



    
     public function dynamicpage($info_key)
    {
        $locale = session('locale', 'en');
        // Fetch content
        $cmsInfo = CmsInfo::where('key', $info_key)->firstOrFail();
        $title = $cmsInfo["title_{$locale}"] ?? $cmsInfo["title_en"];
        $subtitle = $cmsInfo["subtitle_{$locale}"] ?? $cmsInfo["subtitle_en"];
        $text = html_entity_decode($cmsInfo["text_{$locale}"] ?? $cmsInfo["text_en"]);
    
        // Fetch menus
        $cmsMenus = CmsMenu::whereIn('status', ['text', 'link'])->orderBy('lft')->get();
    
       return view('cms_infos.cmspage', compact('cmsInfo', 'title', 'subtitle', 'text', 'cmsMenus'));
    }
}
