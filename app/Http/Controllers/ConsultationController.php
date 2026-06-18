<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Consultation;
use App\Models\ConsultationMessage;
use Illuminate\Http\Request;

class ConsultationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (auth()->user()->role == 'admin') {
            $consultations = Consultation::with(['booking.member','booking.doctor.user'])
                ->latest()
                ->get();
        }
        elseif (auth()->user()->role == 'doctor') {
            $doctor = auth()->user()->doctor;
            if (!$doctor) {
                abort(403, 'Forbidden Access');
            }

            $consultations = Consultation::with(['booking.member','booking.doctor.user'])
                ->where('status', 'active')
                ->whereHas('booking', function ($query) use ($doctor) {
                    $query->where('doctor_id', $doctor->id);
                })
                ->latest()
                ->get();
        }
        else {
            abort(403, 'Forbidden Access');
        }

        return view('consultations.index', compact('consultations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        abort(403, 'Forbidden Access');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        abort(403, 'Forbidden Access');
    }

    /**
     * Display the specified resource.
     */
    public function show(Consultation $consultation)
    {
        $consultation->load(['booking.member','booking.doctor.user','messages.sender']);

        if (auth()->user()->role == 'admin') {
            return view('consultations.show', compact('consultation'));
        }

        if (auth()->user()->role == 'doctor'
            && auth()->user()->doctor
            && $consultation->booking->doctor_id == auth()->user()->doctor->id) {
            return view('consultations.show', compact('consultation'));
        }

        if (auth()->user()->role == 'member'
            && $consultation->booking->member_id == auth()->id()) {
            return redirect()->route('member.consultations.show', $consultation->id);
        }

        abort(403, 'Forbidden Access');
    }

    public function memberShow(Consultation $consultation)
    {
        $consultation->load(['booking.member','booking.doctor.user','messages.sender']);

        if (auth()->user()->role !== 'member'
            || $consultation->booking->member_id !== auth()->id()) {
            abort(403, 'Forbidden Access');
        }

        return view('consultations.formember.show', compact('consultation'));
    }

    public function memberHistory()
    {
        if (auth()->user()->role !== 'member') {
            abort(403, 'Forbidden Access');
        }

        $consultations = Consultation::with(['booking.doctor.user','messages.sender'])
            ->where('status', 'closed')
            ->whereHas('booking', function ($query) {
                $query->where('member_id', auth()->id());
            })
            ->orderBy('ended_at', 'desc')
            ->get();

        return view('consultations.formember.history', compact('consultations'));
    }

    public function doctorHistory()
    {
        if (auth()->user()->role !== 'doctor' || !auth()->user()->doctor) {
            abort(403, 'Forbidden Access');
        }

        $doctor = auth()->user()->doctor;

        $consultations = Consultation::with(['booking.member','booking.doctor.user','messages.sender'])
            ->where('status', 'closed')
            ->whereHas('booking', function ($query) use ($doctor) {
                $query->where('doctor_id', $doctor->id);
            })
            ->orderBy('ended_at', 'desc')
            ->get();

        return view('consultations.history', compact('consultations'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Consultation $consultation)
    {
        abort(403, 'Forbidden Access');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Consultation $consultation)
    {
        abort(403, 'Forbidden Access');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Consultation $consultation)
    {
        abort(403, 'Forbidden Access');
    }

    public function startFromBooking(Booking $booking)
    {
        if (auth()->user()->role !== 'member' || $booking->member_id !== auth()->id()) {
            abort(403, 'Forbidden Access');
        }

        if ($booking->status !== 'approved') {
            return redirect()->route('member.bookings')
                ->with('error', 'Consultation can only be started from an approved booking.');
        }

        $consultation = Consultation::firstOrCreate(
            ['booking_id' => $booking->id],
            [
                'status' => 'active',
                'started_at' => now(),
            ]
        );

        return redirect()->route('member.consultations.show', $consultation->id)
            ->with('success', 'Consultation started successfully');
    }

    public function sendMessage(Request $request, Consultation $consultation)
    {
        $consultation->load('booking');

        if ($consultation->status !== 'active') {
            return back()->with('error', 'This consultation is already closed.');
        }

        if (!$this->canChat($consultation)) {
            abort(403, 'Forbidden Access');
        }

        $request->validate([
            'message' => 'required',
        ]);

        ConsultationMessage::create([
            'consultation_id' => $consultation->id,
            'sender_id' => auth()->id(),
            'message' => $request->message,
        ]);

        return back()->with('success', 'Message sent successfully');
    }

    public function close(Request $request, Consultation $consultation)
    {
        $consultation->load('booking');

        if (auth()->user()->role !== 'doctor'
            || !auth()->user()->doctor
            || $consultation->booking->doctor_id !== auth()->user()->doctor->id) {
            abort(403, 'Forbidden Access');
        }

        if ($consultation->status !== 'active') {
            return redirect()->route('consultations.show', $consultation->id)
                ->with('error', 'This consultation is already closed.');
        }

        $request->validate([
            'summary' => 'required',
        ]);

        $consultation->update([
            'status' => 'closed',
            'summary' => $request->summary,
            'ended_at' => now(),
        ]);

        $consultation->booking->update([
            'status' => 'completed',
        ]);

        return redirect()->route('consultations.show', $consultation->id)
            ->with('success', 'Consultation closed successfully');
    }

    private function canChat(Consultation $consultation): bool
    {
        if (auth()->user()->role == 'member') {
            return $consultation->booking->member_id === auth()->id();
        }

        if (auth()->user()->role == 'doctor' && auth()->user()->doctor) {
            return $consultation->booking->doctor_id === auth()->user()->doctor->id;
        }

        return false;
    }
}
