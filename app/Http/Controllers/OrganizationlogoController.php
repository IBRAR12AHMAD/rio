<?php

namespace App\Http\Controllers;

use App\Models\organizationlogo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrganizationlogoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
    */

    public function index()
    {
        $organizationlogo = organizationlogo::all();
        return view('logo.manage', compact('organizationlogo'));
    } 
    

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    // public function updateOrgLogo(Request $request)
    // {
    //     // Validate the incoming request
    //     $request->validate([
    //         'org_logo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
    //     ]);
    
    //     if ($request->hasFile('org_logo')) {
    //         $destinationPath = 'organizationlogo';
    //         $uniqueName = time() . '_' . $request->org_logo->getClientOriginalName();
    //         $originalName = $request->org_logo->getClientOriginalName();
    //         $request->org_logo->move(public_path($destinationPath), $uniqueName);
    //         organizationlogo::updateOrCreate(
    //             ['id' => 5],
    //             ['org_logo' => $originalName]
    //         );
    
    //         return redirect()->back()->with('success', 'Profile updated successfully.');
    //     }
    
    //     return redirect()->back()->with('error', 'Please select a valid image.');
    // }

    // public function updateOrgLogo(Request $request)
    // {
    //     // Validate the incoming request
    //     $request->validate([
    //         'org_logo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
    //     ]);

    //     if ($request->hasFile('org_logo')) {
    //         $destinationPath = public_path('organizationlogo');
            
            
    //         $originalName = $request->org_logo->getClientOriginalName();
    //         $existingLogo = OrganizationLogo::find(1);
    //         if ($existingLogo && file_exists($destinationPath . '/' . $existingLogo->org_logo)) {
    //             unlink($destinationPath . '/' . $existingLogo->org_logo);
    //         }
    //         $request->org_logo->move($destinationPath, $originalName);
    //         OrganizationLogo::updateOrCreate(
    //             ['id' => 1],
    //             ['org_logo' => $originalName]
    //         );

    //         return redirect()->redirect('managelogo')->with('success', 'Profile updated successfully.');
    //     }

    //     return redirect()->redirect('managelogo')->with('error', 'Please select a valid image.');
    // }
    public function updateOrgLogo(Request $request)
    {
        // Validate the incoming request
        $request->validate([
            'org_logo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
    
        if ($request->hasFile('org_logo')) {
            $destinationPath = public_path('organizationlogo');
            
            $originalName = $request->org_logo->getClientOriginalName();
            $existingLogo = OrganizationLogo::find(1);
            
            if ($existingLogo && file_exists($destinationPath . '/' . $existingLogo->org_logo)) {
                unlink($destinationPath . '/' . $existingLogo->org_logo);
            }
    
            $request->org_logo->move($destinationPath, $originalName);
    
            OrganizationLogo::updateOrCreate(
                ['id' => 1],
                ['org_logo' => $originalName]
            );
    
            return redirect()->route('managelogo')->with('success', 'Profile updated successfully.');
        }
    
        return redirect()->route('managelogo')->with('error', 'Please select a valid image.');
    }
    
    
    /**
     * Display the specified resource.
     *
     * @param  \App\Models\organizationlogo  $organizationlogo
     * @return \Illuminate\Http\Response
     */
    public function show(organizationlogo $organizationlogo)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\organizationlogo  $organizationlogo
     * @return \Illuminate\Http\Response
     */
    public function edit($id, organizationlogo $organizationlogo)
    {
        $organizationlogo = organizationlogo::find($id);
        return view('logo.edit', compact('organizationlogo'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\organizationlogo  $organizationlogo
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, organizationlogo $organizationlogo)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\organizationlogo  $organizationlogo
     * @return \Illuminate\Http\Response
     */
    public function destroy(organizationlogo $organizationlogo)
    {
        //
    }
}