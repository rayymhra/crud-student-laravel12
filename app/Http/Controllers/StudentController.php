<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::query();

        if ($request->has('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('class', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
        }

        $students = $query->oldest()->paginate(10);
        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'class' => 'required|string|max:255',
            'address' => 'required|string',
            'email' => 'nullable|email|max:255|unique:students,email',
            'phone' => 'nullable|string|max:20',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ], [
            'name.required' => 'Name is required',
            'class.required' => 'Class is required',
            'address.required' => 'Address is required',
            'email.email' => 'Please enter a valid email address',
            'email.unique' => 'This email is already registered',
            'photo.image' => 'The file must be an image',
            'photo.max' => 'The image size should not exceed 2MB'
        ]);

        $data = $request->only(['name', 'class', 'address', 'email', 'phone']);

        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('student-photos', 'public');
            $data['photo'] = $photoPath;
        }

        Student::create($data);

        return redirect()->route('students.index')
            ->with('success', 'Student data added successfully!');
    }

    public function show(string $id)
    {
        $student = Student::findOrFail($id);
        return view('students.show', compact('student'));
    }

    public function edit(string $id)
    {
        $student = Student::findOrFail($id);
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, string $id)
    {
        $student = Student::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'class' => 'required|string|max:255',
            'address' => 'required|string',
            'email' => 'nullable|email|max:255|unique:students,email,' . $id,
            'phone' => 'nullable|string|max:20',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->only(['name', 'class', 'address', 'email', 'phone']);

        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($student->photo) {
                Storage::disk('public')->delete($student->photo);
            }

            $photoPath = $request->file('photo')->store('student-photos', 'public');
            $data['photo'] = $photoPath;
        }

        // Handle photo removal
        if ($request->has('remove_photo') && $student->photo) {
            Storage::disk('public')->delete($student->photo);
            $data['photo'] = null;
        }

        $student->update($data);

        return redirect()->route('students.index')
            ->with('success', 'Student data updated successfully!');
    }

    public function destroy(string $id)
    {
        $student = Student::findOrFail($id);
        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Student data deleted successfully!');
    }

    // Soft delete restore method
    public function restore($id)
    {
        $student = Student::withTrashed()->findOrFail($id);
        $student->restore();

        return redirect()->route('students.index')
            ->with('success', 'Student data restored successfully!');
    }

    // Force delete method
    public function forceDelete($id)
    {
        $student = Student::withTrashed()->findOrFail($id);

        // Delete photo if exists
        if ($student->photo) {
            Storage::disk('public')->delete($student->photo);
        }

        $student->forceDelete();

        return redirect()->route('students.index')
            ->with('success', 'Student data permanently deleted!');
    }

    // Trashed students list
    public function trashed()
    {
        $students = Student::onlyTrashed()->latest()->paginate(10);
        return view('students.trashed', compact('students'));
    }
}
