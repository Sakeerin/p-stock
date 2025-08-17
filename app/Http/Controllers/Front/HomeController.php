<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    // หน้ารวมโครงการ
    public function index()
    {
        // $projects = Project::active()->orderBy('name')->get();
        $projects = '';
        return view('front.home', compact('projects'));
    }

    // หน้ารายการห้องภายในโครงการ
    public function project(Project $project, Request $request)
    {
        $q = $project->rooms()->orderBy('number');

        if ($status = $request->get('status')) {
            $q->where('status', $status);
        }

        if ($search = $request->get('search')) {
            $q->where(function ($qq) use ($search) {
                $qq->where('number', 'like', "%$search%")
                   ->orWhere('floor', 'like', "%$search%");
            });
        }

        $rooms = $q->paginate(24)->withQueryString();

        return view('front.project-rooms', compact('project','rooms'));
    }
}
