<?php

namespace App\Filament\DeskWidgets;

use App\Models\WholesaleMarketingRecord;
use App\Models\WholesaleMarketingParty;
use App\Models\WholesaleMarketingCash;
use App\Models\WholesaleMarketingCrew;
use App\Models\WholesaleMarketingSupply;
use App\Models\WholesaleMarketingDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Wholesale Marketing', (string) WholesaleMarketingRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Wholesale Marketing', (string) WholesaleMarketingParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live party rows')->color('primary'),            Stat::make('Money · Velvetdock', (string) WholesaleMarketingCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Accra', (string) WholesaleMarketingCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Wholesale Marketing', (string) WholesaleMarketingSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Velvetdock', (string) WholesaleMarketingDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live diary rows')->color('primary'),
        ];
    }
}
