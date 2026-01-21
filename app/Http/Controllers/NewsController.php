<?php

namespace App\Http\Controllers;

use App\Models\news;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Traits\TraitFunctions;

class NewsController extends Controller
{
    use TraitFunctions;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $role_data = $this->checkRole(Auth::user()->role_id);
        $check_all_permission = $this->checkPermissions('managenews-all', $role_data);
        $check_read_permission = $this->checkPermissions('managenews-read', $role_data);
        if($check_read_permission == true || $check_all_permission == true){
          $write_permission = $this->checkPermissions('managenews-write', $role_data);
          $edit_permission = $this->checkPermissions('managenews-edit', $role_data);
          $delete_permission = $this->checkPermissions('managenews-delete', $role_data);
            $fetchdatanews=news::all();
            return view('news.manage', compact('fetchdatanews', 'write_permission','edit_permission','delete_permission','check_all_permission'));
        }else{
                $error = "403";
                $heading = "Oops! Forbidden";
                $message = "You don't have permission to access this module";
                return view('errors.error',compact('message','error','heading'));
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('news.add');
    }
    public function generateUniqueId($length = 6)
    {
        $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789!@#$%^&*';
        return substr(str_shuffle(str_repeat($chars, $length)), 0, $length);
    }
    
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'category' => 'required',
            'excerpt' => 'required',
            'content' => 'required',
            'image' => 'required|image|max:2048',
            'cover_image' => 'nullable|image|max:5120',
            'publish_date' => 'required',
            'badge_text' => 'required',
            'badge_color' => 'nullable',
            'action_text' => 'nullable',
            'action_url' => 'required',
        ], [
            'title.required' => 'title is required',
            'category.required' => 'category is required',
            'excerpt.required' => 'excerpt is required',
            'content.required' => 'content is required',
            'image.required' => 'image is required',
            'image.image' => 'Only image files are allowed for the main image',
            'image.max' => 'Main image must not be larger than 2MB',
            'cover_image.image' => 'Only image files are allowed for cover image',
            'cover_image.max' => 'Cover image must not be larger than 5MB',
            'publish_date.required' => 'publish_date is required',
            'badge_text.required' => 'badge_text is required',
            'action_url.required' => 'action_url is required',
        ]);
        $imageName = null;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = $image->getClientOriginalName();
            $image->move(public_path('uploads/news&blogs'), $imageName);
        }
        
        $coverImageName = null;
        if ($request->hasFile('cover_image')) {
            $cover = $request->file('cover_image');
            $coverImageName = $cover->getClientOriginalName();
            $cover->move(public_path('uploads/news&blogs/coverimages'), $coverImageName);
        }
        
        News::create([
            'title' => $request->title,
            'category' => $request->category,
            'excerpt' => $request->excerpt,
            'content' => $request->content,
            'image' => $imageName,
            'cover_image' => $coverImageName,
            'publish_date' => $request->publish_date,
            'badge_text' => $request->badge_text,
            'badge_color' => $request->badge_color,
            'action_text' => $request->action_text,
            'action_url' => $request->action_url,
            'unique_id' => $this->generateUniqueId(),
        ]);
    
        return redirect()->route('managenews')->with('success', ucfirst($request->category) . 'Created Successfully!');

    }
    

    /**
     * Display the specified resource.
     */


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(news $news, Request $request, $id)
    {
        $editnews=news::findOrFail($id);
        return view('news.edit', compact('editnews'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:news,id',
            'title' => 'required',
            'category' => 'required',
            'excerpt' => 'required',
            'content' => 'required',
            'image' => 'nullable|image|max:2048',
            'cover_image' => 'nullable|image|max:5120',
            'publish_date' => 'required|date',
            'badge_text' => 'required',
            'badge_color' => 'nullable',
            'action_text' => 'nullable',
            'action_url' => 'required',
        ]);
    
        $news = news::findOrFail($request->id);
    
        $imageName = $news->image;
        if ($request->hasFile('image')) {
            $oldImagePath = public_path('uploads/news&blogs/' . $news->image);
            if (file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }
    
            $newImage = $request->file('image');
            $imageName = $newImage->getClientOriginalName();
            $newImage->move(public_path('uploads/news&blogs'), $imageName);
        }
    
        $coverImageName = $news->cover_image;
        if ($request->hasFile('cover_image')) {
            $oldCoverPath = public_path('uploads/news&blogs/coverimages/' . $news->cover_image);
            if (file_exists($oldCoverPath)) {
                unlink($oldCoverPath);
            }
    
            $newCover = $request->file('cover_image');
            $coverImageName = $newCover->getClientOriginalName();
            $newCover->move(public_path('uploads/news&blogs/coverimages'), $coverImageName);
        }
        $update_data = [
            'title' => $request->title,
            'category' => $request->category,
            'excerpt' => $request->excerpt,
            'content' => $request->content,
            'image' => $imageName,
            'cover_image' => $coverImageName,
            'publish_date' => $request->publish_date,
            'badge_text' => $request->badge_text,
            'badge_color' => $request->badge_color,
            'action_text' => $request->action_text,
            'action_url' => $request->action_url,
            'status' => $request->status,
            'unique_id' => $this->generateUniqueId(),
        ];
    
        news::whereId($request->id)->update($update_data);
    
        return redirect()->route('managenews')->with('success', ucfirst($request->category) . 'updated successfully!');
    }
    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(news $news)
    {
        //
    }
}
