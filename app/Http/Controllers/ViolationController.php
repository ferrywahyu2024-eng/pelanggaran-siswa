<?php

namespace App\Http\Controllers;

use App\Models\Violation;
use Illuminate\Http\Request;

class ViolationController extends Controller
{
    public function index()
    {
        $violations = Violation::paginate(10);
        return view('violations.index', compact('violations'));
    }

    public function create()
    {
        return view('violations.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:violations,name',
            'category' => 'required|in:ringan,sedang,berat',
            'points' => 'required|integer|min:0',
            'description' => 'nullable|string',
        ]);

        Violation::create($validated);
        return redirect()->route('violations.index')
                       ->with('success', 'Jenis pelanggaran berhasil ditambahkan.');
    }

    public function edit(Violation $violation)
    {
        return view('violations.edit', compact('violation'));
    }

    public function update(Request $request, Violation $violation)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:violations,name,'.$violation->id,
            'category' => 'required|in:ringan,sedang,berat',
            'points' => 'required|integer|min:0',
            'description' => 'nullable|string',
        ]);

        $violation->update($validated);
        return redirect()->route('violations.index')
                       ->with('success', 'Jenis pelanggaran berhasil diperbarui.');
    }

    public function destroy(Violation $violation)
    {
        if ($violation->studentViolations()->exists()) {
            return redirect()->route('violations.index')
                           ->with('error', 'Jenis pelanggaran tidak dapat dihapus karena sudah digunakan.');
        }

        $violation->delete();
        return redirect()->route('violations.index')
                       ->with('success', 'Jenis pelanggaran berhasil dihapus.');
    }
}
