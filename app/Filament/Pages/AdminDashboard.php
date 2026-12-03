<?php

namespace App\Filament\Pages;

use BackedEnum;
use Filament\Pages\Page;
use Illuminate\Contracts\Support\Htmlable;
use Override;

class AdminDashboard extends Page
{

    protected string $view = 'filament.pages.admin-dashboard';
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-home';

    protected static ?string $navigationLabel = 'Dashboard';

    protected static ?string $title = 'Dashboard Admin';

    public function getHeading(): ?string{
        return 'Dashboard Admin';
    }

    #[Override]
    public function getSubheading(): ?string
    {
        return 'selamat datang di Panel Admin LPMQ CBT';
    }

}
