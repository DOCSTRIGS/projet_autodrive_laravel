<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'vehicle_id',
        'full_name',
        'email',
        'start_date',
        'end_date',
        'status',
    ];

    protected $appends = ['days', 'total_price'];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getDaysAttribute()
    {
        if (! $this->start_date || ! $this->end_date) {
            return 0;
        }

        $start = Carbon::parse($this->start_date);
        $end = Carbon::parse($this->end_date);

        return $start->diffInDays($end) ?: 0;
    }

    public function getTotalPriceAttribute()
    {
        if (! $this->vehicle) {
            return null;
        }

        return $this->vehicle->price_per_day * $this->days;
    }
}
