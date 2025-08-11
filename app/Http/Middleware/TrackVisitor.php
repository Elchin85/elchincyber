<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\ActiveSession;
use App\Models\Visitor;

class TrackVisitor
{
    public function handle(Request $request, Closure $next)
    {
        $sessionId = session()->getId();
        $ip = $request->ip();
        $userAgent = $request->userAgent();
        $currentPage = $request->path();

        // Log məlumatı buraya əlavə et
        \Log::channel('visitor')->info('Tracking visitor:', [
            'session_id' => $sessionId,
            'ip' => $ip,
            'user_agent' => $userAgent,
            'current_page' => $currentPage,
        ]);


        // ActiveSession-u yenilə və ya yarat
        ActiveSession::updateOrCreateSession($sessionId, $ip, $userAgent, $currentPage);

        return $next($request);
    }
}
