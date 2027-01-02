<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    private function wantsJson(Request $request): bool
    {
        return $request->expectsJson() || $request->is('api/*');
    }

    // GET /reviews atau GET /api/reviews
    public function index(Request $request)
    {
        $bookings = Booking::with('review')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        $reviews = Review::with('booking')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        if ($this->wantsJson($request)) {
            return response()->json([
                'message' => 'Daftar ulasan berhasil diambil.',
                'data' => $reviews,
                'bookings' => $bookings,
            ]);
        }

        return view('reviews.index', compact('bookings', 'reviews'));
    }

    // POST /reviews atau POST /api/reviews
    public function store(Request $request)
    {
        $validated = $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
            'komentar' => 'nullable|string|max:1000',
        ]);

        $comment = $validated['comment'] ?? $validated['komentar'] ?? null;
        if ($comment === null || trim($comment) === '') {
            if ($this->wantsJson($request)) {
                return response()->json([
                    'message' => 'Komentar/ulasan wajib diisi.',
                ], 422);
            }
            return back()->withErrors(['comment' => 'Komentar/ulasan wajib diisi.']);
        }

        $booking = Booking::where('id', $validated['booking_id'])
            ->where('user_id', Auth::id())
            ->first();

        if (!$booking) {
            if ($this->wantsJson($request)) {
                return response()->json([
                    'message' => 'Booking tidak ditemukan atau bukan milik Anda.',
                ], 404);
            }
            abort(404);
        }

        $status = strtolower((string) $booking->status);
        if (!in_array($status, ['completed', 'selesai', 'done'], true)) {
            $msg = 'Ulasan hanya bisa diberikan setelah reservasi selesai.';
            if ($this->wantsJson($request)) {
                return response()->json(['message' => $msg], 422);
            }
            return back()->withErrors(['booking_id' => $msg]);
        }

        $restaurantName = 'Cafe Foodvation';
        if (preg_match('/\[(Meja|Pilihan):\s*([^\]]+)\]/', (string) $booking->catatan, $m)) {
            $restaurantName = 'Cafe Foodvation (' . $m[2] . ')';
        }

        $review = Review::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'booking_id' => $booking->id,
            ],
            [
                'restaurant_name' => $restaurantName,
                'rating' => $validated['rating'],
                'comment' => $comment,
            ]
        );

        if ($this->wantsJson($request)) {
            return response()->json([
                'message' => 'Ulasan berhasil dikirim.',
                'data' => $review,
            ], 201);
        }

        return redirect()->route('reviews.index')
            ->with('success', 'Ulasan berhasil dikirim.');
    }

    // PUT/PATCH /api/reviews/{review}
    public function update(Request $request, Review $review)
    {
        if ((int) $review->user_id !== (int) Auth::id()) {
            if ($this->wantsJson($request)) {
                return response()->json([
                    'message' => 'Anda tidak berhak mengubah ulasan ini.',
                ], 403);
            }
            abort(403, 'Anda tidak berhak mengubah ulasan ini.');
        }

        $validated = $request->validate([
            'rating' => 'nullable|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
            'komentar' => 'nullable|string|max:1000',
        ]);

        if (isset($validated['rating'])) {
            $review->rating = $validated['rating'];
        }
        $comment = $validated['comment'] ?? $validated['komentar'] ?? null;
        if ($comment !== null) {
            $review->comment = $comment;
        }
        $review->save();

        if ($this->wantsJson($request)) {
            return response()->json([
                'message' => 'Ulasan berhasil diperbarui.',
                'data' => $review,
            ]);
        }

        return redirect()->route('reviews.index')
            ->with('success', 'Ulasan berhasil diperbarui.');
    }

    // DELETE /reviews/{review} atau DELETE /api/reviews/{review}
    public function destroy(Request $request, Review $review)
    {
        if ((int) $review->user_id !== (int) Auth::id()) {
            if ($this->wantsJson($request)) {
                return response()->json([
                    'message' => 'Anda tidak berhak menghapus ulasan ini.',
                ], 403);
            }

            abort(403, 'Anda tidak berhak menghapus ulasan ini.');
        }

        $review->delete();

        if ($this->wantsJson($request)) {
            return response()->json([
                'message' => 'Ulasan berhasil dihapus.',
            ]);
        }

        return redirect()->route('reviews.index')
            ->with('success', 'Ulasan berhasil dihapus.');
    }
}