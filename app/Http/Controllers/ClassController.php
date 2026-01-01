<?php

namespace App\Http\Controllers;

use App\Models\ClassModel;
use Illuminate\Http\Request;

class ClassController extends Controller
{
    public function index()
    {
        $classes = ClassModel::withCount('students')->paginate(10);
        return view('classes.index', compact('classes'));
    }

    public function create()
    {
        return view('classes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:classes,name',
            'grade' => 'nullable|string',
        ]);

        ClassModel::create($validated);
        return redirect()->route('classes.index')
                       ->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function edit(ClassModel $class)
    {
        return view('classes.edit', compact('class'));
    }

    public function update(Request $request, ClassModel $class)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:classes,name,'.$class->id,
            'grade' => 'nullable|string',
        ]);

        $class->update($validated);
        return redirect()->route('classes.index')
                       ->with('success', 'Kelas berhasil diperbarui.');
    }

    public function destroy(ClassModel $class)
    {
        if ($class->students()->exists()) {
            return redirect()->route('classes.index')
                           ->with('error', 'Kelas tidak dapat dihapus karena masih memiliki siswa.');
        }

        $class->delete();
        return redirect()->route('classes.index')
                       ->with('success', 'Kelas berhasil dihapus.');
    }
}
