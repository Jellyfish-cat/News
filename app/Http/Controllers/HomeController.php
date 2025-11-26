<?php

namespace App\Http\Controllers;
use App\Models\Comment;
use Illuminate\Http\Request;
use App\Models\News;
use App\Models\User;
use App\Models\Search;
use App\Models\Saved_news;
class HomeController extends Controller
{
    /** 
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
      public function index()
{
    return view('home');
}
   public function thongke()
{
    // Thống kê bài viết
    $totalNews      = News::count();
    $tindaduyet   = News::where('status', 1)->count();
    $tinchuaduyet    = News::where('status', 0)->count();
    $news=News::where('status',1)->get();
    // Tổng lượt xem bài viết
    $totalViews     = News::sum('view');

    // Thống kê người dùng
    $totalUsers     = User::count();
    $user = User::where('role',0)->count();
    $admin = User::where('role',1)->count();
    $writer = User::where('role',2)->count();
    // Thống kê bình luận
    $totalComments  = Comment::where('status','!=',2)->count();
    $commentbaocao = Comment::where('status', 2)->count();
    $totalSearches   = Search::count();

    // Tìm kiếm
    $daduyetData = News::selectRaw('MONTH(created_at) as thang, COUNT(*) as tong')
    ->where('status', 1)
    ->groupBy('thang')
    ->orderBy('thang')
    ->get();

// Bài viết chưa duyệt
    $chuaduyetData = News::selectRaw('MONTH(created_at) as thang, COUNT(*) as tong')
        ->where('status', 0)
        ->groupBy('thang')
        ->orderBy('thang')
        ->get();
    
    $labels = [];
    $daduyet = [];
    $chuaduyet = [];
    for ($i=1; $i<=12; $i++) {
        $labels[] = 'Tháng '.$i;
        $daduyet[] = $daduyetData->where('thang',$i)->first()->tong ?? 0;
        $chuaduyet[] = $chuaduyetData->where('thang',$i)->first()->tong ?? 0;
    }


    // Bài viết được lưu (yêu thích)
    $totalSaved    = Saved_news::count();
    $saved = Saved_news::All();
    return view('thongke', compact(
        'totalNews',
        'tindaduyet',
        'tinchuaduyet',
        'totalViews',
        'totalUsers',
        'totalComments',
        'commentbaocao',
        'totalSearches',
        'totalSaved',
        'daduyet',
        'chuaduyet',
        'labels',
        'saved',
        'admin',
        'user',
        'writer',
        'news'
    ));
}

}
