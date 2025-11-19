<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Holiday extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'date',
        'description',
        'year',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }

    /**
     * Get the user who created the holiday.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Scope to get holidays for a specific month/year
     */
    public function scopeForMonth($query, $year, $month)
    {
        return $query->whereYear('date', $year)
                    ->whereMonth('date', $month);
    }

    /**
     * Scope to get holidays in a date range
     */
    public function scopeBetweenDates($query, $startDate, $endDate)
    {
        return $query->whereBetween('date', [$startDate, $endDate]);
    }

    /**
     * Get holidays for current year
     */
    public function scopeCurrentYear($query)
    {
        return $query->whereYear('date', now()->year);
    }

    /**
     * Check if a date is a holiday
     */
    public static function isHoliday($date)
    {
        return self::whereDate('date', $date)->exists();
    }

    /**
     * Get working days count between two dates (excluding weekends and holidays)
     */
    public static function getWorkingDays($startDate, $endDate)
    {
        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);
        $workingDays = 0;

        $holidays = self::whereBetween('date', [$start, $end])
                       ->pluck('date')
                       ->map(fn($date) => $date->format('Y-m-d'))
                       ->toArray();

        while ($start->lte($end)) {
            // Check if it's a weekday (Monday-Friday) and not a holiday
            if ($start->isWeekday() && !in_array($start->format('Y-m-d'), $holidays)) {
                $workingDays++;
            }
            $start->addDay();
        }

        return $workingDays;
    }
}
