<?php

namespace App\Helpers;

class TimeHelper
{
    /**
     * Convert minutes to hours and minutes format.
     */
    public static function formatMinutes(int $minutes): string
    {
        if ($minutes === 0) {
            return '0m';
        }

        $hours = floor($minutes / 60);
        $mins = $minutes % 60;

        if ($hours > 0) {
            return $hours . 'h' . ($mins > 0 ? ' ' . $mins . 'm' : '');
        }

        return $mins . 'm';
    }

    /**
     * Convert hours (decimal) to minutes.
     */
    public static function hoursToMinutes(float $hours): int
    {
        return round($hours * 60);
    }

    /**
     * Convert minutes to hours (decimal).
     */
    public static function minutesToHours(int $minutes): float
    {
        return round($minutes / 60, 2);
    }

    /**
     * Format duration in human-readable format.
     */
    public static function formatDuration(int $minutes): string
    {
        if ($minutes < 60) {
            return $minutes . ' minute' . ($minutes !== 1 ? 's' : '');
        }

        $hours = floor($minutes / 60);
        $mins = $minutes % 60;

        $result = $hours . ' hour' . ($hours !== 1 ? 's' : '');
        
        if ($mins > 0) {
            $result .= ' ' . $mins . ' minute' . ($mins !== 1 ? 's' : '');
        }

        return $result;
    }
}
