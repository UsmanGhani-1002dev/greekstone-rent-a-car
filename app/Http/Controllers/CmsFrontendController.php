<?php

namespace App\Http\Controllers;

use App\Models\CmsInfo;
use Illuminate\Http\Request;

class CmsFrontendController extends Controller
{
   /**
     * Show the CMS page dynamically based on the provided key.
     *
     * @param  string  $key
     * @return \Illuminate\View\View
     */
    public function showCmsPage($key)
    {
        $cmsInfo = CmsInfo::where('key', $key)->first();
    
        //  Debugging: Log or dump $cmsInfo
        if (!$cmsInfo) {
            abort(404, 'Page not found');
        }
        
        $locale = session('locale', 'en');

        $cmsInfo->title = $cmsInfo["title_{$locale}"] ?? $cmsInfo["title_en"];
        $cmsInfo->subtitle = $cmsInfo["subtitle_{$locale}"] ?? $cmsInfo["subtitle_en"];
        $cmsInfo->text = html_entity_decode($cmsInfo["text_{$locale}"] ?? $cmsInfo["text_en"]);
    
        return view($key, compact('cmsInfo'));
    }
    
      public function ourcompany()
    {
        $sections = [
            'aboutus_page',
            'aboutus_company',
            'aboutus_breifhistory',
            'aboutus_philosophy',
            'aboutus_standard',
        ];
        
        $locale = session('locale', 'en');
    
        $cmsSections = CmsInfo::whereIn('key', $sections)
            ->where('status', 'active')
            ->get()
            ->map(function ($item) use ($locale) {
                $item->title = $item["title_{$locale}"] ?? $item->title_en;
                $item->subtitle = $item["subtitle_{$locale}"] ?? $item->subtitle_en;
                $item->text = html_entity_decode($item["text_{$locale}"] ?? $item->text_en);
                return $item;
            })
            ->keyBy('key');
    
        return view('company', compact('cmsSections'));
    }    
    
     public function kefalonia()
    {

        $sections = [
            'kefalonia',
            'kefalonia_geography',
            'kefalonia_brief_history',
            'kefalonia_people',
            'kefalonia_earthquake',
            'kefalonia_beaches',
            'kefalonia_beaches_1',
            'kefalonia_beaches_2',
            'kefalonia_beaches_3',
            'kefalonia_beaches_4',
            'kefalonia_beaches_5',
            'kefalonia_cuisine',
            'kefalonia_get_to_kefalonia',
        ];

        $locale = session('locale', 'en');
        
        $cmsSections = CmsInfo::whereIn('key', $sections)
            ->where('status', 'active')
            ->get()
            ->map(function ($item) use($locale) {
                $item->title = $item["title_{$locale}"] ?? $item->title_en;
                $item->subtitle = $item["subtitle_{$locale}"] ?? $item->subtitle_en;
                $item->text = html_entity_decode($item["text_{$locale}"] ?? $item->text_en);
                return $item;
            })
            ->keyBy('key');

        if (!$cmsSections) {
            abort(404, 'Page not found');
        }

        return view('kefalonia', compact('cmsSections'));
    }
    
    public function termsandcondition()
    {
        $cmsSections = CmsInfo::where('key', 'terms')->first();
        
        $locale = session('locale', 'en');

        if (!$cmsSections) {
            abort(404, 'Page not found');
        }
        
        $cmsSections->title = $cmsSections["title_{$locale}"] ?? $cmsSections["title_en"];
        $cmsSections->subtitle = $cmsSections["subtitle_{$locale}"] ?? $cmsSections["subtitle_en"];
        $cmsSections->text = html_entity_decode($cmsSections["text_{$locale}"] ?? $cmsSections["text_en"]);

        return view('termandcondition', compact('cmsSections'));
    }
    
    public function specialoffers()
    {
        $sections = [
            'special_offer',
            'special_offer_1',
            'special_offer_2',
            'special_offer_3',
        ];
        
        $locale = session('locale', 'en');

        $cmsSections = CmsInfo::whereIn('key', $sections)
            ->where('status', 'active')
            ->get()
            ->map(function ($item) use ($locale) {
                $item->title = $item["title_{$locale}"] ?? $item->title_en;
                $item->subtitle = $item["subtitle_{$locale}"] ?? $item->subtitle_en;
                $item->text = html_entity_decode($item["text_{$locale}"] ?? $item->text_en);
               
                return $item;
            })
            ->keyBy('key');

        if (!$cmsSections) {
            abort(404, 'Page not found');
        }

        return view('specialoffer', compact('cmsSections'));
    }
    
}
