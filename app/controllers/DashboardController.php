<?php

declare(strict_types=1);

final class DashboardController
{
    public function indexAction(): void
    {
        Auth::requireLogin();

        $user = Auth::user();
        View::render('dashboard/index', [
            'title' => 'Dashboard',
            'user' => $user,
        ]);
    }
}

