<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        return view('projects.index', ['projects' => Project::latest()->paginate(9)]);
    }

    public function show(Project $project)
    {
        return view('projects.show', compact('project'));
    }
}