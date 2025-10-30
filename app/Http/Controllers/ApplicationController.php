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
        // Check if the user has already applied for this job
        // Create a new application for the job
        // Return the created application
    }

    public function mine(Request $r)
    {
        // Retrieve applications for the authenticated user
        // Return the list of applications
    }

    public function index(Request $r, Job $job)
    {
        // Retrieve applications for the specified job
        // Return the list of applications
    }

    public function updateStatus(Request $r, Application $application)
    {
        // Authorize the status update of the application
        // Update the application's status
        // Return the updated application
    }
}
