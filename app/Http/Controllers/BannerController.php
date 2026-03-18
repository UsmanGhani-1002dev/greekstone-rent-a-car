<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\CmsUploads;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
   public function index()
   {
    $banners = Banner::orderby('position')->paginate(10);
    return view('banner.index',[
    'banners' => $banners
    ]);
   }

   public function create(){
    return view('banner.create');
   }

   public function store(Request $request)
   {
    $request->validate([
        'dataBannertitle_el' => 'required|string|max:255',
        'dataBannersummary_el' => 'nullable|string',
        'dataBannersubtitle_el' => 'nullable|string|max:255',
        'dataBannertitle_en' => 'required|string|max:255',
        'dataBannersummary_en' => 'nullable|string',
        'dataBannersubtitle_en' => 'nullable|string|max:255',
        'dataBannertitle_it' => 'nullable|string|max:255',
        'dataBannersummary_it' => 'nullable|string',
        'dataBannersubtitle_it' => 'nullable|string|max:255',
        'dataBannerimage' => 'required|image|mimes:jpeg,png,jpg|max:2048',       
        'dataBannerstatus' => 'required|in:active,inactive,not_visible', 
    ]);

    $picturePath = null;
    $filename = null;
    $mimetype = null;
    $filesize = null;
    $height = null;
    $width = null;


    if ($request->hasFile('dataBannerimage')) {
        $file = $request->file('dataBannerimage');
        $filename = time() . '_' . $file->getClientOriginalName();
        $picturePath = $file->storeAs('banners', $filename, 'public');

        $mimetype = $file->getMimeType();
        $filesize = $file->getSize();

        [$width, $height] = getimagesize($file);
        CmsUploads::create([
            'user_id' => Auth::id() ?? 1,
            'class' => 'Banner',
            'foreign_id' => null,
            'filename' => $filename,
            'fullpath' => $picturePath,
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


    $imagePath = null;
    if ($request->hasFile('dataBannerimage')) {
        $imagePath = $request->file('dataBannerimage')->store('Banner', 'public');
    }

    $banner = Banner::create([
        'title_el' => $request->input('dataBannertitle_el'),
        'title_en' => $request->input('dataBannertitle_en'),
        'title_it' => $request->input('dataBannertitle_it'),
        'subtitle_en' => $request->input('dataBannersubtitle_en'),
        'subtitle_el' => $request->input('dataBannersubtitle_el'),
        'subtitle_it' => $request->input('dataBannersubtitle_it'),
        'summary_el' => $request->input('dataBannersummary_el'),
        'summary_en' => $request->input('dataBannersummary_en'),
        'summary_it' => $request->input('dataBannersummary_it'),
        'pictures' => $imagePath, 
        'status' => $request->input('dataBannerstatus', 'inactive'), 
    ]);

    if ($picturePath) {
        CmsUploads::where('filename', $filename)->update(['foreign_id' => $banner->id]);
    }

    return redirect()->route('banner_listing')->with('success', 'Slideshow Banner created successfully!');

   }

   public function edit($id)
   {
       $banner = Banner::findOrFail($id); 
       return view('banner.edit', compact('banner'));
   }

   public function update(Request $request,$id)
   {
    $validatedData = $request->validate([
        'dataBannertitle_el' => 'required|string|max:255',
        'dataBannersummary_el' => 'nullable|string',
        'dataBannersubtitle_el' => 'nullable|string|max:255',
        'dataBannertitle_en' => 'required|string|max:255',
        'dataBannersubtitle_en' => 'nullable|string|max:255',
        'dataBannersummary_en' => 'nullable|string',
        'dataBannertitle_it' => 'nullable|string|max:255',
        'dataBannersummary_it' => 'nullable|string',
        'dataBannersubtitle_it' => 'nullable|string|max:255',
        'dataBannerimage' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',       
        'dataBannerstatus' => 'required|in:active,inactive,not_visible', 
    ]);
    
    $banners = Banner::findOrFail($id);

        $picturePath = $banners->pictures;
        $filename = null;
        $upload = null;

        if ($request->hasFile('dataBannerimage')) {
            if ($banners->pictures) {
               Storage::disk('public')->delete($banners->pictures);
            }
       
            $upload = CmsUploads::where('foreign_id', $banners->id)->where('class', 'Banner')->first();
       
            $file = $request->file('dataBannerimage');
            $filename = time() . '_' . $file->getClientOriginalName();
            $picturePath = $file->storeAs('banners', $filename, 'public');

            list($width, $height) = getimagesize($file);
       
            if ($upload) {
                $upload->update([
                    'filename' => $filename,
                    'fullpath' => $picturePath,
                    'mimetype' => $file->getMimeType(),
                    'filesize' => $file->getSize(),
                    'height' => $height,
                    'width' => $width,
                ]);
            } else {
                CmsUploads::create([
                    'user_id' => Auth::id() ?? 1,
                    'class' => 'Banner',
                    'foreign_id' => $banners->id, // Assign the banner ID here
                    'filename' => $filename,
                    'fullpath' => $picturePath,
                    'safe' => 1,
                    'mimetype' => $file->getMimeType(),
                    'filesize' => $file->getSize(),
                    'height' => $height,
                    'width' => $width,
                    'position' => 0,
                    'field' => 'images',
                    'status' => 0,
                ]);
            }
        }

    if ($request->hasFile('dataBannerimage')) {
        $validatedData['pictures'] = $request->file('dataBannerimage')->store('Banner', 'public');
    }

    $banners->update([
        'title_el' => $validatedData['dataBannertitle_el'],
        'title_en' => $validatedData['dataBannertitle_en'],
        'title_it' => $validatedData['dataBannertitle_it'] ?? '',
        'subtitle_en' => $validatedData['dataBannersubtitle_en'] ?? '',
        'subtitle_el' => $validatedData['dataBannersubtitle_el'] ?? '',
        'subtitle_it' => $validatedData['dataBannersubtitle_it'] ?? '',
        'summary_el' => $validatedData['dataBannersummary_el'],
        'summary_en' => $validatedData['dataBannersummary_en'],
        'summary_it' => $validatedData['dataBannersummary_it'] ?? '',
        'pictures' => $validatedData['pictures'] ?? $banners->pictures,
        'status' => $validatedData['dataBannerstatus'],
    ]);

    if ($upload) {
        $upload->update(['foreign_id' => $banners->id]);
    }

    return redirect()->route('banner_listing')->with('success', 'Slideshow Banner Updated successfully!');

   }

   public function destroy($id)
   {
       $banner = Banner::findOrFail($id);
       $upload = CmsUploads::where('foreign_id', $banner->id)->where('class', 'Banner')->first();

       if ($upload) {
        if (Storage::disk('public')->exists($upload->fullpath)) {
            Storage::disk('public')->delete($upload->fullpath);
        }

        $upload->delete();
        }

       $banner->delete();
       return redirect()->route('banner_listing')->with('success', 'Banner deleted successfully.');
   }    

   public function deleteMultiple(Request $request)
    {
        $bannerIds = $request->input('banner_ids');

        if ($bannerIds) {
            foreach ($bannerIds as $id) {
                $banner = Banner::findOrFail($id);

                $upload = CmsUploads::where('foreign_id', $banner->id)->where('class', 'Banner')->first();

                if ($upload) {
                    if (Storage::disk('public')->exists($upload->fullpath)) {
                        Storage::disk('public')->delete($upload->fullpath);
                    }

                    $upload->delete();
                }

                $banner->delete();
            }

            return redirect()->back()->with('success', 'Selected banners deleted successfully.');
        }

        return redirect()->back()->with('error', 'No banners selected for deletion.');
    }
    
      public function bannersort(Request $request)
    {
        $order = $request->input('order'); // array of [id, position]

        foreach ($order as $item) {
            Banner::where('id', $item['id'])->update(['position' => $item['position']]);
        }

        return response()->json(['success' => true]);
    }


}
