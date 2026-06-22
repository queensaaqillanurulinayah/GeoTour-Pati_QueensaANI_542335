<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Feature;
use App\Models\User;

class FeatureController extends Controller
{
     use AuthorizesRequests;
    // ─── Halaman peta utama ───────────────────────────────────────────────────
    public function index()
    {
        $features = Feature::with(['user', 'reviews.user'])->get()->map(function ($f) {
            return $this->formatFeature($f);
        });

        $stats = [
            'points'   => Feature::where('type', 'point')->count(),
            'lines'    => Feature::where('type', 'line')->count(),
            'polygons' => Feature::where('type', 'polygon')->count(),
            'users'    => User::count(),
        ];

        return view('pages.map', compact('features', 'stats'));
    }

    // ─── Halaman tabel ────────────────────────────────────────────────────────
    public function table(Request $request)
    {
        $type  = $request->query('type', 'all');
        $query = Feature::with(['user', 'reviews']);

        if ($type !== 'all') {
            $query->where('type', $type);
        }

        $features = $query->latest()->get();

        return view('pages.table', compact('features', 'type'));
    }

    // ─── API: Ambil semua feature (JSON) ─────────────────────────────────────
    public function apiIndex()
    {
        $features = Feature::with(['user', 'reviews.user'])->get()->map(function ($f) {
            return $this->formatFeature($f);
        });

        return response()->json($features);
    }

    // ─── Simpan feature baru ─────────────────────────────────────────────────
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'type'        => 'required|in:point,line,polygon',
            'latitude'    => 'required_if:type,point|nullable|numeric',
            'longitude'   => 'required_if:type,point|nullable|numeric',
            'coordinates' => 'required_unless:type,point|nullable|json',
            'photo'       => 'nullable|image|max:5120', // max 5 MB
        ]);

        $data = [
            'user_id'     => Auth::id(),
            'name'        => $request->name,
            'description' => $request->description,
            'type'        => $request->type,
        ];

        if ($request->type === 'point') {
            $data['latitude']  = $request->latitude;
            $data['longitude'] = $request->longitude;
        } else {
            $data['coordinates'] = json_decode($request->coordinates, true);
        }

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('features', 'public');
        }

        $feature = Feature::create($data);
        $feature->load(['user', 'reviews.user']);

        return response()->json([
            'success' => true,
            'feature' => $this->formatFeature($feature),
            'message' => 'Feature berhasil disimpan!',
        ]);
    }

    // ─── Update feature ───────────────────────────────────────────────────────
    public function update(Request $request, Feature $feature)
    {
        $this->authorize('update', $feature);

        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'latitude'    => 'nullable|numeric',
            'longitude'   => 'nullable|numeric',
            'coordinates' => 'nullable|json',
            'photo'       => 'nullable|image|max:5120',
        ]);

        $data = [
            'name'        => $request->name,
            'description' => $request->description,
        ];

        // Update koordinat jika dikirim
        if ($feature->type === 'point' && $request->filled('latitude')) {
            $data['latitude']  = $request->latitude;
            $data['longitude'] = $request->longitude;
        }

        if ($feature->type !== 'point' && $request->filled('coordinates')) {
            $data['coordinates'] = json_decode($request->coordinates, true);
        }

        if ($request->hasFile('photo')) {
            // Hapus foto lama
            if ($feature->photo) {
                Storage::disk('public')->delete($feature->photo);
            }
            $data['photo'] = $request->file('photo')->store('features', 'public');
        }

        $feature->update($data);
        $feature->load(['user', 'reviews.user']);

        return response()->json([
            'success' => true,
            'feature' => $this->formatFeature($feature),
            'message' => 'Feature berhasil diperbarui!',
        ]);
    }

    // ─── Hapus feature ────────────────────────────────────────────────────────
    public function destroy(Feature $feature)
    {
        $this->authorize('delete', $feature);

        if ($feature->photo) {
            Storage::disk('public')->delete($feature->photo);
        }

        $feature->delete();

        return response()->json([
            'success' => true,
            'message' => 'Feature berhasil dihapus.',
        ]);
    }

    // ─── Format feature untuk JSON ────────────────────────────────────────────
    private function formatFeature(Feature $f): array
    {
       $reviews = $f->reviews->map(fn($r) => [
    'id'         => $r->id,
    'user'       => $r->reviewer_name ?? $r->user->name ?? 'Anonim', 
    'rating'     => $r->rating,
    'comment'    => $r->comment,
    'created_at' => $r->created_at->format('d M Y'),
]);

        $avgRating = $f->reviews->count() > 0
            ? round($f->reviews->avg('rating'), 1)
            : null;

        return [
            'id'          => $f->id,
            'name'        => $f->name,
            'description' => $f->description,
            'type'        => $f->type,
            'latitude'    => $f->latitude,
            'longitude'   => $f->longitude,
            'coordinates' => $f->coordinates,
            'photo'       => $f->photo ? asset('storage/' . $f->photo) : null,
            'created_by'  => $f->user->name ?? 'Anonim',
            'reviews'     => $reviews,
            'avg_rating'  => $avgRating,
            'review_count'=> $f->reviews->count(),
            'created_at'  => $f->created_at->format('d M Y'),
        ];
    }
}
