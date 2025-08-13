<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ReportScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('reports.schedules.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('reports.schedules.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        // TODO: Implement store method
        return redirect()->route('report-schedules.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): View
    {
        return view('reports.schedules.show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id): View
    {
        return view('reports.schedules.edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        // TODO: Implement update method
        return redirect()->route('report-schedules.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): RedirectResponse
    {
        // TODO: Implement destroy method
        return redirect()->route('report-schedules.index');
    }
} 