<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Module;
use App\Traits\TraitFunctions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleController extends Controller
{

  
   /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $permission_object = new Permission();
        $roles = Role::all();
        return view('roles.manage',compact('roles','permission_object'));
    }

   
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('roles.add');
    }
    public function roleHasPermission(Request $request)
    {
        $id = $request->input('id');
    
        // Get all permission IDs for the given role
        $rolePermissions = DB::table('role_has_permissions')
            ->where('role_id', $id)
            ->pluck('permission_id')
            ->toArray();
    
        // Get the permission names associated with the role
        $permissions = Permission::whereIn('id', $rolePermissions)
            ->pluck('name')
            ->toArray();
    
        $modules = Module::all();
    
        if ($modules->isNotEmpty()) {
            $i = 1;
            foreach ($modules as $m) {
                ?>
        <tr>
            <input type="hidden" name="module_id" value="{{ $m->id }}" id="module_id_{{ $m->id }}">
            <td><?= e($m->module_name) ?></td>
            <td class="text-center">
                <input id="checkbox<?= $i; ?>" <?= in_array($m->slug . '-all', $permissions) ? 'checked' : '' ?>
                    onclick="changePermission('<?= route('addRolePermission'); ?>', '<?= $m->id; ?>', '<?= $m->slug; ?>-all', '<?= $i++; ?>')"
                    type="checkbox">
            </td>
            <td class="text-center">
                <input id="checkbox<?= $i; ?>" <?= in_array($m->slug . '-read', $permissions) ? 'checked' : '' ?>
                    onclick="changePermission('<?= route('addRolePermission'); ?>', '<?= $m->id; ?>', '<?= $m->slug; ?>-read', '<?= $i++; ?>')"
                    type="checkbox">
            </td>
            <td class="text-center">
                <input id="checkbox<?= $i; ?>" <?= in_array($m->slug . '-write', $permissions) ? 'checked' : '' ?>
                    onclick="changePermission('<?= route('addRolePermission'); ?>', '<?= $m->id; ?>', '<?= $m->slug; ?>-write', '<?= $i++; ?>')"
                    type="checkbox">
            </td>
            <td class="text-center">
                <input id="checkbox<?= $i; ?>" <?= in_array($m->slug . '-edit', $permissions) ? 'checked' : '' ?>
                    onclick="changePermission('<?= route('addRolePermission'); ?>', '<?= $m->id; ?>', '<?= $m->slug; ?>-edit', '<?= $i++; ?>')"
                    type="checkbox">
            </td>
            <td class="text-center">
                <input id="checkbox<?= $i; ?>" <?= in_array($m->slug . '-delete', $permissions) ? 'checked' : '' ?>
                    onclick="changePermission('<?= route('addRolePermission'); ?>', '<?= $m->id; ?>', '<?= $m->slug; ?>-delete', '<?= $i++; ?>')"
                    type="checkbox">
            </td>
            <td class="text-center">
                <input id="checkbox<?= $i; ?>" <?= in_array($m->slug . '-status', $permissions) ? 'checked' : '' ?>
                    onclick="changePermission('<?= route('addRolePermission'); ?>', '<?= $m->id; ?>', '<?= $m->slug; ?>-status', '<?= $i++; ?>')"
                    type="checkbox">
            </td>
        </tr>
        <?php
            }
        }
    }
    
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'name' => 'required',
    //     ],
    //     [
    //         'name.required' => 'Permission Name is required',
    //     ]);
     
    //     Role::create([
    //         'name' => $request->name,
    //         'guard_name' => $request->slug,
    //         'status' => $request->status,
    //         'created_by' => Auth::user()->id,
    //     ]);
       
    //     return redirect()->route('managerole')->with('success','Data Added Successfully');
    // }
    public function store(Request $request)
    {
        $request->validate([
           'name' => 'required',
        ], [
            'name.required' => 'Role Name is required',
        ]);
    
        if ($request->filled('name')) {
            $existingRole = Role::where('name', $request->name)->first();
    
            if ($existingRole) {
                return redirect()->route('managerole')->with('error', 'This user already exists.');
            }
        }
        Role::create([
            'name' => $request->name,
            'guard_name' => $request->slug,
            'status' => $request->status,
            'created_by' => Auth::user()->id,
        ]);
        return redirect()->route('managerole')->with('success', 'Data Added Successfully');
    }
    
    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $role = Role::find($id);
        return view('roles.edit',compact('role'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required',
        ], [
             'name.required' => 'Role Name is required',
        ]);

        $update_data = array(
            'name' => $request->name,
            'guard_name' => $request->slug,
            'status' => $request->status,
        );
        Role::whereid($request->id)->update($update_data);
        return redirect()->route('managerole')->with('success','Data Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $id = $_REQUEST['id'];
        Role::whereid($id)->delete();
        return redirect()->route('managerole')->with('error','Data Deleted Successfully');
    }

    public function changeStatus()
    {
        $id = $_REQUEST['id'];
        $status = $_REQUEST['status'];
        $update_data = array(
            'status' => $status,
        );
        Role::whereid($id)->update($update_data);
        return redirect()->route('managerole');
    }

    public function addRolePermission(){
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
        $role_id = $_REQUEST['id'];
        $module_id = $_REQUEST['module_id'];
        $permission_name = $_REQUEST['permission_name'];
        $checked = $_REQUEST['checked'];
        $role = Role::findOrFail($role_id);
        if($checked =='1'){
            $permission_result = Permission::create([
                'name' =>  $permission_name,
                'guard_name' => $role->guard_name,
                'status' => '1',
                'created_by' => Auth::user()->id,
            ]);
            $role->givePermissionTo($permission_result->id);
        }else if($checked =='0'){
            $permission_object = new Permission();
            $permission = Permission::wherename($permission_name)->get();
            $role->revokePermissionTo($permission);
            $permission_object->whereid($permission[0]->id)->delete();
        }
    }
}