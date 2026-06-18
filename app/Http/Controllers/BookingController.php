<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Doctor;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('viewAny', Booking::class);

        if (auth()->user()->role == 'doctor') {
            $doctor = auth()->user()->doctor;
            if (!$doctor) {
                abort(403, 'Forbidden Access');
            }

            $bookings = Booking::with(['member','doctor.user','consultation'])->where('doctor_id',$doctor->id)->get();
        }
        else {
            $bookings = Booking::with(['member','doctor.user','consultation'])->get();
        }

        return view('bookings.index',compact('bookings'));
    }

    public function memberCreate(Doctor $doctor)
    {
        if (auth()->user()->role !== 'member') {
            abort(403, 'Forbidden Access');
        }

        return view('bookings.formember.createBooking',compact('doctor'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    public function memberStore(Request $request)
    {
        if (auth()->user()->role !== 'member') {
            abort(403, 'Forbidden Access');
        }

        $request->validate([
            'doctor_id' => 'required',
            'booking_date' => 'required',
            'booking_time' => 'required'
        ]);

        $doctor = Doctor::findOrFail($request->doctor_id);
        $schedule = explode('|', $doctor->schedule); // Mecah jadwal dokter soalnya ada |
        $practiceDays = explode(',', trim($schedule[0])); // Buat ambil hari praktik dokter
        $selectedDay = date('l',strtotime($request->booking_date)); // Buat ambil hari dari tanggal yang dipilih

        // Buat validasi hari praktik
        if (!in_array($selectedDay, $practiceDays)) {
            return back()->withErrors(['booking_date' => 'Doctor is not available on that day.'])->withInput();
        }

        // Buat ambil jam mulai dan selesai praktik
        $time = explode('-', trim($schedule[1]));
        $start = trim($time[0]);
        $end = trim($time[1]);

        // Buat validasi jam praktik
        if ($request->booking_time < $start || $request->booking_time > $end) {
            return back()->withErrors(['booking_time' => 'Doctor is not available at that time.'])->withInput();
        }

        Booking::create([
            'member_id' => auth()->id(),
            'doctor_id' => $request->doctor_id,
            'booking_date' => $request->booking_date,
            'booking_time' => $request->booking_time,
            'status' => 'pending'
        ]);

        return redirect()->route('member.dashboard')->with('success','Booking created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Booking $booking)
    {
        $this->authorize('view', $booking);

        $booking->load(['member','doctor.user','consultation']);
        return view('bookings.showBooking',compact('booking'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Booking $booking)
    {
        $this->authorize('update', $booking);

        return view('bookings.editBooking',compact('booking'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Booking $booking)
    {
        $this->authorize('update', $booking);

        $request->validate(['status' => 'required|in:pending,approved,completed,cancelled']);
        $booking->update(['status' => $request->status]);
        return redirect()->route('bookings.index')->with('success', 'Booking status updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Booking $booking)
    {
        $this->authorize('delete', $booking);

        $booking->delete();
        return redirect()->route('bookings.index')->with('success', 'Booking deleted successfully');
    }

    public function myBookings()
    {
        if (auth()->user()->role !== 'member') {
            abort(403, 'Forbidden Access');
        }

        $bookings = Booking::with(['doctor.user','consultation'])->where('member_id',auth()->id())->latest()->get();
        return view('bookings.formember.myBookings',compact('bookings'));
    }
}
