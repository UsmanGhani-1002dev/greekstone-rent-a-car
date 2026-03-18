<?php

namespace App\Http\Controllers;

use App\Models\CmsGroups;
use Illuminate\Http\Request;

class CmsGroupsController extends Controller
{
    public function index()
    {
        $roles = CmsGroups::all();
       
        foreach ($roles as $role) {
            $role->rights = $this->getRightsFromPermit($role->permit);
        }


        return view('cms_groups.index', compact('roles'));
    }


    public function create()
    {
        $rightsOptions = ['admin', 'manage', 'delete', 'change', 'add', 'preview', 'comment', 'view', 'develop'];
        return view('cms_groups.create', compact('rightsOptions'));
    }


    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'rights' => 'required|array',
            'default' => 'boolean',
        ]);


        $rightsValues = [
            'admin' => 1,
            'manage' => 2,
            'delete' => 4,
            'change' => 8,
            'add' => 16,
            'preview' => 32,
            'comment' => 64,
            'view' => 128,
            'develop' => 2048,
        ];


        $permit = 0;
        foreach ($validatedData['rights'] as $right) {
            $permit += $rightsValues[$right];
        }


        CmsGroups::create([
            'name' => $validatedData['name'],
            'permit' => $permit,
            'default' => $validatedData['default'],
        ]);


        return redirect()->route('roles.index')->with('success', 'Role created successfully.');
    }
 
    public function edit($id)
    {
        $role = CmsGroups::findOrFail($id);
        $rightsOptions = ['admin', 'manage', 'delete', 'change', 'add', 'preview', 'comment', 'view', 'develop'];
       
        $selectedRights = $this->getRightsFromPermit($role->permit);
       
        return view('cms_groups.edit', compact('role', 'rightsOptions', 'selectedRights'));
    }
   
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'rights' => 'required|array',
            'default' => 'boolean',
        ]);


        $rightsValues = [
            'admin' => 1,
            'manage' => 2,
            'delete' => 4,
            'change' => 8,
            'add' => 16,
            'preview' => 32,
            'comment' => 64,
            'view' => 128,
            'develop' => 2048,
        ];


        $permit = 0;
        foreach ($validatedData['rights'] as $right) {
            $permit += $rightsValues[$right];
        }


        $role = CmsGroups::findOrFail($id);
        $role->update([
            'name' => $validatedData['name'],
            'permit' => $permit,
            'default' => $validatedData['default'] ? 1 : 0,
        ]);


        return redirect()->route('roles.index')->with('success', 'Role updated successfully.');
    }


    public function destroy(CmsGroups $role)
    {
        $role->delete();
        return redirect()->route('roles.index')->with('success', 'Role deleted successfully.');
    }


    public function deleteMultiple(Request $request)
    {
        $cmsgroups = $request->input('cmsgroups_ids');
   
        if (!empty($cmsgroups)) {    
            CmsGroups::whereIn('id', $cmsgroups)->delete();
            return redirect()->back()->with('error', 'Selected Groups are deleted successfully.');
        }
   
        return redirect()->back()->with('error', 'No Groups are selected for deletion.');
    }


    public function getRightsFromPermit($permit) {
        $rightsValues = [
            'admin' => 1,
            'manage' => 2,
            'delete' => 4,
            'change' => 8,
            'add' => 16,
            'preview' => 32,
            'comment' => 64,
            'view' => 128,
            'develop' => 2048,
        ];
   
        $rights = [];
        foreach ($rightsValues as $right => $value) {
            if ($permit & $value) {
                $rights[] = $right;
            }
        }
   
        return $rights;
    }
   
}
