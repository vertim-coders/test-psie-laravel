<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Job;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class ApplicationController extends Controller
{
     // Liste des offres avec recherche et pagination
 
    public function listJobs(Request $request)
    {
        $query = Job::query();

        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where('title', 'like', "%$search%")
                ->orWhere('company', 'like', "%$search%")
                ->orWhere('location', 'like', "%$search%");
        }

        $jobs = $query->orderByDesc('published_at')->paginate(10);

        return response()->json($jobs);
    }

    // Afficher le détail d’une offre
  
    public function jobDetails($id)
    {
        $job = Job::findOrFail($id);
        return response()->json($job);
    }

  
     // Postuler à une offre 
     
    public function applyToJob(Request $request, $jobId)
    {
        $validated = $request->validate([
            'cover_letter' => 'required|string',
            'cv_path' => 'required|file|mimes:pdf|max:2048',
        ]);

        $job = Job::findOrFail($jobId);
        $path = $request->file('cv')->store('cvs', 'public');

        $application = Application::create([
            'user_id' => Auth::id(),
            'job_id' => $job->id,
            'cover_letter' => $validated['cover_letter'],
            'cv_path' => $path,
            'status' => 'submitted',
        ]);

        return response()->json([
            'message' => 'Candidature envoyée avec succès',
            'application' => $application
        ]);
    }

   // Historique du candidat
  
    public function myApplications()
    {
        $applications = Application::where('user_id', Auth::id())
            ->with('job')
            ->get();

        return response()->json($applications);
    }
}
