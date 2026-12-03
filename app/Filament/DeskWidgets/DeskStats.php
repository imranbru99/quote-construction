<?php

namespace App\Filament\DeskWidgets;

use App\Models\QuoteConstructionRecord;
use App\Models\QuoteConstructionParty;
use App\Models\QuoteConstructionCash;
use App\Models\QuoteConstructionCrew;
use App\Models\QuoteConstructionSupply;
use App\Models\QuoteConstructionDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Quote Construction', (string) QuoteConstructionRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Quote Construction', (string) QuoteConstructionParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live party rows')->color('primary'),            Stat::make('Money · Pioneeryard', (string) QuoteConstructionCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Penang', (string) QuoteConstructionCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Quote Construction', (string) QuoteConstructionSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Pioneeryard', (string) QuoteConstructionDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live diary rows')->color('primary'),
        ];
    }
}
