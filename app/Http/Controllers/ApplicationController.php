<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\JobVacancy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ApplicationsExport;

class ApplicationController extends Controller
{
    public function index()
    {
        $applications = Application::with('user', 'job')->get();
        return view('applications.index', compact('applications'));
    }

    public function store(Request $request, JobVacancy $job)
    {
        $request->validate([
            'cv' => 'required|mimes:pdf|max:2048'
        ]);

        // Upload CV
        $cvPath = $request->file('cv')->store('cvs', 'public');

        Application::create([
            'user_id' => Auth::id(),
            'job_id' => $job->id,
            'cv' => $cvPath,
            'status' => 'pending'
        ]);

        return redirect()->back()->with('success', 'Lamaran berhasil dikirim!');
    }
    public function export(Request $request)
    {
        $filename = 'applications_' . date('Y-m-d');

        $jobId = $request->job_id ?? null;
    
        if ($jobId) {
            $job = JobVacancy::findOrFail($jobId);
            $filename .= '_' . str_replace(' ', '_', $job->title);
        }
        
        return Excel::download(new ApplicationsExport, $filename . '.xlsx');
    }

    public function updateStatus(Request $request, $id)
    {
        $app = Application::findOrFail($id);
        $app->status = $request->status;
        $app->save();

        return back()->with('success', 'Status berhasil diperbarui!');
    }
}