<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;  // <-- Import the Request class

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::all();
        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        return view('projects.create');
    }

    public function store(Request $request)  // <-- Use Request as a parameter
    {
        // Validate the input fields
        $request->validate([
            'title' => 'required',
            'description' => 'required',
        ]);

        // Store the new project
        Project::create($request->all());

        // Redirect to the index page
        return redirect()->route('projects.index');
    }

    public function show($id)
    {
        $project = Project::findOrFail($id);  // Fetch the project by ID or fail
        return view('projects.show', compact('project'));
    }

    public function edit($id)
    {
        $project = Project::findOrFail($id);  // Fetch the project by ID or fail
        return view('projects.edit', compact('project'));
    }

    public function update(Request $request, $id)  // <-- Use Request as a parameter
    {
        // Validate the input fields
        $request->validate([
            'title' => 'required',
            'description' => 'required',
        ]);

        // Fetch the project by ID
        $project = Project::findOrFail($id);

        // Update the project with new data
        $project->update($request->all());

        // Redirect to the index page
        return redirect()->route('projects.index');
    }

    public function destroy($id)
    {
        $project = Project::findOrFail($id);  // Fetch the project by ID or fail
        $project->delete();  // Delete the project

        // Redirect to the index page
        return redirect()->route('projects.index');
    }
}
