<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;
use App\Models\News;
use App\Models\User;
use App\Models\Search;
use Illuminate\Support\Facades\Auth;

class SearchController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    
    public function index()
    {
        $search = Search::with(['User'])->get();
        return view('search.index', compact('search'));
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
    $search=Search::find($id);
    $keyword=$search->keyword;
    $news = News::where('title', 'LIKE', "%{$keyword}%")
                ->orWhere('content', 'LIKE', "%{$keyword}%")
                ->orderBy('created_at', 'DESC')
                ->paginate(10);
    return view('search_news', compact('news', 'keyword'));
    }
    public function history()
{
    $search = Search::where('user_id', Auth::id())
                    ->orderBy('created_at', 'desc')
                    ->get();
    return view('search.show', compact('search'));
}
    public function edit($id)
{

}
   public function update(Request $request, $id)
{
    
}

    /**
     * Remove the specified resource from storage.
     */
  public function destroy($id)
{
    $search = Search::findOrFail($id);
    $search->delete();
    return redirect()->back()->with('success', 'Xóa từ khóa thành công!');
}

}
