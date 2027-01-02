<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    // GET /reviews - Riwayat booking + tombol beri ulasan + ulasan yang sudah dikirim
    public function index()
    {
        $bookings = Booking::with('review')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        $reviews = Review::with('booking')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('reviews.index', compact('bookings', 'reviews'));
    }

    // POST /reviews - Kirim ulasan (hanya untuk booking milik user & status selesai)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:1000',
        ]);

        $booking = Booking::where('id', $validated['booking_id'])
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $status = strtolower((string) $booking->status);
        if (!in_array($status, ['completed', 'selesai', 'done'], true)) {
            return back()->withErrors([
                'booking_id' => 'Ulasan hanya bisa diberikan setelah reservasi selesai.',
            ]);
        }

        $restaurantName = 'Cafe Foodvation';
        if (preg_match('/\[(Meja|Pilihan):\s*([^\]]+)\]/', (string) $booking->catatan, $m)) {
            $restaurantName = 'Cafe Foodvation (' . $m[2] . ')';
        }

        Review::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'booking_id' => $booking->id,
            ],
            [
                'restaurant_name' => $restaurantName,
                'rating' => $validated['rating'],
                'comment' => $validated['comment'],
            ]
        );

        return redirect()->route('reviews.index')
            ->with('success', 'Ulasan berhasil dikirim.');
    }

    // DELETE /reviews/{review} - Hapus ulasan milik sendiri
    public function destroy(Review $review)
    {
        if ($review->user_id !== Auth::id()) {
            abort(403, 'Anda tidak berhak menghapus ulasan ini.');
        }

        $review->delete();

        return redirect()->route('reviews.index')
            ->with('success', 'Ulasan berhasil dihapus.');
    }
}