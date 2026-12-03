<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;
use Illuminate\Contracts\Support\Htmlable;

class Dashboard extends BaseDashboard
{
    protected string $view = 'filament.pages.dashboard';

    public function getTitle(): string | Htmlable
    {
        return 'Dashboard Admin';
    }

    public function getSubheading(): string | Htmlable | null
    {
        return 'Selamat datang di panel admin LPMQ';
    }
}