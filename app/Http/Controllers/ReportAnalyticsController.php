<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ReportAnalyticsController extends Controller
{
    /**
     * Display analytics index.
     */
    public function index(): View
    {
        return view('reports.analytics.index');
    }

    /**
     * Show analytics for a specific report.
     */
    public function show($report): View
    {
        return view('reports.analytics.show', compact('report'));
    }

    /**
     * Get analytics data.
     */
    public function data(Request $request)
    {
        return response()->json([]);
    }

    /**
     * Export analytics data.
     */
    public function export(Request $request)
    {
        return response()->json([]);
    }
} 