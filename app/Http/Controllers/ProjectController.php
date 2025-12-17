<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function show($slug)
    {
        $project = Project::where('slug', $slug)->firstOrFail();

        return view('projects.show', compact('project'));
    }


    public function index()
    {
        $projects = Project::latest()->get();
        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        return view('admin.projects.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'category' => 'required',
            'thumbnail' => 'required|image',
            'description' => 'required',
        ]);

        $imageName = time().'.'.$request->thumbnail->extension();
        $request->thumbnail->move(public_path('uploads/projects'), $imageName);

        Project::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'client' => $request->client,
            'category' => $request->category,
            'project_url' => $request->project_url,
            'thumbnail' => $imageName,
            'description' => $request->description,
            'completed_at' => $request->completed_at,
        ]);

        return redirect()->route('admin.projects.index')
                         ->with('success', 'Project Created Successfully');
    }

    public function edit(Project $project)
    {
        return view('admin.projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $request->validate([
            'title' => 'required',
            'category' => 'required',
            'description' => 'required',
        ]);

        $data = $request->except('thumbnail');

        if ($request->hasFile('thumbnail')) {
            $imageName = time().'.'.$request->thumbnail->extension();
            $request->thumbnail->move(public_path('uploads/projects'), $imageName);
            $data['thumbnail'] = $imageName;
        }

        $data['slug'] = Str::slug($request->title);

        $project->update($data);

        return redirect()->route('admin.projects.index')
                         ->with('success', 'Project Updated Successfully');
    }

    public function destroy(Project $project)
    {
        $project->delete();

        return redirect()->route('admin.projects.index')
                         ->with('success', 'Project Deleted Successfully');
    }
}
