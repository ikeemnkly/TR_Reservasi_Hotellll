<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with(['user', 'service.category'])
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('pet_name', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($u) use ($search) {
                        $u->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        $bookings = $query->paginate(10)->withQueryString();

        return view('admin.bookings.index', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        $booking->load(['user', 'service.category', 'logs']);

        return view('admin.bookings.show', compact('booking'));
    }

    public function update(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,approved,rejected,completed,cancelled'],
            'condition_notes' => ['nullable', 'string', 'max:1000'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $oldStatus = $booking->status;
        $newStatus = $validated['status'];
        $catatan = $validated['condition_notes'] ?? $validated['note'] ?? null;

        DB::transaction(function () use ($booking, $oldStatus, $newStatus, $catatan) {
            $booking->update([
                'status' => $newStatus,
                'condition_notes' => $catatan !== null ? $catatan : $booking->condition_notes,
            ]);

            if (method_exists($booking, 'logs')) {
                $booking->logs()->create([
                    'changed_by' => Auth::id(),
                    'status' => $newStatus,
                    'note' => $catatan ?: "Status diubah dari {$oldStatus} menjadi {$newStatus} oleh Admin.",
                ]);
            }
        });

        return back()->with('success', 'Status reservasi dan catatan kondisi hewan berhasil diperbarui.');
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();

        return redirect()->route('admin.bookings.index')
            ->with('success', 'Data reservasi berhasil dihapus.');
    }
}
