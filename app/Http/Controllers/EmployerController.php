<?php

namespace App\Http\Controllers;

use App\Models\Employer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use App\Models\Job;
use App\Models\Application;

class EmployerController extends Controller
{
 

    public function __construct()
    {
        $this->middleware('auth'); // Protect all routes
    }

    public function dashboard()
{
    $user = auth::user();

    // Employer jobs
    $jobs = Job::whereHas('employer', function ($q) use ($user) {
        $q->where('user_id', $user->id);
    });

    $totalJobs = $jobs->count();

    // Applications for those jobs
    $applications = Application::whereHas('job.employer', function ($q) use ($user) {
        $q->where('user_id', $user->id);
    });

    $totalApplications = $applications->count();

    $recentApplications = $applications
        ->with('job', 'user')
        ->latest()
        ->take(5)
        ->get();

    return view('employers.dashboard', [
        'totalJobs' => $totalJobs,
        'totalApplications' => $totalApplications,
        'recentApplications' => $recentApplications,
        'jobs' => $jobs->with('applications')->latest()->get()
    ]);
}

    public function index()
    {
        $employers = Employer::latest()->paginate(10);
        return view('employers.index', compact('employers'));
    }

    public function create()
    {
        return view('employers.create');
    }

    public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|min:3',
        'email' => 'required|email|unique:employers,email',
        'phone' => 'nullable|string',
        'logo' => 'nullable|image|mimes:jpg,jpeg,png,svg|max:2048',
        'description' => 'nullable|string|max:2000',
    ]);

    // Handle logo upload FIRST
    if ($request->hasFile('logo')) {
        $validated['logo'] = $request->file('logo')->store('logos', 'public');
    }

    // Create employer AFTER logo is processed
    Employer::create([
        'user_id' => $request->user()->id,
        'name' => $validated['name'],
        'email' => $validated['email'],
        'phone' => $validated['phone'] ?? null,
        'logo' => $validated['logo'] ?? null,
        'description' => $validated['description'] ?? null,
    ]);

    return redirect()->route('employers.index')
        ->with('success', 'Employer created successfully.');
}


    public function show(Employer $employer)
    {
        return view('employers.show', compact('employer'));
    }

    public function edit(Employer $employer)
    {
        $this->authorize('update', $employer); // Ensure only owner can edit
        return view('employers.edit', compact('employer'));
    }

    public function update(Request $request, Employer $employer)
{
    $this->authorize('update', $employer);

    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:employers,email,' . $employer->id,
        'phone' => 'nullable|string|max:20',
        'logo' => 'nullable|image|mimes:jpg,jpeg,png,svg|max:2048',
        'description' => 'nullable|string|max:2000',
    ]);

    if ($request->hasFile('logo')) {
        // Optional: Delete old logo
        if ($employer->logo) {
            Storage::disk('public')->delete($employer->logo);
        }
        $validated['logo'] = $request->file('logo')->store('logos', 'public');
    }

    $employer->update($validated);

    return redirect()->route('employers.index')->with('success', 'Employer updated successfully.');
}

    public function destroy(Employer $employer)
    {
        $this->authorize('delete', $employer);
        $employer->delete();

        return redirect()->route('employers.index')
            ->with('success', 'Employer deleted successfully.');
    }
}