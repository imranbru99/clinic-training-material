<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ClinicTrainingMaterialRecord;
use App\Models\ClinicTrainingMaterialParty;
use App\Models\ClinicTrainingMaterialCash;
use App\Models\ClinicTrainingMaterialCrew;
use App\Models\ClinicTrainingMaterialSupply;
use App\Models\ClinicTrainingMaterialDiary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Marrowandco Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+3400000339',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@clinic-training-material.test'],
            [
                'name' => 'Elena Costa Marrowandco',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+34000003391',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@clinic-training-material.test'],
            [
                'name' => 'Jonas Moreau Marrowandco',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+34000003392',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Marrowandco',
            'legal_name' => 'Marrowandco Clinic Training Material',
            'tagline' => 'Clinic Training Material in Madrid',
            'brand_color' => '#9a3412',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Spain',
            'city' => 'Madrid',
            'currency' => 'EUR',
            'address' => '439 Calle Alcala, Madrid, Spain',
            'timezone' => 'Europe/Madrid',
            'locale' => 'es_ES',
            'company_phone' => '+3400000339',
            'company_email' => 'hello@clinic-training-material.test',
            'whatsapp' => '3400000339',
            'service_area' => 'Madrid, Spain',
            'tax_name' => 'IVA',
            'tax_rate' => '21',
            'invoice_prefix' => 'MARR-0339',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ClinicTrainingMaterialRecord::query()->updateOrCreate(
            ['chart_no' => 'Clinic Training Material record 1 · Elena Costa Marrowandco · Marrowandco'],
            [
                'chart_no' => 'Clinic Training Material record 1 · Elena Costa Marrowandco · Marrowandco',
                'clinician_name' => 'Elena Costa Marrowandco',
                'fee_amount' => 1681.00,
                'location_name' => 'Elena Costa Marrowandco',
                'money_amount' => 1681.00,
                'tax_amount' => 1681.00
            ]
        );
        ClinicTrainingMaterialRecord::query()->updateOrCreate(
            ['chart_no' => 'Clinic Training Material record 2 · Jonas Moreau Marrowandco · Marrowandco'],
            [
                'chart_no' => 'Clinic Training Material record 2 · Jonas Moreau Marrowandco · Marrowandco',
                'clinician_name' => 'Jonas Moreau Marrowandco',
                'fee_amount' => 1705.00,
                'location_name' => 'Jonas Moreau Marrowandco',
                'money_amount' => 1705.00,
                'tax_amount' => 1705.00
            ]
        );
        ClinicTrainingMaterialRecord::query()->updateOrCreate(
            ['chart_no' => 'Clinic Training Material record 3 · Ines Costa Marrowandco · Marrowandco'],
            [
                'chart_no' => 'Clinic Training Material record 3 · Ines Costa Marrowandco · Marrowandco',
                'clinician_name' => 'Ines Costa Marrowandco',
                'fee_amount' => 1729.00,
                'location_name' => 'Ines Costa Marrowandco',
                'money_amount' => 1729.00,
                'tax_amount' => 1729.00
            ]
        );
        ClinicTrainingMaterialRecord::query()->updateOrCreate(
            ['chart_no' => 'Clinic Training Material record 4 · Hugo Moreau Marrowandco · Marrowandco'],
            [
                'chart_no' => 'Clinic Training Material record 4 · Hugo Moreau Marrowandco · Marrowandco',
                'clinician_name' => 'Hugo Moreau Marrowandco',
                'fee_amount' => 1753.00,
                'location_name' => 'Hugo Moreau Marrowandco',
                'money_amount' => 1753.00,
                'tax_amount' => 1753.00
            ]
        );
        ClinicTrainingMaterialParty::query()->updateOrCreate(
            ['patient_name' => 'Clinic Training Material party 1 · Greta Costa Marrowandco · Marrowandco'],
            [
                'patient_name' => 'Clinic Training Material party 1 · Greta Costa Marrowandco · Marrowandco',
                'chart_no' => 'Madrid Chart 1',
                'visit_count' => 71,
                'consent_on_file' => true,
                'contact_name' => 'Greta Costa Marrowandco',
                'source_name' => 'Greta Costa Marrowandco'
            ]
        );
        ClinicTrainingMaterialParty::query()->updateOrCreate(
            ['patient_name' => 'Clinic Training Material party 2 · Luca Moreau Marrowandco · Marrowandco'],
            [
                'patient_name' => 'Clinic Training Material party 2 · Luca Moreau Marrowandco · Marrowandco',
                'chart_no' => 'Madrid Chart 2',
                'visit_count' => 76,
                'consent_on_file' => false,
                'contact_name' => 'Luca Moreau Marrowandco',
                'source_name' => 'Luca Moreau Marrowandco'
            ]
        );
        ClinicTrainingMaterialParty::query()->updateOrCreate(
            ['patient_name' => 'Clinic Training Material party 3 · Freya Costa Marrowandco · Marrowandco'],
            [
                'patient_name' => 'Clinic Training Material party 3 · Freya Costa Marrowandco · Marrowandco',
                'chart_no' => 'Madrid Chart 3',
                'visit_count' => 81,
                'consent_on_file' => true,
                'contact_name' => 'Freya Costa Marrowandco',
                'source_name' => 'Freya Costa Marrowandco'
            ]
        );
        ClinicTrainingMaterialParty::query()->updateOrCreate(
            ['patient_name' => 'Clinic Training Material party 4 · Mateo Moreau Marrowandco · Marrowandco'],
            [
                'patient_name' => 'Clinic Training Material party 4 · Mateo Moreau Marrowandco · Marrowandco',
                'chart_no' => 'Madrid Chart 4',
                'visit_count' => 86,
                'consent_on_file' => false,
                'contact_name' => 'Mateo Moreau Marrowandco',
                'source_name' => 'Mateo Moreau Marrowandco'
            ]
        );
        ClinicTrainingMaterialCash::query()->updateOrCreate(
            ['reference_code' => 'Clinic Training Material cash 1 · Clara Costa Marrowandco · Marrowandco'],
            [
                'reference_code' => 'Clinic Training Material cash 1 · Clara Costa Marrowandco · Marrowandco',
                'chase_on' => '2026-12-16',
                'receipt_sent' => true,
                'money_note' => 'Clinic Training Material cash 1 · Clara Costa Marrowandco · Marrowandco is a healthcare row for Marrowandco in Madrid, Spain. The amount on this row is 1703.00 EUR. It belongs on the Money · Marrowandco book and is not reused by another application.',
                'issued_on' => '2026-12-16',
                'tax_amount' => 1703.00
            ]
        );
        ClinicTrainingMaterialCash::query()->updateOrCreate(
            ['reference_code' => 'Clinic Training Material cash 2 · Soren Moreau Marrowandco · Marrowandco'],
            [
                'reference_code' => 'Clinic Training Material cash 2 · Soren Moreau Marrowandco · Marrowandco',
                'chase_on' => '2026-12-17',
                'receipt_sent' => false,
                'money_note' => 'Clinic Training Material cash 2 · Soren Moreau Marrowandco · Marrowandco is a healthcare row for Marrowandco in Madrid, Spain. The amount on this row is 1727.00 EUR. It belongs on the Money · Marrowandco book and is not reused by another application.',
                'issued_on' => '2026-12-17',
                'tax_amount' => 1727.00
            ]
        );
        ClinicTrainingMaterialCash::query()->updateOrCreate(
            ['reference_code' => 'Clinic Training Material cash 3 · Petra Costa Marrowandco · Marrowandco'],
            [
                'reference_code' => 'Clinic Training Material cash 3 · Petra Costa Marrowandco · Marrowandco',
                'chase_on' => '2026-12-18',
                'receipt_sent' => true,
                'money_note' => 'Clinic Training Material cash 3 · Petra Costa Marrowandco · Marrowandco is a healthcare row for Marrowandco in Madrid, Spain. The amount on this row is 1751.00 EUR. It belongs on the Money · Marrowandco book and is not reused by another application.',
                'issued_on' => '2026-12-18',
                'tax_amount' => 1751.00
            ]
        );
        ClinicTrainingMaterialCash::query()->updateOrCreate(
            ['reference_code' => 'Clinic Training Material cash 4 · Nolan Moreau Marrowandco · Marrowandco'],
            [
                'reference_code' => 'Clinic Training Material cash 4 · Nolan Moreau Marrowandco · Marrowandco',
                'chase_on' => '2026-12-19',
                'receipt_sent' => false,
                'money_note' => 'Clinic Training Material cash 4 · Nolan Moreau Marrowandco · Marrowandco is a healthcare row for Marrowandco in Madrid, Spain. The amount on this row is 1775.00 EUR. It belongs on the Money · Marrowandco book and is not reused by another application.',
                'issued_on' => '2026-12-19',
                'tax_amount' => 1775.00
            ]
        );
        ClinicTrainingMaterialCrew::query()->updateOrCreate(
            ['skill_name' => 'Clinic Training Material crew 1 · Elena Costa Marrowandco · Marrowandco'],
            [
                'skill_name' => 'Clinic Training Material crew 1 · Elena Costa Marrowandco · Marrowandco',
                'review_on' => '2026-12-16',
                'crew_note' => 'Clinic Training Material crew 1 · Elena Costa Marrowandco · Marrowandco is a healthcare row for Marrowandco in Madrid, Spain. The amount on this row is 1714.00 EUR. It belongs on the Crew · Madrid book and is not reused by another application.',
                'language_name' => 'Elena Costa Marrowandco',
                'shift_name' => 'open',
                'hours_week' => 71
            ]
        );
        ClinicTrainingMaterialCrew::query()->updateOrCreate(
            ['skill_name' => 'Clinic Training Material crew 2 · Jonas Moreau Marrowandco · Marrowandco'],
            [
                'skill_name' => 'Clinic Training Material crew 2 · Jonas Moreau Marrowandco · Marrowandco',
                'review_on' => '2026-12-17',
                'crew_note' => 'Clinic Training Material crew 2 · Jonas Moreau Marrowandco · Marrowandco is a healthcare row for Marrowandco in Madrid, Spain. The amount on this row is 1738.00 EUR. It belongs on the Crew · Madrid book and is not reused by another application.',
                'language_name' => 'Jonas Moreau Marrowandco',
                'shift_name' => 'mid',
                'hours_week' => 76
            ]
        );
        ClinicTrainingMaterialCrew::query()->updateOrCreate(
            ['skill_name' => 'Clinic Training Material crew 3 · Ines Costa Marrowandco · Marrowandco'],
            [
                'skill_name' => 'Clinic Training Material crew 3 · Ines Costa Marrowandco · Marrowandco',
                'review_on' => '2026-12-18',
                'crew_note' => 'Clinic Training Material crew 3 · Ines Costa Marrowandco · Marrowandco is a healthcare row for Marrowandco in Madrid, Spain. The amount on this row is 1762.00 EUR. It belongs on the Crew · Madrid book and is not reused by another application.',
                'language_name' => 'Ines Costa Marrowandco',
                'shift_name' => 'close',
                'hours_week' => 81
            ]
        );
        ClinicTrainingMaterialCrew::query()->updateOrCreate(
            ['skill_name' => 'Clinic Training Material crew 4 · Hugo Moreau Marrowandco · Marrowandco'],
            [
                'skill_name' => 'Clinic Training Material crew 4 · Hugo Moreau Marrowandco · Marrowandco',
                'review_on' => '2026-12-19',
                'crew_note' => 'Clinic Training Material crew 4 · Hugo Moreau Marrowandco · Marrowandco is a healthcare row for Marrowandco in Madrid, Spain. The amount on this row is 1786.00 EUR. It belongs on the Crew · Madrid book and is not reused by another application.',
                'language_name' => 'Hugo Moreau Marrowandco',
                'shift_name' => 'night',
                'hours_week' => 86
            ]
        );
        ClinicTrainingMaterialSupply::query()->updateOrCreate(
            ['sku_code' => 'Clinic Training Material supply 1 · Greta Costa Marrowandco · Marrowandco'],
            [
                'sku_code' => 'Clinic Training Material supply 1 · Greta Costa Marrowandco · Marrowandco',
                'contact_name' => 'Greta Costa Marrowandco',
                'warehouse_name' => 'Greta Costa Marrowandco',
                'supply_note' => 'Clinic Training Material supply 1 · Greta Costa Marrowandco · Marrowandco is a healthcare row for Marrowandco in Madrid, Spain. The amount on this row is 1725.00 EUR. It belongs on the Suppliers · Clinic Training Material book and is not reused by another application.',
                'tax_number' => 'Madrid Tax number 1',
                'currency_code' => 'Madrid Currency 1'
            ]
        );
        ClinicTrainingMaterialSupply::query()->updateOrCreate(
            ['sku_code' => 'Clinic Training Material supply 2 · Luca Moreau Marrowandco · Marrowandco'],
            [
                'sku_code' => 'Clinic Training Material supply 2 · Luca Moreau Marrowandco · Marrowandco',
                'contact_name' => 'Luca Moreau Marrowandco',
                'warehouse_name' => 'Luca Moreau Marrowandco',
                'supply_note' => 'Clinic Training Material supply 2 · Luca Moreau Marrowandco · Marrowandco is a healthcare row for Marrowandco in Madrid, Spain. The amount on this row is 1749.00 EUR. It belongs on the Suppliers · Clinic Training Material book and is not reused by another application.',
                'tax_number' => 'Madrid Tax number 2',
                'currency_code' => 'Madrid Currency 2'
            ]
        );
        ClinicTrainingMaterialSupply::query()->updateOrCreate(
            ['sku_code' => 'Clinic Training Material supply 3 · Freya Costa Marrowandco · Marrowandco'],
            [
                'sku_code' => 'Clinic Training Material supply 3 · Freya Costa Marrowandco · Marrowandco',
                'contact_name' => 'Freya Costa Marrowandco',
                'warehouse_name' => 'Freya Costa Marrowandco',
                'supply_note' => 'Clinic Training Material supply 3 · Freya Costa Marrowandco · Marrowandco is a healthcare row for Marrowandco in Madrid, Spain. The amount on this row is 1773.00 EUR. It belongs on the Suppliers · Clinic Training Material book and is not reused by another application.',
                'tax_number' => 'Madrid Tax number 3',
                'currency_code' => 'Madrid Currency 3'
            ]
        );
        ClinicTrainingMaterialSupply::query()->updateOrCreate(
            ['sku_code' => 'Clinic Training Material supply 4 · Mateo Moreau Marrowandco · Marrowandco'],
            [
                'sku_code' => 'Clinic Training Material supply 4 · Mateo Moreau Marrowandco · Marrowandco',
                'contact_name' => 'Mateo Moreau Marrowandco',
                'warehouse_name' => 'Mateo Moreau Marrowandco',
                'supply_note' => 'Clinic Training Material supply 4 · Mateo Moreau Marrowandco · Marrowandco is a healthcare row for Marrowandco in Madrid, Spain. The amount on this row is 1797.00 EUR. It belongs on the Suppliers · Clinic Training Material book and is not reused by another application.',
                'tax_number' => 'Madrid Tax number 4',
                'currency_code' => 'Madrid Currency 4'
            ]
        );
        ClinicTrainingMaterialDiary::query()->updateOrCreate(
            ['owner_name' => 'Clinic Training Material diary 1 · Clara Costa Marrowandco · Marrowandco'],
            [
                'owner_name' => 'Clinic Training Material diary 1 · Clara Costa Marrowandco · Marrowandco',
                'location_name' => 'Clara Costa Marrowandco',
                'follow_up_on' => '2026-12-16',
                'attachment_ref' => 'Madrid File reference 1',
                'next_step' => 'Madrid Next step 1',
                'diary_note' => 'Clinic Training Material diary 1 · Clara Costa Marrowandco · Marrowandco is a healthcare row for Marrowandco in Madrid, Spain. The amount on this row is 1736.00 EUR. It belongs on the Diary · Marrowandco book and is not reused by another application.'
            ]
        );
        ClinicTrainingMaterialDiary::query()->updateOrCreate(
            ['owner_name' => 'Clinic Training Material diary 2 · Soren Moreau Marrowandco · Marrowandco'],
            [
                'owner_name' => 'Clinic Training Material diary 2 · Soren Moreau Marrowandco · Marrowandco',
                'location_name' => 'Soren Moreau Marrowandco',
                'follow_up_on' => '2026-12-17',
                'attachment_ref' => 'Madrid File reference 2',
                'next_step' => 'Madrid Next step 2',
                'diary_note' => 'Clinic Training Material diary 2 · Soren Moreau Marrowandco · Marrowandco is a healthcare row for Marrowandco in Madrid, Spain. The amount on this row is 1760.00 EUR. It belongs on the Diary · Marrowandco book and is not reused by another application.'
            ]
        );
        ClinicTrainingMaterialDiary::query()->updateOrCreate(
            ['owner_name' => 'Clinic Training Material diary 3 · Petra Costa Marrowandco · Marrowandco'],
            [
                'owner_name' => 'Clinic Training Material diary 3 · Petra Costa Marrowandco · Marrowandco',
                'location_name' => 'Petra Costa Marrowandco',
                'follow_up_on' => '2026-12-18',
                'attachment_ref' => 'Madrid File reference 3',
                'next_step' => 'Madrid Next step 3',
                'diary_note' => 'Clinic Training Material diary 3 · Petra Costa Marrowandco · Marrowandco is a healthcare row for Marrowandco in Madrid, Spain. The amount on this row is 1784.00 EUR. It belongs on the Diary · Marrowandco book and is not reused by another application.'
            ]
        );
        ClinicTrainingMaterialDiary::query()->updateOrCreate(
            ['owner_name' => 'Clinic Training Material diary 4 · Nolan Moreau Marrowandco · Marrowandco'],
            [
                'owner_name' => 'Clinic Training Material diary 4 · Nolan Moreau Marrowandco · Marrowandco',
                'location_name' => 'Nolan Moreau Marrowandco',
                'follow_up_on' => '2026-12-19',
                'attachment_ref' => 'Madrid File reference 4',
                'next_step' => 'Madrid Next step 4',
                'diary_note' => 'Clinic Training Material diary 4 · Nolan Moreau Marrowandco · Marrowandco is a healthcare row for Marrowandco in Madrid, Spain. The amount on this row is 1808.00 EUR. It belongs on the Diary · Marrowandco book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'clinic-training-material-open'],
            [
                'title' => 'How Marrowandco opens Clinic Training Material',
                'excerpt' => 'Marrowandco keeps Clinic Training Material on one screen so a healthcare team in Madrid can see jobs, stock, and cash together.',
                'body' => 'Marrowandco in Madrid runs Clinic Training Material from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'clinic-training-material-monday'],
            [
                'title' => 'Clinic Training Material Monday checklist',
                'category' => 'healthcare',
                'body' => 'Open Clinic Training Material, then Money · Marrowandco, then Diary · Marrowandco. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
