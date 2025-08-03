<?php

namespace App\Charts;

use App\Models\Post;
use ConsoleTVs\Charts\Classes\Chartjs\Chart;

class FeauturedPost extends Chart
{
    /**
     * Initializes the chart.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    public function buildChartTop5ByViews($data = [], $byTime = null)
    {
        $top5ByViews = Post::where('status', 'public')
            ->where('created_at', '>=', carbon()::now()->subWeek())
            ->orderBy('views_count', 'desc')
            ->take(5)
            ->select('title', 'views_count')
            ->get();

        if ($top5ByViews->isEmpty() || $top5ByViews->count() < 5) {
            $top5ByViews = Post::where('status', 'public')
                ->where('created_at', '>=', carbon()::now()->subMonth())
                ->orderBy('views_count', 'desc')
                ->take(5)
                ->select('title', 'views_count')
                ->get();
        }

        if ($top5ByViews->isEmpty() || $top5ByViews->count() < 5) {
            $top5ByViews = Post::where('status', 'public')
                ->orderBy('views_count', 'desc')
                ->take(5)
                ->select('title', 'views_count')
                ->get();
        }
        // dd($top5ByViews->toArray());
        $viewCount = $top5ByViews->pluck('views_count')->toArray();

        $this->title('Top 5 Bài Viết Được Xem Nhiều Nhất');
        $this->type('bar');
        $this->labels(['Top 1', 'Top 2', 'Top 3', 'Top 4', 'Top 5']);
        $this->dataset('Số lượt xem', 'bar', $viewCount)
            ->options([
                'backgroundColor' => [
                    'rgba(255, 99, 132, 0.2)',
                    'rgba(255, 159, 64, 0.2)',
                    'rgba(255, 205, 86, 0.2)',
                    'rgba(75, 192, 192, 0.2)',
                    'rgba(54, 162, 235, 0.2)',
                ],
                'borderColor' => [
                    'rgb(255, 99, 132)',
                    'rgb(255, 159, 64)',
                    'rgb(255, 205, 86)',
                    'rgb(75, 192, 192)',
                    'rgb(54, 162, 235)',
                ],
                'borderWidth' => 1
            ]);
    }
}
