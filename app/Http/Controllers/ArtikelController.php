<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ArtikelController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
        $query = Artikel::with('penulis')->latest('dibuat_pada');

        // Check if user is logged in
        if ($user = $request->user('sanctum')) {
            // Author: Only own posts (draft, review, reject, publish) - for list view
            if ($user->peran === 'author') {
                $query->where('id_penulis', $user->id);
            }
            // Editor: See 'review' status or everything? Usually editors see everything to pick up reviews
            // Admin: See everything
        } else {
            // Public: Only Published
            $query->where('status', 'publish');
        }
        
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        return $query->get();
    }

    public function stats(Request $request)
    {
        // Only Admin
        if ($request->user()->peran !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json([
            'published' => Artikel::where('status', 'publish')->count(),
            'review' => Artikel::where('status', 'review')->count(),
            'draft' => Artikel::where('status', 'draft')->count(),
        ]);
    }

    public function store(Request $request)
    {
        $user = $request->user();
        // Admin cannot write
        if ($user->peran === 'admin') {
             return response()->json(['message' => 'Admin tidak dapat menulis artikel.'], 403);
        }

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        
        $imagePath = null;
        if ($request->hasFile('gambar')) {
             $imagePath = $request->file('gambar')->store('artikel_images', 'public');
        }

        $article = Artikel::create([
            'judul' => $validated['judul'],
            'slug' => Str::slug($validated['judul']) . '-' . Str::random(5),
            'isi' => $validated['isi'],
            'gambar' => $imagePath,
            'id_penulis' => $user->id,
            'status' => 'draft', // Always draft initially? Or Author can 'submit' immediately? Default draft.
        ]);

        return response()->json($article, 201);
    }

    public function show($id)
    {
        $article = Artikel::with('penulis')->find($id); // find() returns null if not found, findOrFail throws 404
        
        if (!$article) {
             return response()->json(['message' => 'Artikel tidak ditemukan'], 404);
        }
        
        // If public (no user), check if published
        $user = request()->user('sanctum');
        if (!$user && $article->status !== 'publish') {
             return response()->json(['message' => 'Unauthorized'], 403);
        }
        
        return $article;
    }

    public function update(Request $request, $id)
    {
        $article = Artikel::findOrFail($id);
        $user = $request->user();

        // Permissions
        if ($user->peran === 'author' && $article->id_penulis !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
        
        // Admin can only Unpublish (change status) ? User said "Admin... manage artikel... unpublish"
        // Admin shouldn't edit content? User: "admin tidak bisa menulis... hanya manage (unpublish/delete)"
        if ($user->peran === 'admin') {
            // Admin only touches status (unpublish)
             $validated = $request->validate([
                'status' => 'required|in:draft,review,publish,reject', // 'reject' also possible if admin wants to reject? User only mentioned unpublish. 
                // Let's allow status change only.
            ]);
            $article->status = $validated['status'];
            $article->save();
            return response()->json($article);
        }

        $validated = $request->validate([
            'judul' => 'sometimes|required|string|max:255',
            'isi' => 'sometimes|required|string',
            'status' => 'sometimes|in:draft,review,publish,reject', 
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        
        // Specific Logic
        // Author: Can edit DRAFT or REJECTED. Can submit to REVIEW. Cannot PUBLISH.
        if ($user->peran === 'author') {
             if ($validated['status'] === 'publish') {
                 return response()->json(['message' => 'Author tidak dapat mempublikasikan artikel.'], 403);
             }
             if ($article->status === 'review' && $validated['status'] !== 'review') {
                 // Trying to change from review? Usually locked while in review.
                 // But maybe author wants to pull back to draft? Allow for now.
             }
        }
        
        // Editor: Can PUBLISH or REJECT.
        // User: "editor tidak bisa menghapus... hak admin" -> handled in destroy.
        
        if ($request->hasFile('gambar')) {
             if ($article->gambar) {
                 Storage::disk('public')->delete($article->gambar);
             }
             $article->gambar = $request->file('gambar')->store('artikel_images', 'public');
        }

        if (isset($validated['judul'])) {
            $article->judul = $validated['judul'];
             // Slug update?
            $article->slug = Str::slug($validated['judul']) . '-' . Str::random(5);
        }
        
        if (isset($validated['isi'])) {
            $article->isi = $validated['isi'];
        }
        
        if (isset($validated['status'])) {
            $article->status = $validated['status'];
            if ($validated['status'] === 'publish') {
                $article->tgl_publikasi = now();
            }
        }

        $article->save();

        return response()->json($article);
    }

    public function destroy(Request $request, $id)
    {
        $user = $request->user();
        
        // Strict: ONLY Admin can delete
        if ($user->peran !== 'admin') {
             return response()->json(['message' => 'Hanya Admin yang dapat menghapus artikel.'], 403);
        }

        $article = Artikel::findOrFail($id);
        if ($article->gambar) {
            Storage::disk('public')->delete($article->gambar);
        }
        $article->delete();
        return response()->json(['message' => 'Artikel berhasil dihapus.']);
    }
}
