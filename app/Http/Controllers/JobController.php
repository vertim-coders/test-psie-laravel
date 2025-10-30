<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Http\Requests\StoreJobRequest;
use App\Http\Requests\UpdateJobRequest;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class JobController extends Controller
{
    use AuthorizesRequests;
    public function index(Request $r)
    {
        $q = Job::query();
        if ($s = $r->query('search')) {
            $q->where(function ($qq) use ($s) {
                $qq->where('title', 'like', "%$s%")
                    ->orWhere('company', 'like', "%$s%")
                    ->orWhere('location', 'like', "%$s%");
            });
        }
        return $q->orderByDesc('published_at')->paginate(10);
    }

    public function show(Job $job)
    {
        return $job;
    }

    public function store(StoreJobRequest $request)
    {
        $this->authorize('create', Job::class);
        $job = Job::create($request->validated());
        return response()->json($job, 201);
    }

    public function update(UpdateJobRequest $request, Job $job)
    {
        $this->authorize('update', $job);
        $job->update($request->validated());
        return $job->fresh();
    }

    public function destroy(Job $job)
    {
        $this->authorize('delete', $job);
        $job->delete();
        return response()->noContent();
    }
}
