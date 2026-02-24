<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        if (!session()->has('students')) {
            session(['students' => [
                ['name' => 'Zander', 'age' => 18, 'course' => 'BSIS']
            ]]);
        }

        $students = session('students');
        return view('students', compact('students'));
    }

    public function create()
    {
        return view('create-student');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'course' => 'required|string|max:255',
            'age' => 'required|integer|min:1',
        ]);

        $students = session('students', []);
        $students[] = [
            'name' => $request->name,
            'course' => $request->course,
            'age' => $request->age
        ];
        session(['students' => $students]);

        return redirect()->route('students.index');
    }

    // Show edit form
    public function edit($index)
    {
        $students = session('students', []);
        if (!isset($students[$index])) {
            return redirect()->route('students.index');
        }
        $student = $students[$index];
        return view('edit-student', compact('student', 'index'));
    }

    // Update student
    public function update(Request $request, $index)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'course' => 'required|string|max:255',
            'age' => 'required|integer|min:1',
        ]);

        $students = session('students', []);
        if (isset($students[$index])) {
            $students[$index] = [
                'name' => $request->name,
                'course' => $request->course,
                'age' => $request->age
            ];
            session(['students' => $students]);
        }

        return redirect()->route('students.index');
    }

    // Delete student
    public function destroy($index)
    {
        $students = session('students', []);
        if (isset($students[$index])) {
            unset($students[$index]);
            // Reindex array
            $students = array_values($students);
            session(['students' => $students]);
        }
        return redirect()->route('students.index');
    }
} 