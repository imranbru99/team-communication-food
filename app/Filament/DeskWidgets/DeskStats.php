<?php

namespace App\Filament\DeskWidgets;

use App\Models\TeamCommunicationFoodRecord;
use App\Models\TeamCommunicationFoodParty;
use App\Models\TeamCommunicationFoodCash;
use App\Models\TeamCommunicationFoodCrew;
use App\Models\TeamCommunicationFoodSupply;
use App\Models\TeamCommunicationFoodDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Team Communication Food', (string) TeamCommunicationFoodRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Team Communication Food', (string) TeamCommunicationFoodParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live party rows')->color('primary'),            Stat::make('Money · Umberdesk', (string) TeamCommunicationFoodCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Sao Paulo', (string) TeamCommunicationFoodCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Team Communication Food', (string) TeamCommunicationFoodSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Umberdesk', (string) TeamCommunicationFoodDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live diary rows')->color('primary'),
        ];
    }
}
