<?php

namespace App\Http\Controllers;

use App\Models\patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class PatientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
   try {
            $query = Patient::query();

            // Filtrage par nom ou prénom
            if ($request->has('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('nom', 'LIKE', "%{$search}%")
                      ->orWhere('prenom', 'LIKE', "%{$search}%")
                      ->orWhere('numero_securite_sociale', 'LIKE', "%{$search}%");
                });
            }

            // Filtrage par genre
            if ($request->has('genre')) {
                $query->where('genre', $request->genre);
            }

            // Tri
            $sortField = $request->get('sort_by', 'nom');
            $sortDirection = $request->get('sort_dir', 'asc');
            $query->orderBy($sortField, $sortDirection);

            $patients = $query->paginate($request->get('per_page', 10));

            return response()->json([
                'success' => true,
                'data' => $patients
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching patients: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des patients'
            ], 500);
        }
    
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'nom' => 'required|string|max:255',
                'prenom' => 'required|string|max:255',
                'date_naissance' => 'required|date|before:today',
                'genre' => 'required|in:M,F',
                'adresse' => 'nullable|string|max:500',
                'telephone' => 'required|string|max:20',
                'email' => 'nullable|email|unique:patients,email',
                'antecedents_medicaux' => 'nullable|string',
                'groupe_sanguin' => 'nullable|string|max:10|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
                'numero_securite_sociale' => 'required|string|unique:patients,numero_securite_sociale|max:15'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }

            $patient = Patient::create($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Patient créé avec succès',
                'data' => $patient
            ], 201);

        } catch (\Exception $e) {
            Log::error('Error creating patient: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création du patient'
            ], 500);
        }
    }
     



    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
       try {
            $patient = Patient::findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $patient
            ]);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Patient non trouvé'
            ], 404);
        } catch (\Exception $e) {
            Log::error('Error fetching patient: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération du patient'
            ], 500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            $patient = Patient::findOrFail($id);

            $validator = Validator::make($request->all(), [
                'nom' => 'sometimes|required|string|max:255',
                'prenom' => 'sometimes|required|string|max:255',
                'date_naissance' => 'sometimes|required|date|before:today',
                'genre' => 'sometimes|required|in:M,F',
                'adresse' => 'nullable|string|max:500',
                'telephone' => 'sometimes|required|string|max:20',
                'email' => 'sometimes|nullable|email|unique:patients,email,' . $id,
                'antecedents_medicaux' => 'nullable|string',
                'groupe_sanguin' => 'nullable|string|max:10|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
                'numero_securite_sociale' => 'sometimes|required|string|unique:patients,numero_securite_sociale,' . $id . '|max:15'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }

            $patient->update($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Patient mis à jour avec succès',
                'data' => $patient
            ]);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Patient non trouvé'
            ], 404);
        } catch (\Exception $e) {
            Log::error('Error updating patient: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour du patient'
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         try {
            $patient = Patient::findOrFail($id);
            $patient->delete();

            return response()->json([
                'success' => true,
                'message' => 'Patient supprimé avec succès'
            ]);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Patient non trouvé'
            ], 404);
        } catch (\Exception $e) {
            Log::error('Error deleting patient: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression du patient'
            ], 500);
        }
    }

    public function statistics()
    {
        try {
            $stats = [
                'total' => Patient::count(),
                'by_genre' => Patient::selectRaw('genre, COUNT(*) as count')
                    ->groupBy('genre')
                    ->get(),
                'by_blood_group' => Patient::selectRaw('groupe_sanguin, COUNT(*) as count')
                    ->whereNotNull('groupe_sanguin')
                    ->groupBy('groupe_sanguin')
                    ->get(),
                'recent' => Patient::where('created_at', '>=', now()->subDays(30))->count()
            ];

            return response()->json([
                'success' => true,
                'data' => $stats
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching statistics: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des statistiques'
            ], 500);
        }
    }

}
