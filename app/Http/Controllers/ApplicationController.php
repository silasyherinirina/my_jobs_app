<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Job;

use App\Notifications\NewApplicationNotification;
use Illuminate\Support\Facades\Storage;

class ApplicationController extends Controller
{
    public function __construct()
{
    $this->middleware('auth')->except(['create', 'store']);
}



public function index()
{
    $applications = Application::with(['job.employer'])
        ->where('user_id', auth::id())
        ->latest()
        ->paginate(10);

    return view('applications.index', compact('applications'));
}



public function store(Request $request, $jobId)
{
    $request->validate([
        'cv' => 'required|mimes:pdf|max:2048',
        'cover_letter' => 'nullable|string|max:2000',
    ]);

    $path = $request->file('cv')->store('cvs', 'public');

    $application = Application::create([
        'job_id' => $jobId,
       
        'cv' => $path,
        'cover_letter' => $request->cover_letter,
    ]);

    // ✅ redirect with success message
    return redirect()
        ->route('jobs.show', $jobId)
        ->with('success', 'Application sent successfully!');


// 👇 Notify employer
$employerUser = $application->job->employer->user;

$employerUser->notify(new NewApplicationNotification($application));
}

    public function create(Job $job)
{
    return view('applications.create', compact('job'));
}

public function destroy($id)
{
    $application = Application::findOrFail($id);

    if ($application->user_id !== auth::id()) {
        abort(403);
    }

    // delete CV file
    if ($application->cv && Storage::disk('public')->exists($application->cv)) {
        Storage::disk('public')->delete($application->cv);
    }

    $application->delete();

    return back()->with('success', 'Application deleted successfully!');
}
    
}
