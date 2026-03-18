<?php

namespace App\Http\Controllers;

use App\Models\CmsInfo;
use App\Models\CmsMenu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class CmsMenuController extends Controller
{
    public function index()
    {
        $CmsMenues = CmsMenu::all();
        return view('cms_menu.index', compact('CmsMenues'));
    }
    
    public function create()
    {
        $CmsMenues = CmsMenu::select('id', 'name_el')->get();
        $CmsInfos = CmsInfo::select('id', 'key')->get();
        $controllerFiles = File::files(app_path('Http/Controllers'));
        $controllers = [];
        foreach ($controllerFiles as $file) {
            $filename = pathinfo($file, PATHINFO_FILENAME);
            if ($filename !== 'Controller') {


                $controllers[] = $filename;
            }
        }
        return view('cms_menu.create', compact('CmsMenues', 'controllers', 'CmsInfos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name_el' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'name_it' => 'nullable|string|max:255',
            'link' => 'nullable|string|max:255',
            'situation' => 'required|in:in_active,no_link,unity_menu,text,link',
            'parent_id' => 'nullable|integer|exists:cms_menus,id',
            'unity_options' => 'nullable|string',
            'text_option' => 'nullable|string',
        ]);
   
        if ($request->parent_id) {
            $parent = CmsMenu::find($request->parent_id);
            if (!$parent) {
                return redirect()->back()->with('error', 'Invalid parent ID.');
            }
            if (is_null($parent->rght)) {
                $parent->rght = CmsMenu::max('rght') + 1;
                $parent->save();
            }
            CmsMenu::where('rght', '>=', $parent->rght)->increment('rght', 2);
            CmsMenu::where('lft', '>', $parent->rght)->increment('lft', 2);
   
            $lft = $parent->rght;
            $rght = $parent->rght + 1;
        } else {
            $maxRight = CmsMenu::max('rght') ?? 0;
            $lft = $maxRight + 1;
            $rght = $maxRight + 2;
        }
   
        CmsMenu::create([
            'name_el' => $request->name_el,
            'name_en' => $request->name_en,
            'name_it' => $request->name_it ?? null,
            'link' => $request->link ?? null,
            'controller' => $request->unity_options ?? null,
            'action' => $request->action ?? null,
            'controller_default' => $request->controller_default ?? 0,
            'info_key' => $request->info_key ?? null,
            'parent_id' => $request->parent_id ?? null,
            'lft' => $lft,
            'rght' => $rght,
            'status' => $request->situation,
        ]);
   
        return redirect()->route('cmsMenu.index')->with('success', 'CMS Menu item created successfully.');
    }
   
    public function edit($id)
    {
        $CmsMenu = CmsMenu::findOrFail($id);
        $CmsMenues = CmsMenu::select('id', 'name_el')->get();


        $CmsInfos = CmsInfo::select('id', 'key')->get();
        $controllerFiles = File::files(app_path('Http/Controllers'));
        $controllers = [];
        foreach ($controllerFiles as $file) {
            $filename = pathinfo($file, PATHINFO_FILENAME);
            if ($filename !== 'Controller') {
                $controllers[] = $filename;
            }
        }
        return view('cms_menu.edit', compact('CmsMenu', 'CmsMenues','CmsInfos', 'controllers'));
    }

    public function update(Request $request, $id)
    {
        $CmsMenu = CmsMenu::findOrFail($id);
        $oldParentId = $CmsMenu->parent_id;
        $request->validate([
            'name_el' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'name_it' => 'nullable|string|max:255',
            'link' => 'nullable|string|max:255',
            'situation' => 'required|in:in_active,no_link,unity_menu,text,link',
            'parent_id' => 'nullable|integer|exists:cms_menus,id',
            'info_key' => 'nullable|string',
            'unity_options' => 'nullable|string',
        ]);
   
        if ($request->parent_id == $oldParentId) {
            $CmsMenu->update([
                'name_el' => $request->name_el,
                'name_en' => $request->name_en,
                'name_it' => $request->name_it ?? null,
                'link' => $request->link ?? $CmsMenu->link,
                'parent_id' => $request->parent_id ?? $CmsMenu->parent_id,
                'status' => $request->situation ?? $CmsMenu->status,
                'info_key' => $request->situation == 'text' ? $request->info_key : null, 
                'controller' => $request->situation == 'unity_menu' ? $request->unity_options : null, 
            ]);
        } else {

            $width = $CmsMenu->rght - $CmsMenu->lft + 1;
            CmsMenu::where('rght', '>', $CmsMenu->rght)->decrement('rght', $width);
            CmsMenu::where('lft', '>', $CmsMenu->rght)->decrement('lft', $width);
   
            if ($request->parent_id) {
                $newParent = CmsMenu::find($request->parent_id);
                $newLeft = $newParent->rght;
            } else {
                $newLeft = CmsMenu::max('rght') + 1;
            }
            CmsMenu::where('rght', '>=', $newLeft)->increment('rght', $width);
            CmsMenu::where('lft', '>=', $newLeft)->increment('lft', $width);
   
            $CmsMenu->update([
                'name_el' => $request->name_el,
                'name_en' => $request->name_en,
                'name_it' => $request->name_it ?? null,
                'link' => $request->link ?? $CmsMenu->link,
                'parent_id' => $request->parent_id ?? null,
                'status' => $request->situation ?? $CmsMenu->status,
                'info_key' => $request->situation == 'text' ? $request->info_key : null,
                'controller' => $request->situation == 'unity_menu' ? $request->unity_options : null,
                'lft' => $newLeft,
                'rght' => $newLeft + $width - 1,
            ]);
        }
   
        return redirect()->route('cmsMenu.index')->with('success', 'CMS Menu updated successfully.');
    }
   
    public function destroy($id)
    {
        $CmsMenu = CmsMenu::findOrFail($id);
        $CmsMenu->delete();


        return redirect()->route('cmsMenu.index')->with('error', 'CmsMenu deleted successfully.');
    }


    public function deleteMultiple(Request $request)
    {
        $selectedCmsMenu = $request->input('cmsmenu_ids');


        if (!empty($selectedCmsMenu) && is_array($selectedCmsMenu)) {
            CmsMenu::whereIn('parent_id', $selectedCmsMenu)->delete();
            CmsMenu::whereIn('id', $selectedCmsMenu)->delete();
            return redirect()->route('cmsMenu.index')->with('error', 'Selected records deleted.');
        }


        return redirect()->route('cmsMenu.index')->with('error', 'No CmsMenu selected for deletion.');
    }
}
