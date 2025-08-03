<?php

namespace App\Http\Controllers\backend;

use App\Charts\FeauturedPost;
use App\Http\Controllers\Controller;
use App\Models\Audit;
use App\Models\Comment;
use App\Models\Post;
use App\Models\Role;
use App\Models\User;
use Carbon\Carbon;
use ConsoleTVs\Charts\Classes\Chartjs\Chart;
use Illuminate\Http\Request;
use Session;

class DashboardController extends Controller
{
    //
    public function __construct()
    {
        
        Session::put("ModuleActive", "dashboard");
    }

    public function index()
    {
        $chart = new FeauturedPost;
        $chart->buildChartTop5ByViews();

        $totalPost = Post::count();
        $totalUser = User::count();
        $totalComment = Comment::count();
        $totalView = Post::sum('views_count');

        return view('backend.dashboard', compact('chart', 'totalPost', 'totalUser', 'totalComment', 'totalView'));
    }
}
