<?php

namespace App\Http\Controllers;

use App\Models\JobVacancy;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\JobsImport;

class JobController extends Controller
{
    public function index()
    {
        $jobs = JobVacancy::latest()->get();
        return view('jobs.index', compact('jobs'));
    }

    public function create()
    {
        return view('jobs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'company' => 'required',
            'location' => 'required',
            'salary' => 'nullable|numeric'
        ]);

        JobVacancy::create($request->all());

        return redirect()->route('jobs.index')->with('success', 'Lowongan berhasil ditambahkan!');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);

        Excel::import(new JobsImport, $request->file('file'));

        return redirect()->back()->with('success', 'Data lowongan berhasil diimport!');
    }

    public function edit($id)
    {
        $job = JobVacancy::findOrFail($id);
        return view('jobs.edit', compact('job'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required',
            'company' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'salary' => 'nullable|numeric',
        ]);

        $job = JobVacancy::findOrFail($id);
        $job->update($request->all());

        return redirect()->route('jobs.index')
            ->with('success', 'Lowongan berhasil diperbarui!');
    }
    public function destroy($id)
    {
        $job = JobVacancy::findOrFail($id);
        $job->delete();

        return redirect()->route('jobs.index')->with('success', 'Lowongan berhasil dihapus!');
    }

    public function show($id)
    {
        $job = JobVacancy::findOrFail($id);
        return view('jobs.show', compact('job'));
    }
}