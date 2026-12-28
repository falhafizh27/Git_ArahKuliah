<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AiConsultation;
use App\Models\Course;
use App\Models\Material;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'userCount' => User::count(),
            'courseCount' => Course::count(),
            'materialCount' => Material::count(),
            'consultationCount' => AiConsultation::count(),
            'recentConsultations' => AiConsultation::query()
                ->with(['user', 'course', 'feedback'])
                ->latest()
                ->limit(5)
                ->get(),
        ]);
    }
}
