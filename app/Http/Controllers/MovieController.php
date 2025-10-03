<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MovieController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Movie::query();

        // Search functionality
        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('director', 'like', "%{$search}%")
                  ->orWhere('genre', 'like', "%{$search}%");
            });
        }

        // Filter by genre
        if ($request->has('genre')) {
            $query->where('genre', $request->input('genre'));
        }

        // Filter by year
        if ($request->has('year')) {
            $query->where('year', $request->input('year'));
        }

        // Sorting
        $sortBy = $request->input('sort_by', 'created_at');
        $sortOrder = $request->input('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        // Pagination
        $perPage = $request->input('per_page', 15);
        $movies = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $movies,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'director' => 'required|string|max:255',
            'year' => 'required|integer|min:1900|max:' . (date('Y') + 5),
            'genre' => 'required|string|max:100',
            'rating' => 'nullable|numeric|min:0|max:10',
            'duration' => 'required|integer|min:1',
            'poster_url' => 'nullable|url',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors(),
            ], 422);
        }

        $movie = Movie::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Movie created successfully',
            'data' => $movie,
        ], 201);
    }

    /**
     * Search for movies based on title, director, or genre.
     */
    public function search(Request $request)
    {
        $query = $request->get('q');
        
        if (empty($query)) {
            return response()->json([
                'success' => false,
                'message' => 'Search query is required',
            ], 400);
        }

        $movies = Movie::where('title', 'LIKE', "%{$query}%")
            ->orWhere('director', 'LIKE', "%{$query}%")
            ->orWhere('genre', 'LIKE', "%{$query}%")
            ->orWhere('description', 'LIKE', "%{$query}%")
            ->paginate(15);

        return response()->json([
            'success' => true,
            'data' => $movies,
            'query' => $query,
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Movie $movie)
    {
        return response()->json([
            'success' => true,
            'data' => $movie,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Movie $movie)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
            'director' => 'sometimes|required|string|max:255',
            'year' => 'sometimes|required|integer|min:1900|max:' . (date('Y') + 5),
            'genre' => 'sometimes|required|string|max:100',
            'rating' => 'nullable|numeric|min:0|max:10',
            'duration' => 'sometimes|required|integer|min:1',
            'poster_url' => 'nullable|url',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors(),
            ], 422);
        }

        $movie->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Movie updated successfully',
            'data' => $movie,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Movie $movie)
    {
        $movie->delete();

        return response()->json([
            'success' => true,
            'message' => 'Movie deleted successfully',
        ]);
    }

    /**
     * Get movie statistics (admin only)
     */
    public function stats()
    {
        $stats = [
            'total_movies' => Movie::count(),
            'average_rating' => Movie::whereNotNull('rating')->avg('rating'),
            'genres' => Movie::select('genre')
                            ->selectRaw('count(*) as count')
                            ->groupBy('genre')
                            ->orderBy('count', 'desc')
                            ->get(),
            'movies_by_year' => Movie::select('year')
                                   ->selectRaw('count(*) as count')
                                   ->groupBy('year')
                                   ->orderBy('year', 'desc')
                                   ->limit(10)
                                   ->get(),
            'top_rated' => Movie::whereNotNull('rating')
                              ->orderBy('rating', 'desc')
                              ->limit(5)
                              ->get(['title', 'rating', 'year']),
        ];

        return response()->json([
            'success' => true,
            'data' => $stats,
        ]);
    }

    /**
     * Bulk delete movies (admin only)
     */
    public function bulkDelete(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'movie_ids' => 'required|array',
            'movie_ids.*' => 'required|integer|exists:movies,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors(),
            ], 422);
        }

        $deletedCount = Movie::whereIn('id', $request->movie_ids)->delete();

        return response()->json([
            'success' => true,
            'message' => "Successfully deleted {$deletedCount} movies",
            'deleted_count' => $deletedCount,
        ]);
    }
}
