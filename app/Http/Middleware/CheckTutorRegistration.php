<?php

namespace App\Http\Middleware;

use App\Models\TutorProfile;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckTutorRegistration
{
    public function handle(Request $request, Closure $next): Response
    {
        $profile = TutorProfile::where('user_id', Auth::id())->first();

        if (! $profile) {
            if (! $request->routeIs('tutor.onboarding.*')) {
                return redirect()->route('tutor.onboarding.start');
            }

            return $next($request);
        }

        if ($profile->status === 'pending') {
            if (! $request->routeIs('tutor.waiting')) {
                return redirect()->route('tutor.waiting');
            }

            return $next($request);
        }

        if ($profile->status === 'rejected') {
            if (! $request->routeIs('tutor.rejected') && ! $request->routeIs('tutor.onboarding.*')) {
                return redirect()->route('tutor.rejected');
            }

            return $next($request);
        }

        // status === 'approved'
        return $next($request);
    }
}
