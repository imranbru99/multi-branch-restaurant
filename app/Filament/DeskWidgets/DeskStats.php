<?php

namespace App\Filament\DeskWidgets;

use App\Models\MultiBranchRestaurantRecord;
use App\Models\MultiBranchRestaurantParty;
use App\Models\MultiBranchRestaurantCash;
use App\Models\MultiBranchRestaurantCrew;
use App\Models\MultiBranchRestaurantSupply;
use App\Models\MultiBranchRestaurantDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Multi Branch Restaurant', (string) MultiBranchRestaurantRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'ZAR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Multi Branch Restaurant', (string) MultiBranchRestaurantParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'ZAR') . ' · live party rows')->color('primary'),            Stat::make('Money · Swiftdesk', (string) MultiBranchRestaurantCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'ZAR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Johannesburg', (string) MultiBranchRestaurantCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'ZAR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Multi Branch Restaurant', (string) MultiBranchRestaurantSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'ZAR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Swiftdesk', (string) MultiBranchRestaurantDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'ZAR') . ' · live diary rows')->color('primary'),
        ];
    }
}
