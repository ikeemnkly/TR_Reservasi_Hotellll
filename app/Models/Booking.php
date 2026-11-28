<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Booking extends Model
{
    public const STATUSES = ['pending', 'approved', 'rejected', 'completed', 'cancelled'];

    
    public const ACTIVE = ['pending', 'approved'];

    protected $fillable = [
        'user_id', 'service_id', 'pet_name', 'start_date', 'end_date', 'days',
        'total_price', 'status', 'vaccine_card', 'condition_notes', 'admin_notes',
    ];

    protected function casts(): array
    {
        return ['start_date' => 'date', 'end_date' => 'date'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function logs(): HasMany
    {
        return $this->hasMany(BookingLog::class)->latest();
    }

    public function getStatusClassAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'warning text-dark',
            'approved' => 'primary',
            'completed' => 'success',
            'rejected' => 'danger',
            default => 'secondary',
        };
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }
}
