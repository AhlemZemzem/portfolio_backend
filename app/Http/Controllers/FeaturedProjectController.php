<?php

namespace App\Http\Controllers;

use App\Models\FeaturedProject;
use Illuminate\Http\Request;

class FeaturedProjectController extends Controller
{
    public function index()
    {
        $projects = FeaturedProject::all();
        return response()->json($projects);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,avif,svg,webp|max:2048',
            'link_video_ytb' => 'nullable|url',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('projects', 'public');
        }

        $project = FeaturedProject::create([
            'title' => $request->title,
            'photo' => $photoPath,
            'link_video_ytb' => $request->link_video_ytb,
        ]);

        return response()->json($project, 201);
    }

    public function show($id)
    {
        $project = FeaturedProject::findOrFail($id);
        return response()->json($project);
    }

    public function update(Request $request, $id)
    {
        $project = FeaturedProject::findOrFail($id);

        $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'link_video_ytb' => 'nullable|url',
        ]);

        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('projects', 'public');
            $project->photo = $photoPath;
        }

        if ($request->title) $project->title = $request->title;
        if ($request->link_video_ytb) $project->link_video_ytb = $request->link_video_ytb;

        $project->save();

        return response()->json($project);
    }

    public function destroy($id)
    {
        $project = FeaturedProject::findOrFail($id);
        $project->delete();

        return response()->json(['message' => 'Project deleted successfully']);
    }
}
