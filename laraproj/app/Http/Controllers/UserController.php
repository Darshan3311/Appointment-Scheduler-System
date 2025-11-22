<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Appointment;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function dashboard()
    {
        $userId = session('user_id');
        $user = User::find($userId);

        if (!$user) {
            return redirect('/login');
        }

        $upcomingCount = Appointment::forUser($userId)->upcoming()->count();
        $completedCount = Appointment::forUser($userId)->completed()->count();
        $cancelledCount = Appointment::forUser($userId)->cancelled()->count();

        $appointments = Appointment::with(['provider', 'service', 'timeSlot'])
            ->forUser($userId)
            ->orderBy('appointment_date', 'desc')
            ->orderBy('start_time', 'desc')
            ->get();

        return view('user.dashboard', compact('user', 'appointments', 'upcomingCount', 'completedCount', 'cancelledCount'));
    }

    public function showBookingPage()
    {
        return view('user.book-appointment');
    }

    public function showConfirmation()
    {
        return view('user.confirmation');
    }
}
