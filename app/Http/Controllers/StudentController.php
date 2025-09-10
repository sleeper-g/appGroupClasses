<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // public function index()
    // {
    //     //
    // }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Group $group)
    {
        return view('students.create', compact('group'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Group $group)
    {
        $request->validate([
            'name' => 'required|string',
            'surname' => 'required|string',
        ]);

        $group->students()->create($request->all());

        return redirect()->route('groups.show', $group);
    }

    /**
     * Display the specified resource.
     */
    public function show(Group $group, $studentId)
    {
        $student = $group->students()->findOrFail($studentId);
        return view('students.show', compact('group', 'student'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    // public function edit(string $id)
    // {
    //     //
    // }

    /**
     * Update the specified resource in storage.
     */
    // public function update(Request $request, string $id)
    // {
    //     //
    // }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Group $group, Student $student)
    {
        if ($student->group_id !== $group->id) {
            abort(403);
        }

        $student->delete();

        return redirect()->route('groups.show', $group)->with('success', 'Студент удалён.');
    }
}
