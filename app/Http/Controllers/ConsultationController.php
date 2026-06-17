<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use Illuminate\Http\Request;

class ConsultationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Forbidden Access');
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Forbidden Access');
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Forbidden Access');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Consultation $consultation)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Forbidden Access');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Consultation $consultation)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Forbidden Access');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Consultation $consultation)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Forbidden Access');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Consultation $consultation)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Forbidden Access');
        }
    }
}
