<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Mail\JobPosted;
use App\Models\Employer;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class JobController extends Controller
{

public function __construct()
{
    $this->middleware('auth')->except(['index', 'show']);
}

  public function index(Request $request)
{
    $categories = Category::all();

    $jobs = Job::with(['employer', 'category'])
        // Conditional visibility
        ->where(function ($query) {
            if (auth::check()) {
                $query->where('status', 'open') // public jobs
                      ->orWhereHas('employer', function ($q) {
                          $q->where('user_id', auth::id()); // owner jobs
                      });
            } else {
                $query->where('status', 'open'); // guests only open jobs
            }
        })
        // Filters
        ->when($request->search, function ($query) use ($request) {
            $query->where('title', 'like', '%' . $request->search . '%');
        })
        ->when($request->min_salary, function ($query) use ($request) {
            $query->where('salary', '>=', $request->min_salary);
        })
        ->when($request->max_salary, function ($query) use ($request) {
            $query->where('salary', '<=', $request->max_salary);
        })
        ->when($request->category, function ($query) use ($request) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('name', $request->category);
            });
        })
        ->latest()
        ->paginate(5)
        ->withQueryString();

    return view('jobs.index', compact('jobs', 'categories'));
}

    public function create()
{
    $employers = Employer::all();
    $categories = Category::all();
    return view('jobs.create', compact('employers', 'categories'));
}

    public function show(Job $job){
        return view('jobs.show', ['job' => $job]);
    }

  public function store(Request $request)
{
    $validated = $request->validate([
        'title'       => ['required', 'min:3'],
        'salary'      => ['required', 'integer'],
        'location'    => 'required|string|max:255',
        'employer_id' => ['required', 'exists:employers,id'],
        'category_id' => 'required|exists:categories,id',
        'status'      => 'required|in:draft,open,closed',
        'duration'    => 'required|integer|min:1|max:365',
    ]);

    // 👇 Add expiration
    $validated['expires_at'] = Carbon::now()->addDays((int) $validated['duration']);

    // 👇 Create directly
    $job = Job::create($validated);

    if ($job->employer->email) {
        Mail::to($job->employer->email)
            ->queue(new JobPosted($job));
    }

    return redirect()->route('jobs.index')
        ->with('success', 'Job created and email notification sent!');
}

    public function edit(Job $job)
{
    if (Auth::guest()) {
        return redirect('/login');
    }

    $employers = Employer::all();
    $categories = Category::All();

    return view('jobs.edit', [
        'job' => $job,
        'employers' => $employers,
        'categories' => $categories
    ]);
}
    public function update(Job $job){
        request()->validate([
        'title' => ['required', 'min:3'],
        'salary' => ['required'],
        'location' => 'required|string|max:255',
        'employer_id' => ['required', 'exists:employers,id'],
        'category_id' => 'required|exists:categories,id',
        'status' => 'required|in:open,closed',
        'duration' => 'required|integer|min:1|max:365',
    ]);

    // authorized (on hold...)
   


    $job->update([
        'title' => request('title'),
        'salary' => request('salary'),
         'employer_id' => request('employer_id'),
         'category_id' => request('category_id'),
        'status' => request('status'),
        'location' => request('location'),
        'duration' => request('duration'),
    ]);

    return redirect('/jobs/' . $job->id);
    }

    public function destroy(Job $job){
         $job->delete();

    return redirect('/jobs');
    }
}
