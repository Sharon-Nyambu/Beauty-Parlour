<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\ServiceCategory;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $startOfMonth = Carbon::now()->startOfMonth();

        // Today's Revenue
        $revenueToday = DB::table('appointments')
            ->join('services', 'appointments.service_id', '=', 'services.id')
            ->whereDate('appointments.created_at', $today)
            ->where('appointments.status', 'completed')
            ->sum('services.price');

        // This Month's Revenue
        $revenueThisMonth = DB::table('appointments')
            ->join('services', 'appointments.service_id', '=', 'services.id')
            ->whereBetween('appointments.created_at', [$startOfMonth, Carbon::now()])
            ->where('appointments.status', 'completed')
            ->sum('services.price');

        // Today's Appointments
        $totalAppointmentsToday = DB::table('appointments')
            ->whereDate('created_at', $today)
            ->count();

        // Low Stock Items
        $lowStockItems = DB::table('inventory')
            ->where('quantity', '<', 5)
            ->count();

        // Total Customers
        $totalCustomers = DB::table('users')
            ->where('role', 'customer')
            ->count();

        // Top Services This Month
        $topServices = DB::table('appointments')
            ->join('services', 'appointments.service_id', '=', 'services.id')
            ->whereBetween('appointments.created_at', [$startOfMonth, Carbon::now()])
            ->select('services.name', DB::raw('count(*) as total'))
            ->groupBy('services.id', 'services.name')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        // Fetch all service categories
        $categories = ServiceCategory::all();

        return view('dashboard', [
            'revenueToday' => $revenueToday ?? 0,
            'revenueThisMonth' => $revenueThisMonth ?? 0,
            'totalAppointmentsToday' => $totalAppointmentsToday,
            'lowStockItems' => $lowStockItems,
            'totalCustomers' => $totalCustomers,
            'topServices' => $topServices,
            'categories' => $categories,
        ]);
    }
}
