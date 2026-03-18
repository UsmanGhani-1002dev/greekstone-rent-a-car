<?php

namespace App\Http\Controllers;

use App\Models\CmsUploads;
use Illuminate\Http\Request;

class CmsUploadsController extends Controller
{
    public function index()
    {
        $uploads = CmsUploads::paginate(50);
        return view('cms_uploads.index', compact('uploads'));
    }

    public function edit($id)
   {
       $uploads = CmsUploads::findOrFail($id); 
       return view('cms_uploads.edit', compact('uploads'));
   }

   public function update(Request $request, $id)
   {
       $request->validate([
           'dataUploadtext_el' => 'nullable|string|max:255',
           'dataUploadtext_en' => 'nullable|string|max:255',
       ]);

       $uploads = CmsUploads::findOrFail($id);

       $uploads->update([
           'text_el' => $request->input('dataUploadtext_el'),
           'text_en' => $request->input('dataUploadtext_en'),
          
       ]);

    return redirect()->route('cmsuploads_listing')->with('success', 'File Text updated successfully!');
   }

   public function destroy($id)
    {
        $uploads = CmsUploads::findOrFail($id);
        $uploads->delete();  
        return redirect()->route('cmsuploads_listing')->with('success', 'Image/File deleted successfully.');
    }

    public function deleteMultiple(Request $request)
    {
        $cmsuploads = $request->input('cmsuploads_ids');
   
        if (!empty($cmsuploads)) {     
            CmsUploads::whereIn('id', $cmsuploads)->delete();
            return redirect()->back()->with('error', 'Selected Files are deleted successfully.');
        }
   
        return redirect()->back()->with('error', 'No Files are selected for deletion.');
    }
}
