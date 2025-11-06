<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Http\Requests\StoreJobRequest;
use App\Http\Requests\UpdateJobRequest;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;

class JobController extends Controller
{
    use AuthorizesRequests;

    // Display a listing of the resource.
public function index(Request $request): JsonResponse
{
    // Build the query to fetch jobs
    $query = Job::query()
        ->withCount('applications'); // ➜ add this line to count applications

    if ($request->has('search')) {
        $search = $request->search;
        $query->where(function ($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
              ->orWhere('company', 'like', "%{$search}%")
              ->orWhere('location', 'like', "%{$search}%");
        });
    }

    $jobs = $query->orderBy('published_at', 'desc')->paginate(10);

    return response()->json($jobs);
}

    // Display the specified resource.

    public function show(Job $job): JsonResponse
    {
        return response()->json($job);
    }

    // Store a newly created resource in storage.

    public function store(StoreJobRequest $r): JsonResponse
    {
        // Authorize the creation of a new Job
         $this->authorize('create', Job::class);
        //define create logic here
            $data = $r->validated();
            $job = Job::create($data);

        return response()->json(['message' => 'Offre créée', 'job' => $job], 201);
    }

    // Update the specified resource in storage.

    public function update(UpdateJobRequest $r, Job $job): JsonResponse
    {
        // Authorize the update of the Job
            $this->authorize('update', $job);

        //define update logic here
            $data = $r->validated();
            $job->update($data);

        return response()->json(['message' => 'Offre modifiée', 'job' => $job]);


    }

    // Remove the specified resource from storage.

    public function destroy(Job $job)
    {
        // Authorize the deletion of the Job
            $this->authorize('delete', $job);
        //define delete logic here
            $job->delete();

        return response()->json(['message' => 'Offre supprimée']);
    }
}
