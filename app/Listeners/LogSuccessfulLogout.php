<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Logout;
use Spatie\Activitylog\Models\Activity;

class LogSuccessfulLogout
{
    /**
     * Handle the logout event.
     */
    public function handle(Logout $event): void
    {
        $user = $event->user;

        if ($user) {
            activity()
                ->useLog('auth')
                ->causedBy($user)
                ->performedOn($user)
                ->withProperties([
                    'ip' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                ])
                ->log('User logged out');
        }
    }
}
