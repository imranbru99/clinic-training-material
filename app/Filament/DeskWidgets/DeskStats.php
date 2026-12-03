<?php

namespace App\Filament\DeskWidgets;

use App\Models\ClinicTrainingMaterialRecord;
use App\Models\ClinicTrainingMaterialParty;
use App\Models\ClinicTrainingMaterialCash;
use App\Models\ClinicTrainingMaterialCrew;
use App\Models\ClinicTrainingMaterialSupply;
use App\Models\ClinicTrainingMaterialDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Clinic Training Material', (string) ClinicTrainingMaterialRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Clinic Training Material', (string) ClinicTrainingMaterialParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Marrowandco', (string) ClinicTrainingMaterialCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Madrid', (string) ClinicTrainingMaterialCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Clinic Training Material', (string) ClinicTrainingMaterialSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Marrowandco', (string) ClinicTrainingMaterialDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
