<?php

namespace App\Http\Controllers;

use App\Models\AiConsultation;
use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentDashboardController extends Controller
{
    public function redirect(Request $request): RedirectResponse|View
    {
        if ($request->user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $consultations = AiConsultation::query()
            ->whereBelongsTo($request->user(), 'user')
            ->with('course')
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard', [
            'consultations' => $consultations,
            'consultationCount' => $request->user()->consultations()->count(),
            'courseCount' => Course::count(),
        ]);
    }
}
