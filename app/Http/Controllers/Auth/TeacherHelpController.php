<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class TeacherHelpController extends Controller
{
    /**
     * Show teacher login help page.
     */
    public function index(): View
    {
        return view('auth.teacher-help');
    }
} 