<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use Illuminate\Http\Request;

class SkillController extends Controller
{
    public function index()
    {
        $search = request('search');

        $skills = Skill::when($search, function ($query) use ($search) {
            $query->where('skill_name', 'like', "%{$search}%");
        })
        ->orderBy('id', 'desc')
        ->paginate(10);

        return view('skills.index', compact('skills'));
    }

    public function create()
    {
        return view('skills.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'skill_name' => 'required|max:255',
            'skill_category' => 'required|max:255',
            'skill_description' => 'nullable',
        ]);

        Skill::create($request->all());

        return redirect()
            ->route('skills.index')
            ->with('success', 'Skill created successfully.');
    }

    public function edit(Skill $skill)
    {
        return view('skills.edit', compact('skill'));
    }

    public function update(Request $request, Skill $skill)
    {
        $request->validate([
            'skill_name' => 'required|max:255',
            'skill_category' => 'required|max:255',
            'skill_description' => 'nullable',
        ]);

        $skill->update($request->all());

        return redirect()
            ->route('skills.index')
            ->with('success', 'Skill updated successfully.');
    }

    public function destroy(Skill $skill)
    {
        $skill->delete();

        return redirect()
            ->route('skills.index')
            ->with('success', 'Skill deleted successfully.');
    }
}
