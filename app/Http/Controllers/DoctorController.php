<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Doctor;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DoctorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('viewAny', Doctor::class);
        $doctors = Doctor::with('user')->get();
        return view('doctors.index',compact('doctors'));
    }

    public function memberIndex()
    {
        if (auth()->user()->role !== 'member') {
            abort(403, 'Forbidden Access');
        }

        $doctors = Doctor::all();
        return view('doctors.formember.index', compact('doctors'));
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

    /**
     * Display the specified resource.
     */
    public function show(Doctor $doctor)
    {
        $this->authorize('view', $doctor);
        return view('doctors.showDoctor',compact('doctor'));
    }

    public function memberShow(Doctor $doctor)
    {
        if (auth()->user()->role !== 'member') {
            abort(403, 'Forbidden Access');
        }

        return view('doctors.formember.show', compact('doctor'));
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Doctor $doctor)
    {
        $this->authorize('update', $doctor);
        $users = User::where('role','doctor')->get();
        return view('doctors.editDoctor',compact('doctor','users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Doctor $doctor)
    {
        $this->authorize('update', $doctor);

        $request->validate([
            'name' => 'required',
            'specialization' => 'required',
            'phone' => 'required',
            'address' => 'required',
            'schedule' => 'required',
            'photo' => 'nullable|image|max:4096'
        ]);

        $data = [
            'name' => $request->name,
            'specialization' => $request->specialization,
            'phone' => $request->phone,
            'address' => $request->address,
            'schedule' => $request->schedule,
        ];

        if ($request->hasFile('photo')) {
            // Ini buat ngapus file foto sebelumnya
            if ($doctor->photo) {
                Storage::disk('public')->delete($doctor->photo);
            }

            $data['photo'] = $request->file('photo')->store('doctors', 'public');
        }

        $doctor->user->update(['name' => $request->name]);
        $doctor->update($data);
        if(auth()->user()->role == 'doctor'){
            return redirect()->route('doctor.profile')->with('success', 'Profile updated successfully');
        }
        return redirect()->route('doctors.index')->with('success', 'Doctor updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Doctor $doctor)
    {
        $this->authorize('delete', $doctor);
        $doctor->user->delete();
        return redirect()->route('doctors.index')->with('success', 'Doctor deleted successfully');
    }
}
