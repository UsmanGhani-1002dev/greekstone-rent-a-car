<?php

namespace App\Http\Controllers;

use App\Models\CmsInfo;
use App\Models\CmsUploads;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CmsInfoController extends Controller
{
    public function index()
    {
        $perPage = Setting::where('key', 'management_items_per_page')->value('value') ?? 60;
    
        $cmsInfos = CmsInfo::orderby('position','asc')->paginate((int) $perPage);
    
        return view('cms_infos.index', compact('cmsInfos'));
    }

    public function create()
    {
        return view('cms_infos.create');
    }

    public function store(Request $request)
    {
        // Validate the input and file uploads
        $validated = $request->validate([
            'key' => 'required|string',
            'title_el' => 'required|string',
            'title_en' => 'nullable|string',
            'subtitle_el' => 'nullable|string',
            'subtitle_en' => 'nullable|string',
            'text_el' => 'nullable|string',
            'text_en' => 'nullable|string',
            'title_it' => 'nullable|string',
            'subtitle_it' => 'nullable|string',
            'text_it' => 'nullable|string',
            'icon' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:2048',
            'background' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:2048',
            'picture.*' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:2048', // Multiple picture uploads
            'caption_el.*' => 'nullable|string',
            'caption_en.*' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'position' => 'nullable|integer',
            'status' => 'nullable|in:inactive,not_visible,active,active_menu',
        ]);
    
        // Initialize file data
        $fileFields = ['icon', 'background'];
        $uploads = [];
    
        foreach ($fileFields as $field) {
            if ($request->hasFile($field)) {
                $file = $request->file($field);
                $filename = time() . '_' . $file->getClientOriginalName();
                $filePath = $file->storeAs("uploads/$field", $filename, 'public');
    
                $mimetype = $file->getMimeType();
                $filesize = $file->getSize();
                list($width, $height) = getimagesize($file);
    
                $validated[$field] = $filePath;
    
                $uploads[] = CmsUploads::create([
                    'user_id' => Auth::id() ?? 1,
                    'class' => 'Info',
                    'foreign_id' => null, 
                    'filename' => $filename,
                    'fullpath' => $filePath,
                    'safe' => 1,
                    'mimetype' => $mimetype,
                    'filesize' => $filesize,
                    'height' => $height,
                    'width' => $width,
                    'position' => 0,
                    'field' => $field,
                    'status' => 0,
                ]);
            }
        }
    
        // Handle multiple picture files (Store in comma-separated format)
        $picturePaths = [];
        if ($request->hasFile('picture')) {
            foreach ($request->file('picture') as $index => $file) {
                $filename = time() . '_' . $file->getClientOriginalName();
                $filePath = $file->storeAs('uploads/picture', $filename, 'public');
                $picturePaths[] = $filePath;  // Collecting paths for the 'picture' field
    
                $mimetype = $file->getMimeType();
                $filesize = $file->getSize();
                list($width, $height) = getimagesize($file);
    
                // Insert into uploads table
                $uploads[] = CmsUploads::create([
                    'user_id' => Auth::id() ?? 1,
                    'class' => 'Info',
                    'foreign_id' => null, 
                    'filename' => $filename,
                    'fullpath' => $filePath,
                    'safe' => 1,
                    'mimetype' => $mimetype,
                    'filesize' => $filesize,
                    'height' => $height,
                    'width' => $width,
                    'position' => 0,
                    'field' => 'images',
                    'status' => 0,
                    'text_el' => $request->input('caption_el')[$index] ?? null,
                    'text_en' => $request->input('caption_en')[$index] ?? null,
                ]);
            }
    
            $validated['picture'] = implode(',', $picturePaths);
        }
    
        $validated['meta'] = $request->input('meta_keywords');  
    
        $cmsInfo = CmsInfo::create($validated);

        // Update foreign_id in cms_uploads table
        foreach ($uploads as $upload) {
            $upload->update(['foreign_id' => $cmsInfo->id]);
        }
    
        return redirect()->route('cmsinfo_lisitng')->with('success', 'CMS Info created successfully.');
    }
    

    public function edit($id)
    {
        $cmsInfo = CmsInfo::findOrFail($id);
    
        $cmsInfo->pictures = explode(',', $cmsInfo->picture);
    
        $uploads = CmsUploads::where('foreign_id', $cmsInfo->id)
            ->where('class', 'Info')
            ->where('field', 'images')
            ->get();

        $captions = [];
        foreach ($uploads as $upload) {
            $captions[] = [
                'el' => $upload->text_el,
                'en' => $upload->text_en,
            ];
        }
    
        return view('cms_infos.edit', compact('cmsInfo', 'captions'));
    }


    public function update(Request $request, $id)
{
    // Validate input
    $validated = $request->validate([
        'key' => 'required|string',
        'title_el' => 'required|string',
        'title_en' => 'nullable|string',
        'subtitle_el' => 'nullable|string',
        'subtitle_en' => 'nullable|string',
        'text_el' => 'nullable|string',
        'text_en' => 'nullable|string',
        'title_it' => 'nullable|string',
        'subtitle_it' => 'nullable|string',
        'text_it' => 'nullable|string',
        'meta_keywords' => 'nullable|string',
        'icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        'background' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        'pictures.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        'caption_el.*' => 'nullable|string',
        'caption_en.*' => 'nullable|string',
        'status' => 'required|in:inactive,not_visible,active,active_menu',
    ]);

    $cmsInfo = CmsInfo::findOrFail($id);
    $cmsInfo->fill($validated);
    $cmsInfo->meta = $request->input('meta_keywords');

    // Handle icon upload
    if ($request->hasFile('icon')) {
        if ($cmsInfo->icon && Storage::exists('public/' . $cmsInfo->icon)) {
            Storage::delete('public/' . $cmsInfo->icon);
        }
        $cmsInfo->icon = $request->file('icon')->store('cms_icons', 'public');
    }

    // Remove icon
    if ($request->input('remove_icon') == '1' && $cmsInfo->icon) {
        Storage::delete('public/' . $cmsInfo->icon);
        $cmsInfo->icon = null;
    }

    // Handle background upload
    if ($request->hasFile('background')) {
        if ($cmsInfo->background && Storage::exists('public/' . $cmsInfo->background)) {
            Storage::delete('public/' . $cmsInfo->background);
        }
        $cmsInfo->background = $request->file('background')->store('cms_backgrounds', 'public');
    }

    // Remove background
    if ($request->input('remove_background') == '1' && $cmsInfo->background) {
        Storage::delete('public/' . $cmsInfo->background);
        $cmsInfo->background = null;
    }

    // Handle multiple picture uploads
    $picturePaths = $cmsInfo->picture ? explode(',', $cmsInfo->picture) : [];
    $uploads = [];

    if ($request->input('remove_picture')) {
        $picturesToRemove = explode(',', $request->input('remove_picture'));
        $remainingPictures = array_diff($picturePaths, $picturesToRemove);

        foreach ($picturesToRemove as $picture) {
            if (Storage::exists('public/' . $picture)) {
                Storage::delete('public/' . $picture);
            }

            CmsUploads::where('filename',basename($picture))
            ->where('foreign_id',$cmsInfo->id)
            ->where('class','Info')
            ->delete();
        }

        $picturePaths = $remainingPictures;
    }

    // Handle multiple pictures uploads
    if ($request->hasFile('pictures')) {
        foreach ($request->file('pictures') as $index => $file) {
            $filename = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('cms_pictures', $filename, 'public');
            $picturePaths[] = $filePath;

            // Store in uploads table
            $uploads[] = CmsUploads::create([
                'user_id' => Auth::id() ?? 1,
                'class' => 'Info',
                'foreign_id' => $cmsInfo->id,
                'filename' => $filename,
                'fullpath' => $filePath,
                'safe' => 1,
                'mimetype' => $file->getMimeType(),
                'filesize' => $file->getSize(),
                'height' => getimagesize($file)[1],
                'width' => getimagesize($file)[0],
                'position' => 0,
                'field' => 'images',
                'status' => 0,
                'text_el' => $request->input('caption_el')[$index] ?? null,
                'text_en' => $request->input('caption_en')[$index] ?? null,
            ]);
        }
    }

    // Caption Update logic
    if($request->has('caption_el_existing')||$request->has('caption_en_existing')){
        foreach($picturePaths as $index => $picture) {
            CmsUploads::where('filename',basename($picture))
            ->where('foreign_id',$cmsInfo->id)
            ->where('class','Info')
            ->update([
                'text_el' => $request->input('caption_el_existing')[$index] ?? null,
                'text_en' => $request->input('caption_en_existing')[$index] ?? null,
            ]);
        }
    }

    $cmsInfo->picture = implode(',', $picturePaths);
    $cmsInfo->save();

    return redirect()->back()->with('success', 'CMS Info updated successfully!');
}



    public function destroy($id)
{
    $cmsInfo = CmsInfo::findOrFail($id);
    
    $uploads = CmsUploads::where('foreign_id', $id)->get();

    foreach ($uploads as $upload) {
        if (Storage::exists('public/' . $upload->fullpath)) {
            Storage::delete('public/' . $upload->fullpath);
        }
 
        $upload->delete();
    }

    $cmsInfo->delete();

    return redirect()->route('cmsinfo_lisitng')->with('success', 'CMS Info deleted successfully.');
}

public function deleteMultiple(Request $request)
    {
        $cmsInfoIds = $request->input('cmsinfo_ids');
    
        if (!empty($cmsInfoIds)) {
            $uploads = CmsUploads::whereIn('foreign_id', $cmsInfoIds)->get();

            foreach ($uploads as $upload) {
                if (Storage::exists('public/' . $upload->fullpath)) {
                    Storage::delete('public/' . $upload->fullpath);
                }

                $upload->delete();
            }

            CmsInfo::whereIn('id', $cmsInfoIds)->delete();

            return redirect()->back()->with('success', 'Selected Info deleted successfully.');
        }

        return redirect()->back()->with('error', 'No Info selected for deletion.');
    }
    
    public function cmsinfosort(Request $request)
    {
        $order = $request->input('order');

        foreach ($order as $item) {
            if (isset($item['id'], $item['position'])) {
                CmsInfo::where('id', $item['id'])->update(['position' => $item['position']]);
            }
        }

        return response()->json(['success' => true]);
    }

}

