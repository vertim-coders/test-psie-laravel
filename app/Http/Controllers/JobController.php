<?php


namespace App\Http\Controllers;
use App\Models\Application;
use App\Models\Job;
use Illuminate\Http\Request;

class JobController extends Controller
{
    // Liste paginée des offres
    public function index(Request $request)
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
    public function show($id)
    {
        $job = Job::findOrFail($id);
        return response()->json($job);
    }

    // Créer une offre 
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'company' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'description' => 'required|string',
            'salary_min' => 'required|numeric',
            'salary_max' => 'required|numeric',
            'published_at' => 'required|date',
        ]);

        $job = Job::create($validated);

        return response()->json([
            'message' => 'Offre créée avec succès',
            
        ], 201);
    }

    //  Modifier une offre 
    public function update(Request $request, $id)
    {
        $job = Job::findOrFail($id);

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'company' => 'sometimes|string|max:255',
            'location' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'salary_min' => 'sometimes|numeric',
            'salary_max' => 'sometimes|numeric',
            'published_at' => 'sometimes|date',
        ]);

        $job->update($validated);

        return response()->json([
            'message' => 'Offre mise à jour avec succès',
            'job' => $job
        ]);
    }

    // Supprimer une offre 
    public function destroy($id)
    {
        $job = Job::findOrFail($id);
        $job->delete();

        return response()->json(['message' => 'Offre supprimée avec succès']);
    }


   // Liste toutes les candidatures pour une offre donnée.
  
    public function listByJob($jobId)
    {
     
        $applications = Application::with('user')
            ->where('job_id', $jobId)
            ->get();

        return response()->json([
            'message' => 'Liste des candidatures pour le job '.$jobId,
            'applications' => $applications
        ]);
    }

   // Modifier le statut d’une candidature.
  
    public function updateStatus(Request $request, $applicationId)
    {
        $validated = $request->validate([
            'status' => 'required|in:submitted,reviewed,rejected',
        ]);

        $application = Application::find($applicationId);

        if (!$application) {
            return response()->json(['error' => 'Candidature non trouvée.'], 404);
        }

        $application->status = $validated['status'];
        $application->save();

        return response()->json([
            'message' => 'Statut de la candidature mis à jour avec succès.',
            'application' => $application
        ]);
    }
}
