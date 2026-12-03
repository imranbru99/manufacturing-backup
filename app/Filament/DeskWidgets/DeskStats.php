<?php

namespace App\Filament\DeskWidgets;

use App\Models\ManufacturingBackupRecord;
use App\Models\ManufacturingBackupParty;
use App\Models\ManufacturingBackupCash;
use App\Models\ManufacturingBackupCrew;
use App\Models\ManufacturingBackupSupply;
use App\Models\ManufacturingBackupDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Manufacturing Backup', (string) ManufacturingBackupRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'USD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Manufacturing Backup', (string) ManufacturingBackupParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'USD') . ' · live party rows')->color('primary'),            Stat::make('Money · Nimbushouse', (string) ManufacturingBackupCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'USD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Austin', (string) ManufacturingBackupCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'USD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Manufacturing Backup', (string) ManufacturingBackupSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'USD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Nimbushouse', (string) ManufacturingBackupDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'USD') . ' · live diary rows')->color('primary'),
        ];
    }
}
