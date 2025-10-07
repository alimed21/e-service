<?php

namespace App\Filament\Widgets;

use App\Models\Institution;
use App\Models\Service;
use App\Models\Actualite;
use App\Models\Alerte;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Institutions', Institution::count())
                ->description('Total des institutions')
                ->descriptionIcon('heroicon-o-building-office-2')
                ->color('success'),
            
            Stat::make('Services', Service::count())
                ->description('Total des services')
                ->descriptionIcon('heroicon-o-clipboard-document-list')
                ->color('primary'),
            
            Stat::make('Actualités', Actualite::count())
                ->description('Total des actualités')
                ->descriptionIcon('heroicon-o-newspaper')
                ->color('info'),
            
            Stat::make('Alertes actives', Alerte::where('date', '>=', now())->count())
                ->description('Alertes en cours')
                ->descriptionIcon('heroicon-o-bell-alert')
                ->color('warning'),
            
            Stat::make('Utilisateurs citoyens', User::where('role', 'citoyen')->count())
                ->description('Citoyens inscrits')
                ->descriptionIcon('heroicon-o-users')
                ->color('success'),
        ];
    }
}
