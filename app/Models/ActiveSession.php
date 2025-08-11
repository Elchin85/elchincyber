<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class ActiveSession extends Model
{
    protected $fillable = [
        'session_id',
        'ip_address',
        'user_agent',
        'current_page',
        'last_activity',
    ];

    protected $casts = [
        'last_activity' => 'datetime',
    ];

    /**
     * Son 5 dəqiqədə aktiv olan ziyarətçilərin sayı
     */
    public static function getActiveVisitors()
    {
        return self::where('last_activity', '>=', now()->subMinutes(5))->count();
    }

    /**
     * Bu gün yaradılmış sessiyaların sayı (bugünkü ziyarətçi sayı)
     */
    public static function getTodayVisitors()
    {
        return self::whereDate('created_at', Carbon::today())->count();
    }

    /**
     * Sessiyanı yenilə və ya yarat
     */
    public static function updateOrCreateSession($sessionId, $ipAddress, $userAgent, $currentPage)
    {
        return self::updateOrCreate(
            ['session_id' => $sessionId],
            [
                'ip_address' => $ipAddress,
                'user_agent' => $userAgent,
                'current_page' => $currentPage,
                'last_activity' => now()
            ]
        );
    }


    /**
     * 10 dəqiqədən köhnə sessiyaları təmizlə
     */
    public static function cleanOldSessions()
    {
        return self::where('last_activity', '<', now()->subMinutes(10))->delete();
    }
}
