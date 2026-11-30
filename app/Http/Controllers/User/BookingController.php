<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Service;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $bookings = Booking::with('service')
            ->where('user_id', $request->user()->id)
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('pet_name', 'like', "%{$search}%")
                        ->orWhereHas('service', fn ($s) => $s->where('name', 'like', "%{$search}%"));
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('user.bookings.index', compact('bookings'));
    }

    public function create()
    {
        $services = Service::active()
            ->with('category')
            ->orderBy('name')
            ->get();

        return view('user.bookings.form', compact('services'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_id' => ['required', 'exists:services,id'],
            'pet_name' => ['required', 'string', 'max:100'],
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'vaccine_card' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'condition_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $startDate = Carbon::parse($validated['start_date'])->startOfDay();
        $endDate = Carbon::parse($validated['end_date'])->startOfDay();

        $vaccinePath = null;
        if ($request->hasFile('vaccine_card')) {
            $vaccinePath = $request->file('vaccine_card')->store('vaccine-cards', 'public');
        }

        try {
            DB::transaction(function () use ($request, $validated, $startDate, $endDate, $vaccinePath) {
                $service = Service::lockForUpdate()->findOrFail($validated['service_id']);

                if ($service->daily_capacity <= 0) {
                    throw new \RuntimeException('Kapasitas layanan/kamar pet hotel sedang tidak tersedia.');
                }

                // Cek jumlah booking aktif pada rentang tanggal yang beririsan
                $overlappingCount = Booking::where('service_id', $service->id)
                    ->whereIn('status', ['pending', 'approved'])
                    ->where('start_date', '<=', $endDate->toDateString())
                    ->where('end_date', '>=', $startDate->toDateString())
                    ->count();

                if ($overlappingCount >= $service->daily_capacity) {
                    throw new \RuntimeException('Kapasitas kandang/layanan harian sudah penuh pada tanggal tersebut.');
                }

                $days = $service->type === 'grooming' ? 1 : max(1, $startDate->diffInDays($endDate));
                $totalPrice = $days * (float) $service->price;

                $booking = Booking::create([
                    'user_id' => $request->user()->id,
                    'service_id' => $service->id,
                    'pet_name' => $validated['pet_name'],
                    'start_date' => $startDate->toDateString(),
                    'end_date' => $endDate->toDateString(),
                    'days' => $days,
                    'total_price' => $totalPrice,
                    'status' => 'pending',
                    'vaccine_card' => $vaccinePath,
                    'condition_notes' => $validated['condition_notes'] ?? null,
                ]);

                if (method_exists($booking, 'logs')) {
                    $booking->logs()->create([
    'changed_by' => $request->user()->id,
    'status' => 'pending',
    'note' => 'Booking dibuat oleh user.',
]);
                }
            });
        } catch (\RuntimeException $e) {
            if ($vaccinePath) {
                Storage::disk('public')->delete($vaccinePath);
            }

            return back()->withInput()->withErrors(['start_date' => $e->getMessage()]);
        }

        return redirect()->route('user.bookings.index')->with('success', 'Pengajuan reservasi berhasil dikirim.');
    }

    public function show(Booking $booking)
    {
        abort_if($booking->user_id !== auth()->id(), 403);

        $booking->load('service.category');

        return view('user.bookings.show', compact('booking'));
    }

    public function edit(Booking $booking)
    {
        abort_if($booking->user_id !== auth()->id(), 403);
        abort_if($booking->status !== 'pending', 403, 'Booking hanya bisa diubah saat status pending.');

        $services = Service::with('category')->orderBy('name')->get();

        return view('user.bookings.form', compact('booking', 'services'));
    }

    public function update(Request $request, Booking $booking)
    {
        abort_if($booking->user_id !== auth()->id(), 403);
        abort_if($booking->status !== 'pending', 403, 'Booking hanya bisa diubah saat status pending.');

        $validated = $request->validate([
            'service_id' => ['required', 'exists:services,id'],
            'pet_name' => ['required', 'string', 'max:100'],
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'vaccine_card' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'condition_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $startDate = Carbon::parse($validated['start_date'])->startOfDay();
        $endDate = Carbon::parse($validated['end_date'])->startOfDay();

        $newVaccinePath = null;
        if ($request->hasFile('vaccine_card')) {
            $newVaccinePath = $request->file('vaccine_card')->store('vaccine-cards', 'public');
        }

        try {
            DB::transaction(function () use ($request, $booking, $validated, $startDate, $endDate, $newVaccinePath) {
                $service = Service::lockForUpdate()->findOrFail($validated['service_id']);

                if ($service->daily_capacity <= 0) {
                    throw new \RuntimeException('Kapasitas layanan/kamar pet hotel sedang tidak tersedia.');
                }

                $overlappingCount = Booking::where('service_id', $service->id)
                    ->where('id', '!=', $booking->id)
                    ->whereIn('status', ['pending', 'approved'])
                    ->where('start_date', '<=', $endDate->toDateString())
                    ->where('end_date', '>=', $startDate->toDateString())
                    ->count();

                if ($overlappingCount >= $service->daily_capacity) {
                    throw new \RuntimeException('Kapasitas kandang/layanan harian sudah penuh pada tanggal tersebut.');
                }

                $oldVaccinePath = $booking->vaccine_card;
                $days = $service->type === 'grooming' ? 1 : max(1, $startDate->diffInDays($endDate));
                $totalPrice = $days * (float) $service->price;

                $booking->update([
                    'service_id' => $service->id,
                    'pet_name' => $validated['pet_name'],
                    'start_date' => $startDate->toDateString(),
                    'end_date' => $endDate->toDateString(),
                    'days' => $days,
                    'total_price' => $totalPrice,
                    'vaccine_card' => $newVaccinePath ?? $oldVaccinePath,
                    'condition_notes' => $validated['condition_notes'] ?? null,
                ]);

                if ($newVaccinePath && $oldVaccinePath) {
                    Storage::disk('public')->delete($oldVaccinePath);
                }

                if (method_exists($booking, 'logs')) {
                    $booking->logs()->create([
    'changed_by' => $request->user()->id,
    'status' => $booking->status,
    'note' => 'Booking diperbarui oleh user.',
]);
                }
            });
        } catch (\RuntimeException $e) {
            if ($newVaccinePath) {
                Storage::disk('public')->delete($newVaccinePath);
            }

            return back()->withInput()->withErrors(['start_date' => $e->getMessage()]);
        }

        return redirect()->route('user.bookings.index')->with('success', 'Reservasi berhasil diperbarui.');
    }
}
