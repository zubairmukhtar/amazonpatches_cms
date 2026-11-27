<?php

namespace App\Http\Controllers\CMS;

use App\User;
use App\Order;
use App\Http\Controllers\Controller;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function empty()
    {
        // to counter a weird bug where login redirects to empty page
        $previous = str_replace(url('/'), '', url()->previous());
        $previous = app('router')->getRoutes()->match(app('request')->create($previous))->getName();

        if ($previous == 'login') {
            return redirect()->route('dashboard');
        }

        return view('cms.empty');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function index()
    {
        $now = Carbon::now();

        // Daily Data: Group by day of the current week
        $dailyData = Order::where('status','PAID')->selectRaw('DAYNAME(created_at) as day, SUM(price) as total')
            ->whereBetween('created_at', [
                now()->subWeek()->startOfWeek(), // Start of last week
                now()->subWeek()->endOfWeek()   // End of last week
            ])
            ->groupBy('day')
            ->orderByRaw('FIELD(day, "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday")')
            ->pluck('total', 'day');

        // Weekly Data: Group by week of the current month
        $weeklyData = Order::where('status','PAID')->selectRaw('WEEK(created_at) as week, SUM(price) as total')
            ->whereMonth('created_at', $now->month)
            ->groupBy('week')
            ->pluck('total', 'week');

        // Monthly Data: Group by month of the current year
        $monthlyData = Order::where('status','PAID')->selectRaw('MONTHNAME(created_at) as month, SUM(price) as total')
            ->whereYear('created_at', $now->year)
            ->groupBy('month')
            ->pluck('total', 'month');

            $orderStatusCounts = Order::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');
    
        // Pass data to the view
        return view('cms.dashboard', [
            'dailyData' => $dailyData,
            'weeklyData' => $weeklyData,
            'monthlyData' => $monthlyData,
            'orderStatusCounts' => $orderStatusCounts,

        ]);
    }

    /**
     *
     * @param void
     *
     */
    private function users()
    {
        return User::where('user_type', 1)->get()->count();
    }
}
