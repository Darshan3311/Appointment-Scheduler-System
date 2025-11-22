<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Provider;
use App\Models\Service;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalAppointments = Appointment::count();
        $totalProviders = Provider::active()->count();
        $totalServices = Service::active()->count();
        $todayAppointments = Appointment::where('appointment_date', Carbon::today())->count();

        $recentAppointments = Appointment::with(['user', 'provider', 'service'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact(
            'totalAppointments',
            'totalProviders',
            'totalServices',
            'todayAppointments',
            'recentAppointments'
        ));
    }
}
