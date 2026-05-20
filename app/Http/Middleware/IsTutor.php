<?php

namespace App\Http\Middleware;

use App\Models\TutorProfile;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsTutor
{
    public function handle(Request $request, Closure $next): Response
    {
        $profile = TutorProfile::where('user_id', $request->user()->id)
            ->where('status', 'approved')
            ->exists();

        if (! $profile) {
            return redirect()->route('tutor.onboarding.start');
        }

        return $next($request);
    }
}
