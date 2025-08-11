<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SystemLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'level', 
        'message',
        'data',
        'ip_address',
        'user_agent',
        'admin_user'
    ];

    protected $casts = [
        'data' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Log növləri
    const TYPE_LOGIN = 'login';
    const TYPE_SYSTEM = 'system';
    const TYPE_ERROR = 'error';

    // Log səviyyələri
    const LEVEL_INFO = 'info';
    const LEVEL_WARNING = 'warning';
    const LEVEL_ERROR = 'error';
    const LEVEL_CRITICAL = 'critical';

    // Static metodlar log yazmaq üçün
    public static function logLogin($message, $adminUser = null, $level = self::LEVEL_INFO, $data = [])
    {
        return self::createLog(self::TYPE_LOGIN, $message, $level, $data, $adminUser);
    }

    public static function logSystem($message, $level = self::LEVEL_INFO, $data = [], $adminUser = null)
    {
        return self::createLog(self::TYPE_SYSTEM, $message, $level, $data, $adminUser);
    }

    public static function logError($message, $level = self::LEVEL_ERROR, $data = [], $adminUser = null)
    {
        return self::createLog(self::TYPE_ERROR, $message, $level, $data, $adminUser);
    }

    private static function createLog($type, $message, $level, $data, $adminUser)
    {
        return self::create([
            'type' => $type,
            'level' => $level,
            'message' => $message,
            'data' => $data,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'admin_user' => $adminUser
        ]);
    }

    // Scope metodları
    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeByLevel($query, $level)
    {
        return $query->where('level', $level);
    }

    public function scopeRecent($query, $days = 7)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    // Accessor
    public function getLevelBadgeAttribute()
    {
        $badges = [
            'info' => 'bg-primary',
            'warning' => 'bg-warning',
            'error' => 'bg-danger',
            'critical' => 'bg-dark'
        ];

        return $badges[$this->level] ?? 'bg-secondary';
    }

    public function getTypeBadgeAttribute()
    {
        $badges = [
            'login' => 'bg-success',
            'system' => 'bg-info', 
            'error' => 'bg-danger'
        ];

        return $badges[$this->type] ?? 'bg-secondary';
    }
}