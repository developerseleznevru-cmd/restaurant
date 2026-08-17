<?php

namespace App\Models;

use App\Enums\BookingStatus;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'table_id', 'booking_date', 'start_time', 'end_time', 'guests', 'status', 'comment'])]
class Booking extends Model
{
    use HasFactory;

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function table(): BelongsTo
    {
        return $this->belongsTo(RestaurantTable::class, 'table_id');
    }

    public function scopeForDate(Builder $query, string $date): Builder
    {
        return $query->where('booking_date', $date);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->whereIn('status', BookingStatus::blocking());
    }

    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->where('booking_date', '>=', now()->toDateString())
            ->whereIn('status', BookingStatus::blocking());
    }

    public function startAt(): CarbonInterface
    {
        return Carbon::parse($this->booking_date)->setTimeFromTimeString($this->start_time);
    }

    public function isInPast(): bool
    {
        return $this->startAt()->isPast();
    }

    public function canBeCancelledBy(User $user): bool
    {
        if ($user->is_admin) {
            return ! in_array($this->status, [BookingStatus::Cancelled, BookingStatus::Completed, BookingStatus::NoShow], true);
        }

        return $this->user_id === $user->id
            && in_array($this->status, [BookingStatus::New, BookingStatus::Confirmed], true)
            && ! $this->isInPast();
    }

    protected function casts(): array
    {
        return [
            'guests' => 'integer',
            'status' => BookingStatus::class,
        ];
    }
}
