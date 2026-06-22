<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Feature;
use App\Models\Review;

class ReviewController extends Controller
{
    public function store(Request $request, Feature $feature)
    {
        $request->validate([
            'rating'  => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:1000',
            'reviewer_name' => 'required|string|max:255',
        ], [
            'rating.required'  => 'Rating wajib dipilih.',
            'rating.min'       => 'Rating minimal 1 bintang.',
            'rating.max'       => 'Rating maksimal 5 bintang.',
            'comment.required' => 'Komentar wajib diisi.',
            'comment.max'      => 'Komentar maksimal 1000 karakter.',
            'reviewer_name.required' => 'Nama pengulas wajib diisi.',
        ]);

        $review = Review::create([
            'feature_id' => $feature->id,
            'user_id'    => Auth::id(),
            'rating'     => $request->rating,
            'comment'    => $request->comment,
            'reviewer_name' => $request->reviewer_name,
        ]);

        $review->load('user');

        return response()->json([
            'success' => true,
            'review'  => [
                'id'         => $review->id,
                'user'       => $request->reviewer_name,
                'rating'     => $review->rating,
                'comment'    => $review->comment,
                'created_at' => $review->created_at->format('d M Y'),
            ],
            'avg_rating'   => round($feature->reviews()->avg('rating'), 1),
            'review_count' => $feature->reviews()->count(),
            'message'      => 'Ulasan berhasil dikirim!',
        ]);
    }

    public function destroy(Review $review)
    {
        // Hanya pemilik ulasan atau admin yang bisa menghapus
        if (Auth::id() !== $review->user_id && !Auth::user()->isAdmin()) {
            return response()->json(['success' => false, 'message' => 'Tidak diizinkan.'], 403);
        }

        $review->delete();

        return response()->json(['success' => true, 'message' => 'Ulasan dihapus.']);
    }
}
