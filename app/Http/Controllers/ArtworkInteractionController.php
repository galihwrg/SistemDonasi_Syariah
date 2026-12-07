<?php

namespace App\Http\Controllers;

use App\Models\Artwork;
use App\Models\ArtworkComment;
use App\Models\ArtworkLike;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ArtworkInteractionController extends Controller
{
    /**
     * Toggle Like pada karya dakwah (bisa tanpa login menggunakan session_id, atau user_id jika login).
     */
    public function toggleLike(Request $request, Artwork $artwork): JsonResponse|RedirectResponse
    {
        $userId = auth()->id();
        $sessionId = $request->session()->getId();

        $query = ArtworkLike::where('artwork_id', $artwork->id);
        if ($userId) {
            $query->where('user_id', $userId);
        } else {
            $query->whereNull('user_id')->where('session_id', $sessionId);
        }

        $existing = $query->first();

        if ($existing) {
            $existing->delete();
            $liked = false;
        } else {
            ArtworkLike::create([
                'artwork_id' => $artwork->id,
                'user_id' => $userId,
                'session_id' => $userId ? null : $sessionId,
            ]);
            $liked = true;
        }

        $likesCount = $artwork->likes()->count();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'liked' => $liked,
                'likes_count' => $likesCount,
            ]);
        }

        return redirect()->back();
    }

    /**
     * Simpan komentar baru pada karya dakwah (wajib login).
     */
    public function storeComment(Request $request, Artwork $artwork): RedirectResponse
    {
        $validated = $request->validate([
            'body' => ['required', 'string', 'max:1000'],
        ], [
            'body.required' => 'Komentar tidak boleh kosong.',
            'body.max' => 'Komentar maksimal 1.000 karakter.',
        ]);

        ArtworkComment::create([
            'artwork_id' => $artwork->id,
            'user_id' => auth()->id(),
            'body' => $validated['body'],
        ]);

        return redirect()->back()->with('success', 'Komentar Anda berhasil ditambahkan.');
    }

    /**
     * Hapus komentar (khusus pemilik komentar atau admin).
     */
    public function destroyComment(ArtworkComment $comment): RedirectResponse
    {
        abort_unless(
            $comment->user_id === auth()->id() || (auth()->user() && auth()->user()->isAdmin()),
            403
        );

        $comment->delete();

        return redirect()->back()->with('success', 'Komentar berhasil dihapus.');
    }
}
