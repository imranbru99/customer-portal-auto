<?php

namespace App\Filament\DeskWidgets;

use App\Models\CustomerPortalAutoRecord;
use App\Models\CustomerPortalAutoParty;
use App\Models\CustomerPortalAutoCash;
use App\Models\CustomerPortalAutoCrew;
use App\Models\CustomerPortalAutoSupply;
use App\Models\CustomerPortalAutoDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Customer Portal Auto', (string) CustomerPortalAutoRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'GBP') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Customer Portal Auto', (string) CustomerPortalAutoParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'GBP') . ' · live party rows')->color('primary'),            Stat::make('Money · Willowloft', (string) CustomerPortalAutoCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'GBP') . ' · live cash rows')->color('primary'),            Stat::make('Crew · London', (string) CustomerPortalAutoCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'GBP') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Customer Portal Auto', (string) CustomerPortalAutoSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'GBP') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Willowloft', (string) CustomerPortalAutoDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'GBP') . ' · live diary rows')->color('primary'),
        ];
    }
}
