<?php

namespace App\Http\Controllers;

abstract class Controller
{
    protected function authorizeAction(string $granularPermission, ?string $fallbackPermission = null, ?string $fallbackRole = null): void
    {
        $user = auth()->user();

        abort_unless(
            $user && $user->canPerformAction($granularPermission, $fallbackPermission, $fallbackRole),
            403,
            'You do not have the required privilege (' . $granularPermission . ') to perform this action.'
        );
    }
}
