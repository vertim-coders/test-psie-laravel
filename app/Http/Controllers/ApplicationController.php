<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Job;
use App\Http\Requests\StoreApplicationRequest;
use App\Http\Requests\UpdateApplicationStatusRequest;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class ApplicationController extends Controller
{
    use AuthorizesRequests;
public function store(StoreApplicationRequest $request, Job $job)
{
    $user = $request->user();

    // Verify if the user has already applied to this job
    $alreadyApplied = Application::where('user_id', $user->id)
        ->where('job_id', $job->id)
        ->exists();

    if ($alreadyApplied) {
        return response()->json([
            'message' => 'Vous avez déjà postulé à cette offre.'
        ], 409);
    }

    // Store the CV file
    $cvPath = $request->file('cv')->store('cvs', 'public'); // storage/app/public/cvs

    // Créate the application record
    $application = Application::create([
        'user_id' => $user->id,
        'job_id' => $job->id,
        'cover_letter' => $request->input('cover_letter') ?: null,
        'cv_path' => $cvPath,
        'status' => 'submitted',
    ]);

    // Add URL to the CV in the response
    $application->cv_url = Storage::url($cvPath);

    return response()->json([
        'message' => 'Candidature envoyée avec succès.',
        'application' => $application
    ], 201);
}

    public function mine(Request $r)
    {
        // Retrieve applications for the authenticated user
            $user = $r->user();

        $applications = Application::with('job')
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($app) {
                $app->cv_url = $app->cv_path ? Storage::url($app->cv_path) : null;
                return $app;
            });
        // Return the list of applications
        return response()->json(['applications' => $applications]);
    }

    public function index(Request $r, Job $job)
    {

        // Retrieve applications for the specified job
            $applications = Application::with('user')
            ->where('job_id', $job->id)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($app) {
                $app->cv_url = $app->cv_path ? Storage::url($app->cv_path) : null;
                return $app;
            });
        // Return the list of applications
        return response()->json(['applications' => $applications]);
    }

    public function updateStatus(UpdateApplicationStatusRequest $r, Application $application)
    {
        // Authorize the status update of the application
        $this->authorize('updateStatus', $application);
        // Update the application's status
        $data = $r->validated();

        $application->status = $data['status'];
        $application->save();
        // Return the updated application
        return response()->json(['message' => 'Statut mis à jour.', 'application' => $application]);
    }
}
