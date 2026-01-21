<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;
use App\Traits\TraitFunctions;
use PDF;

class CategoryController extends Controller
{
    use TraitFunctions;
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $role_data = $this->checkRole(Auth::user()->role_id);
        $check_all_permission = $this->checkPermissions('category-all', $role_data);
        $check_read_permission = $this->checkPermissions('category-read', $role_data);
        if($check_read_permission == true || $check_all_permission == true){
          $write_permission = $this->checkPermissions('category-write', $role_data);
          $edit_permission = $this->checkPermissions('category-edit', $role_data);
          $delete_permission = $this->checkPermissions('category-delete', $role_data);
          $category = Category::all();
          return view('category.manage',compact('category', 'write_permission','edit_permission','delete_permission','check_all_permission'));
        }else{
            $error = "403";
            $heading = "Oops! Forbidden";
            $message = "You don't have permission to access this module";
            return view('errors.error',compact('message','error','heading'));
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('category.add');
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
            'name' => 'required',
            'status' => 'required',
            'order_number' => 'required|integer|unique:categories,order_number',
        ], 
        [
            'name.required' => 'Category Name is required',
            'status.required' => 'Status is required',
            'order_number.required' => 'Please set the Category Order Number',
            'order_number.unique' => 'The order number has already been taken, please choose another.',
        ]);
        $orderNumber = Category::max('order_number');
        if ($request->order_number > $orderNumber + 1) {
            return redirect()->back()->withInput()->withErrors(['order_number' => 'You cannot skip a number in the sequence.']);
        }
    
        Category::create([
            'name' => $request->name,
            'status' => $request->status,
            'icon' => $request->icon,
            'order_number' => $request->order_number,
            'created_by' => Auth::user()->id,
        ]);
    
        return redirect()->route('managecategory')->with('success', 'Data Added Successfully');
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
        $category = Category::find($id);
        return view('category.edit',compact('category'));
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
        $update_data = array(
            'name' => $request->name,
            'status' => $request->status,
            'icon' => $request->icon,
            'order_number' => $request->order_number,
        );
        
        $category = Category::find($request->id);
        if (!$category) {
            return redirect()->route('managecategory')->with('error', 'Category not found');
        }
    
        if ($category->order_number == $request->order_number) {
            $category->update($update_data);
            return redirect()->route('managecategory')->with('success', 'Data Updated Successfully');
        }
    
        $orderNumber = Category::max('order_number');
        if ($request->order_number > $orderNumber + 1) {
            return redirect()->back()->withInput()->withErrors(['order_number' => 'Order number must be sequential and cannot skip numbers.']);
        }
    
        $existingCategory = Category::where('order_number', $request->order_number)->where('id', '!=', $request->id)->first();
    
        if (!$existingCategory) {
            return redirect()->back()->withInput()->withErrors(['order_number' => 'Order number does not exist in the sequence, so it cannot be swapped.']);
        }
        $existingCategory->order_number = $category->order_number;
        $existingCategory->save();
        
        $category->update($update_data);
        return redirect()->route('managecategory')->with('success', 'Data Updated Successfully');
    }
    

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    // public function destroy($id)
    // {
    //     $id = $_REQUEST['id'];
    //     Category::whereid($id)->delete();
    //     return redirect()->route('managecategory')->with('error','Data Deleted Successfully');
    // }
}