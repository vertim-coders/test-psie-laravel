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
        // Authorize the creation of a new Job
        //define create logic here
    }

    public function update(UpdateJobRequest $request, Job $job)
    {
        // Authorize the update of the Job
        //define update logic here
    }

    public function destroy(Job $job)
    {
        // Authorize the deletion of the Job
        //define delete logic here
    }
}
