<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Booking;
use App\Models\Consultation;
use App\Models\Doctor;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function admin()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Forbidden Access');
        }

        $doctorCount = Doctor::count();
        $memberCount = User::where('role', 'member')->count();
        $articleCount = Article::count();
        $bookingCount = Booking::count();
        $activeConsultationCount = 0;
        // Consultation::where('status', 'active')->count()
        $completedConsultationCount = 0;
        // Consultation::where('status', 'closed')->count()
        return view('dashboards.admin', compact(
            'doctorCount',
            'memberCount',
            'articleCount',
            'bookingCount',
            'activeConsultationCount',
            'completedConsultationCount'
        ));
    }

    public function member()
    {
        if (auth()->user()->role !== 'member') {
            abort(403, 'Forbidden Access');
        }

        $doctorCount = Doctor::count();
        $articleCount = Article::count();
        $myBookingCount = Booking::where('member_id',auth()->id())->count();
        return view('dashboards.member', compact('doctorCount','articleCount','myBookingCount'));
    }

    public function doctor()
    {
        if (auth()->user()->role !== 'doctor') {
            abort(403, 'Forbidden Access');
        }

        $doctor = auth()->user()->doctor;
        if (!$doctor) {
            abort(403, 'Forbidden Access');
        }

        $bookingCount = Booking::where('doctor_id',$doctor->id)->count();
        $pendingCount = Booking::where('doctor_id',$doctor->id)->where('status','pending')->count();
        $completedCount = Booking::where('doctor_id',$doctor->id)->where('status','completed')->count();
        return view('dashboards.doctor',compact('bookingCount','pendingCount','completedCount'));
    }
}
