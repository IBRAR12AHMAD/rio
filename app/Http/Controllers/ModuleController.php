<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Module;
use App\Traits\TraitFunctions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ModuleController extends Controller
{
    use TraitFunctions;

    public function index()
    {
        $role_data = $this->checkRole(Auth::user()->role_id);
        $check_all_permission = $this->checkPermissions('module-all', $role_data);
        $check_read_permission = $this->checkPermissions('module-read', $role_data);
        if ($check_read_permission == true || $check_all_permission == true) {
            $write_permission = $this->checkPermissions('module-write', $role_data);
            $edit_permission = $this->checkPermissions('module-edit', $role_data);
            $delete_permission = $this->checkPermissions('module-delete', $role_data);
            $modules = Module::all();
            // return view('module.manage',compact('modules'));
            return view('module.manage', compact('modules', 'write_permission', 'edit_permission', 'delete_permission', 'check_all_permission'));
        } else {
            $error = "403";
            $heading = "Oops! Forbidden";
            $message = "You don't have permission to access this module";
            return view('errors.error', compact('message', 'error', 'heading'));
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

        $category = Category::select('id', 'name')->wherestatus(1)->get();
        return view('module.add', compact('category'));

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'module_name' => 'required',
            'icon' => 'required',
            'module_order_number' => 'required|integer',
        ], [
            'module_name.required' => 'Module Name is required',
            'module_order_number.required' => 'Module Order Number is required',
            'module_order_number.integer' => 'Module Order Number must be an integer',
        ]);
    
        $modules = Module::where('category_id', $request->category_id)->pluck('module_order_number')->toArray();
        $maxOrderNumber = !empty($modules) ? max($modules) : 0;
    
        if ($request->module_order_number > $maxOrderNumber + 1) {
            return redirect()->back()->withInput()->withErrors(['module_order_number' => 'Order number must be sequential and cannot skip numbers.']);
        }
    
        if (in_array($request->module_order_number, $modules)) {
            return redirect()->back()->withInput()->withErrors(['module_order_number' => 'Order number already exists within this category.']);
        }
    
        Module::create([
            'module_name' => $request->module_name,
            'slug' => $request->slug,
            'menu_template' => $request->menu_template,
            'icon' => $request->icon,
            'category_id' => $request->category_id,
            'status' => $request->status,
            'module_order_number' => $request->module_order_number,
            'created_by' => Auth::user()->id,
        ]);
    
        return redirect()->route('managemodule')->with('success', 'Data Added Successfully');
    }
    

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $module = Module::find($id);
        $category = Category::select('id', 'name')->wherestatus(1)->get();
        return view('module.edit', compact('module', 'category'));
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
        $update_data = [
            'module_name' => $request->module_name,
            'slug' => $request->slug,
            'menu_template' => $request->menu_template,
            'category_id' => $request->category_id,
            'icon' => $request->icon,
            'status' => $request->status,
            'module_order_number' => $request->module_order_number,
        ];
    
        $module = Module::find($request->id);
        if (!$module) {
            return redirect()->route('managemodule')->with('error', 'Module not found');
        }
        if ($module->module_order_number == $request->module_order_number) {
            $module->update($update_data);
            return redirect()->route('managemodule')->with('success', 'Data Updated Successfully');
        }
        $maxOrderNumber = Module::where('category_id', $request->category_id)->max('module_order_number');
        if ($request->module_order_number > $maxOrderNumber + 1) {
            return redirect()->back()->withInput()->withErrors(['module_order_number' => 'Order number must be sequential and cannot skip numbers.']);
        }
        $existingModule = Module::where('category_id', $request->category_id)
            ->where('module_order_number', $request->module_order_number)
            ->first();
    
        if (!$existingModule) {
            return redirect()->back()->withInput()->withErrors(['module_order_number' => 'Order number does not exist within this category, so it cannot be swapped.']);
        }
        $existingModule->module_order_number = $module->module_order_number;
        $existingModule->save();
        
        $module->update($update_data);
        return redirect()->route('managemodule')->with('success', 'Data Updated Successfully');
    }
    

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    // public function changeStatus()
    // {
    //     $id = $_REQUEST['id'];
    //     $status = $_REQUEST['status'];
    //     $update_data = array(
    //         'status' => $status,
    //     );
    //     Module::whereid($id)->update($update_data);
    //     return redirect()->route('managemodule');
    // }

    public function changeUrl(Request $request)
    {
        $oldurl = $request->old_url;
        $newurl = $request->new_url;
    
        if (!$oldurl || !$newurl) {
            return response()->json(['success' => false, 'message' => 'Both URLs are required.']);
        }
    
        $modules = Module::where('menu_template', 'LIKE', "%$oldurl%")->get();
    
        foreach ($modules as $module) {
            $module->menu_template = str_replace($oldurl, $newurl, $module->menu_template);
            $module->save();
        }
    
        return response()->json(['success' => true, 'message' => 'URLs updated successfully']);
    }
    

    // public function changeUrl(Request $request)
    // {
    //     // print_r($request->oldurl);
    //     $oldurl = $request->oldurl;
    //     $newurl = $request->newurl;
    //     $result = Module::orderBy('id', 'ASC')->get()->toArray();
    //     for ($i = 0; $i < count($result); $i++) {
    //         $description = $result[$i]['menu_template'];
    //         $updated_description = str_replace($oldurl, $newurl, $description);
    //         $MenuModel = array(

    //             'menu_template' => stripcslashes(str_replace('\r', '', preg_replace("/&#?[a-z0-9]{2,8};/", "", str_replace('\n', '', trim($updated_description))))),

    //         );

    //         Module::where('id', $result[$i]['id'])->update($MenuModel);
    //     }

    // }

}