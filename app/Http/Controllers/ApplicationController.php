<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Job;
use App\Http\Requests\StoreApplicationRequest;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    use AuthorizesRequests;
    public function store(StoreApplicationRequest $r, Job $job)
    {
        $data = $r->validated();
        $cvPath = null;

        if ($r->hasFile('cv')) {
            $cvPath = $r->file('cv')->store('cvs', 'public');
        }

        $app = Application::create([
            'user_id' => $r->user()->id,
            'job_id' => $job->id,
            'cover_letter' => $data['cover_letter'] ?? null,
            'cv_path' => $cvPath,
            'status' => 'submitted',
        ]);
        return response()->json($app, 201);
    }

    public function mine(Request $r)
    {
        return Application::with('job')->where('user_id', $r->user()->id)->latest()->get();
    }

    public function index(Request $r, Job $job)
    {
        $this->authorize('view', $job); // admin via policy before()
        $q = Application::where('job_id', $job->id)->with('user');
        if ($status = $r->query('status')) {
            $q->where('status', $status);
        }
        return $q->latest()->get();
    }

    public function updateStatus(Request $r, Application $application)
    {
        abort_unless($r->user()->role === 'admin', 403);
        $data = $r->validate(['status' => 'required|in:submitted,reviewed,rejected']);
        $application->update(['status' => $data['status']]);
        return $application->fresh();
    }
}
