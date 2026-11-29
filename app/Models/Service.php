<?php

namespace App\Models;

use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    public const TYPES = ['hotel' => 'Pet Hotel (penitipan)', 'grooming' => 'Grooming'];

    protected $fillable = [
        'pet_category_id', 'name', 'type', 'price', 'daily_capacity',
        'description', 'image', 'is_active',
    ];

    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(PetCategory::class, 'pet_category_id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function isHotel(): bool
    {
        return $this->type === 'hotel';
    }


    public function quote(string $startDate, ?string $endDate): array
    {
        $start = Carbon::parse($startDate)->startOfDay();
        $end = $this->isHotel()
            ? Carbon::parse($endDate)->startOfDay()
            : $start->copy()->addDay();

        $days = (int) $start->diffInDays($end);
        $total = $this->isHotel() ? $days * $this->price : $this->price;

        return ['start' => $start, 'end' => $end, 'days' => $days, 'total' => (int) $total];
    }

    // Jumlah booking aktif
    public function usedOn(Carbon $day, ?int $ignoreBookingId = null): int
    {
        return $this->bookings()
            ->whereIn('status', Booking::ACTIVE)
            ->when($ignoreBookingId, fn ($q) => $q->where('id', '!=', $ignoreBookingId))
            ->whereDate('start_date', '<=', $day->toDateString())
            ->whereDate('end_date', '>', $day->toDateString())
            ->count();
    }


    public function firstFullDate(Carbon $start, Carbon $end, ?int $ignoreBookingId = null): ?Carbon
    {
        foreach (CarbonPeriod::create($start, $end->copy()->subDay()) as $day) {
            if ($this->usedOn(Carbon::instance($day), $ignoreBookingId) >= $this->daily_capacity) {
                return Carbon::instance($day);
            }
        }

        return null;
    }
}
