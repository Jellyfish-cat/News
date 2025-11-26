<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;
use App\Models\News;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    
    public function index()
    {
        $user = User::with(['Comments', 'News'])->get();
        return view('user.index', compact('user'));
    }
    public function main()
    {

    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $user = User::with(['Comments','News'])->findOrFail($id);
        return view('user.detail', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    
    public function edit($id)
{
    $user = User::findOrFail($id); // luôn trả về 1 model
    return view('user.edit', compact('user'));
}


    /**
     * Update the specified resource in storage.
     */
   public function update(Request $request, $id)
{
    $request->validate([
        'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);
    $user=User::find($id);
    $filename=$user->avatar;
    if ($request->hasFile('avatar')) {

        // Xóa ảnh cũ
        if (!empty($obj->avatar)) {
            Storage::disk('public')->delete('upload/' . $obj->image);
        }

        $filename = $request->file('avatar')->getClientOriginalName();
        $request->file('avatar')->storeAs('upload', $filename, 'public');
    }
    $user->avatar= $filename;
    $user->name = $request->name;
    $user->email = $request->email;
    $user->bio = $request->bio;
    $user->save();
    return redirect()->route('user.detail', $user->id)
                     ->with('success', 'Cập nhật hồ sơ thành công!');
}


    /**
     * Remove the specified resource from storage.
     */
  public function destroy($id)
{
    $user = User::findOrFail($id);
    Comment::where('user_id', $id)->delete();
    News::where('user_id', $id)->delete();
    $user->delete();
    return redirect()->back()->with('success', 'Xóa người dùng và toàn bộ dữ liệu liên quan thành công!');
}

}
