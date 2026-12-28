<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseCatalogController extends Controller
{
    public function index(Request $request): View
    {
        $courses = Course::query()
            ->withCount('materials')
            ->when($request->filled('q'), fn ($query) => $query->where(function ($query) use ($request): void {
                $query->where('name', 'like', '%'.$request->string('q').'%')
                    ->orWhere('code', 'like', '%'.$request->string('q').'%');
            }))
            ->when($request->filled('semester'), fn ($query) => $query->where('semester', $request->integer('semester')))
            ->orderBy('semester')
            ->paginate(12)
            ->withQueryString();

        return view('courses.index', compact('courses'));
    }

    public function materials(Request $request): View
    {
        $materials = Material::query()
            ->with('course')
            ->when($request->filled('q'), fn ($query) => $query->where(function ($query) use ($request): void {
                $query->where('title', 'like', '%'.$request->string('q').'%')
                    ->orWhere('summary_content', 'like', '%'.$request->string('q').'%');
            }))
            ->when($request->filled('course_id'), fn ($query) => $query->where('course_id', $request->integer('course_id')))
            ->when($request->filled('semester'), fn ($query) => $query->whereHas('course', fn ($query) => $query->where('semester', $request->integer('semester'))))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('materials.index', ['materials' => $materials, 'courses' => Course::orderBy('name')->get()]);
    }
}
