<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ManufacturingBackupRecord;
use App\Models\ManufacturingBackupParty;
use App\Models\ManufacturingBackupCash;
use App\Models\ManufacturingBackupCrew;
use App\Models\ManufacturingBackupSupply;
use App\Models\ManufacturingBackupDiary;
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
                'name' => 'Nimbushouse Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+100000190',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@manufacturing-backup.test'],
            [
                'name' => 'Mateo Cunha Nimbushouse',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+1000001901',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@manufacturing-backup.test'],
            [
                'name' => 'Sofia Duarte Nimbushouse',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+1000001902',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Nimbushouse',
            'legal_name' => 'Nimbushouse Manufacturing Backup',
            'tagline' => 'Manufacturing Backup in Austin',
            'brand_color' => '#0e7490',
            'logo_path' => 'brand/logo.svg',
            'country' => 'United States',
            'city' => 'Austin',
            'currency' => 'USD',
            'address' => '290 Congress Avenue, Austin, United States',
            'timezone' => 'America/Chicago',
            'locale' => 'en_US',
            'company_phone' => '+100000190',
            'company_email' => 'hello@manufacturing-backup.test',
            'whatsapp' => '100000190',
            'service_area' => 'Austin, United States',
            'tax_name' => 'Sales tax',
            'tax_rate' => '8.25',
            'invoice_prefix' => 'NIMB-0190',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ManufacturingBackupRecord::query()->updateOrCreate(
            ['work_order_no' => 'Manufacturing Backup record 1 · Mateo Cunha Nimbushouse · Nimbushouse'],
            [
                'work_order_no' => 'Manufacturing Backup record 1 · Mateo Cunha Nimbushouse · Nimbushouse',
                'batch_code' => 'Austin Batch 1',
                'qty_good' => 12,
                'reference_code' => 'Austin Reference 1',
                'opened_on' => '2026-12-02',
                'approved_flag' => true
            ]
        );
        ManufacturingBackupRecord::query()->updateOrCreate(
            ['work_order_no' => 'Manufacturing Backup record 2 · Sofia Duarte Nimbushouse · Nimbushouse'],
            [
                'work_order_no' => 'Manufacturing Backup record 2 · Sofia Duarte Nimbushouse · Nimbushouse',
                'batch_code' => 'Austin Batch 2',
                'qty_good' => 17,
                'reference_code' => 'Austin Reference 2',
                'opened_on' => '2026-12-03',
                'approved_flag' => false
            ]
        );
        ManufacturingBackupRecord::query()->updateOrCreate(
            ['work_order_no' => 'Manufacturing Backup record 3 · Camila Cunha Nimbushouse · Nimbushouse'],
            [
                'work_order_no' => 'Manufacturing Backup record 3 · Camila Cunha Nimbushouse · Nimbushouse',
                'batch_code' => 'Austin Batch 3',
                'qty_good' => 22,
                'reference_code' => 'Austin Reference 3',
                'opened_on' => '2026-12-04',
                'approved_flag' => true
            ]
        );
        ManufacturingBackupRecord::query()->updateOrCreate(
            ['work_order_no' => 'Manufacturing Backup record 4 · Andre Duarte Nimbushouse · Nimbushouse'],
            [
                'work_order_no' => 'Manufacturing Backup record 4 · Andre Duarte Nimbushouse · Nimbushouse',
                'batch_code' => 'Austin Batch 4',
                'qty_good' => 27,
                'reference_code' => 'Austin Reference 4',
                'opened_on' => '2026-12-05',
                'approved_flag' => false
            ]
        );
        ManufacturingBackupParty::query()->updateOrCreate(
            ['account_name' => 'Manufacturing Backup party 1 · Lucia Cunha Nimbushouse · Nimbushouse'],
            [
                'account_name' => 'Manufacturing Backup party 1 · Lucia Cunha Nimbushouse · Nimbushouse',
                'contact_name' => 'Lucia Cunha Nimbushouse',
                'city_name' => 'Lucia Cunha Nimbushouse',
                'reference_code' => 'Austin Reference 1',
                'approved_flag' => true,
                'sequence_no' => 12
            ]
        );
        ManufacturingBackupParty::query()->updateOrCreate(
            ['account_name' => 'Manufacturing Backup party 2 · Diego Duarte Nimbushouse · Nimbushouse'],
            [
                'account_name' => 'Manufacturing Backup party 2 · Diego Duarte Nimbushouse · Nimbushouse',
                'contact_name' => 'Diego Duarte Nimbushouse',
                'city_name' => 'Diego Duarte Nimbushouse',
                'reference_code' => 'Austin Reference 2',
                'approved_flag' => false,
                'sequence_no' => 17
            ]
        );
        ManufacturingBackupParty::query()->updateOrCreate(
            ['account_name' => 'Manufacturing Backup party 3 · Valentina Cunha Nimbushouse · Nimbushouse'],
            [
                'account_name' => 'Manufacturing Backup party 3 · Valentina Cunha Nimbushouse · Nimbushouse',
                'contact_name' => 'Valentina Cunha Nimbushouse',
                'city_name' => 'Valentina Cunha Nimbushouse',
                'reference_code' => 'Austin Reference 3',
                'approved_flag' => true,
                'sequence_no' => 22
            ]
        );
        ManufacturingBackupParty::query()->updateOrCreate(
            ['account_name' => 'Manufacturing Backup party 4 · Noah Duarte Nimbushouse · Nimbushouse'],
            [
                'account_name' => 'Manufacturing Backup party 4 · Noah Duarte Nimbushouse · Nimbushouse',
                'contact_name' => 'Noah Duarte Nimbushouse',
                'city_name' => 'Noah Duarte Nimbushouse',
                'reference_code' => 'Austin Reference 4',
                'approved_flag' => false,
                'sequence_no' => 27
            ]
        );
        ManufacturingBackupCash::query()->updateOrCreate(
            ['payer_name' => 'Manufacturing Backup cash 1 · Isabella Cunha Nimbushouse · Nimbushouse'],
            [
                'payer_name' => 'Manufacturing Backup cash 1 · Isabella Cunha Nimbushouse · Nimbushouse',
                'issued_on' => '2026-12-02',
                'tax_amount' => 3672.00,
                'reference_code' => 'Austin Reference 1',
                'chase_on' => '2026-12-02',
                'late_fee' => 3672.00
            ]
        );
        ManufacturingBackupCash::query()->updateOrCreate(
            ['payer_name' => 'Manufacturing Backup cash 2 · Leo Duarte Nimbushouse · Nimbushouse'],
            [
                'payer_name' => 'Manufacturing Backup cash 2 · Leo Duarte Nimbushouse · Nimbushouse',
                'issued_on' => '2026-12-03',
                'tax_amount' => 3696.00,
                'reference_code' => 'Austin Reference 2',
                'chase_on' => '2026-12-03',
                'late_fee' => 3696.00
            ]
        );
        ManufacturingBackupCash::query()->updateOrCreate(
            ['payer_name' => 'Manufacturing Backup cash 3 · Maya Cunha Nimbushouse · Nimbushouse'],
            [
                'payer_name' => 'Manufacturing Backup cash 3 · Maya Cunha Nimbushouse · Nimbushouse',
                'issued_on' => '2026-12-04',
                'tax_amount' => 3720.00,
                'reference_code' => 'Austin Reference 3',
                'chase_on' => '2026-12-04',
                'late_fee' => 3720.00
            ]
        );
        ManufacturingBackupCash::query()->updateOrCreate(
            ['payer_name' => 'Manufacturing Backup cash 4 · Owen Duarte Nimbushouse · Nimbushouse'],
            [
                'payer_name' => 'Manufacturing Backup cash 4 · Owen Duarte Nimbushouse · Nimbushouse',
                'issued_on' => '2026-12-05',
                'tax_amount' => 3744.00,
                'reference_code' => 'Austin Reference 4',
                'chase_on' => '2026-12-05',
                'late_fee' => 3744.00
            ]
        );
        ManufacturingBackupCrew::query()->updateOrCreate(
            ['role_title' => 'Manufacturing Backup crew 1 · Mateo Cunha Nimbushouse · Nimbushouse'],
            [
                'role_title' => 'Manufacturing Backup crew 1 · Mateo Cunha Nimbushouse · Nimbushouse',
                'shift_name' => 'open',
                'active_crew' => true,
                'station_name' => 'Mateo Cunha Nimbushouse',
                'overtime_ok' => true,
                'language_name' => 'Mateo Cunha Nimbushouse'
            ]
        );
        ManufacturingBackupCrew::query()->updateOrCreate(
            ['role_title' => 'Manufacturing Backup crew 2 · Sofia Duarte Nimbushouse · Nimbushouse'],
            [
                'role_title' => 'Manufacturing Backup crew 2 · Sofia Duarte Nimbushouse · Nimbushouse',
                'shift_name' => 'mid',
                'active_crew' => false,
                'station_name' => 'Sofia Duarte Nimbushouse',
                'overtime_ok' => false,
                'language_name' => 'Sofia Duarte Nimbushouse'
            ]
        );
        ManufacturingBackupCrew::query()->updateOrCreate(
            ['role_title' => 'Manufacturing Backup crew 3 · Camila Cunha Nimbushouse · Nimbushouse'],
            [
                'role_title' => 'Manufacturing Backup crew 3 · Camila Cunha Nimbushouse · Nimbushouse',
                'shift_name' => 'close',
                'active_crew' => true,
                'station_name' => 'Camila Cunha Nimbushouse',
                'overtime_ok' => true,
                'language_name' => 'Camila Cunha Nimbushouse'
            ]
        );
        ManufacturingBackupCrew::query()->updateOrCreate(
            ['role_title' => 'Manufacturing Backup crew 4 · Andre Duarte Nimbushouse · Nimbushouse'],
            [
                'role_title' => 'Manufacturing Backup crew 4 · Andre Duarte Nimbushouse · Nimbushouse',
                'shift_name' => 'night',
                'active_crew' => false,
                'station_name' => 'Andre Duarte Nimbushouse',
                'overtime_ok' => false,
                'language_name' => 'Andre Duarte Nimbushouse'
            ]
        );
        ManufacturingBackupSupply::query()->updateOrCreate(
            ['item_name' => 'Manufacturing Backup supply 1 · Lucia Cunha Nimbushouse · Nimbushouse'],
            [
                'item_name' => 'Manufacturing Backup supply 1 · Lucia Cunha Nimbushouse · Nimbushouse',
                'pack_qty' => 12,
                'last_cost' => 3694.00,
                'lead_days' => 12,
                'contact_name' => 'Lucia Cunha Nimbushouse',
                'quality_ok' => true
            ]
        );
        ManufacturingBackupSupply::query()->updateOrCreate(
            ['item_name' => 'Manufacturing Backup supply 2 · Diego Duarte Nimbushouse · Nimbushouse'],
            [
                'item_name' => 'Manufacturing Backup supply 2 · Diego Duarte Nimbushouse · Nimbushouse',
                'pack_qty' => 17,
                'last_cost' => 3718.00,
                'lead_days' => 17,
                'contact_name' => 'Diego Duarte Nimbushouse',
                'quality_ok' => false
            ]
        );
        ManufacturingBackupSupply::query()->updateOrCreate(
            ['item_name' => 'Manufacturing Backup supply 3 · Valentina Cunha Nimbushouse · Nimbushouse'],
            [
                'item_name' => 'Manufacturing Backup supply 3 · Valentina Cunha Nimbushouse · Nimbushouse',
                'pack_qty' => 22,
                'last_cost' => 3742.00,
                'lead_days' => 22,
                'contact_name' => 'Valentina Cunha Nimbushouse',
                'quality_ok' => true
            ]
        );
        ManufacturingBackupSupply::query()->updateOrCreate(
            ['item_name' => 'Manufacturing Backup supply 4 · Noah Duarte Nimbushouse · Nimbushouse'],
            [
                'item_name' => 'Manufacturing Backup supply 4 · Noah Duarte Nimbushouse · Nimbushouse',
                'pack_qty' => 27,
                'last_cost' => 3766.00,
                'lead_days' => 27,
                'contact_name' => 'Noah Duarte Nimbushouse',
                'quality_ok' => false
            ]
        );
        ManufacturingBackupDiary::query()->updateOrCreate(
            ['owner_name' => 'Manufacturing Backup diary 1 · Isabella Cunha Nimbushouse · Nimbushouse'],
            [
                'owner_name' => 'Manufacturing Backup diary 1 · Isabella Cunha Nimbushouse · Nimbushouse',
                'location_name' => 'Isabella Cunha Nimbushouse',
                'attachment_ref' => 'Austin File reference 1',
                'cost_impact' => 3705.00,
                'next_step' => 'Austin Next step 1',
                'happened_on' => '2026-12-02'
            ]
        );
        ManufacturingBackupDiary::query()->updateOrCreate(
            ['owner_name' => 'Manufacturing Backup diary 2 · Leo Duarte Nimbushouse · Nimbushouse'],
            [
                'owner_name' => 'Manufacturing Backup diary 2 · Leo Duarte Nimbushouse · Nimbushouse',
                'location_name' => 'Leo Duarte Nimbushouse',
                'attachment_ref' => 'Austin File reference 2',
                'cost_impact' => 3729.00,
                'next_step' => 'Austin Next step 2',
                'happened_on' => '2026-12-03'
            ]
        );
        ManufacturingBackupDiary::query()->updateOrCreate(
            ['owner_name' => 'Manufacturing Backup diary 3 · Maya Cunha Nimbushouse · Nimbushouse'],
            [
                'owner_name' => 'Manufacturing Backup diary 3 · Maya Cunha Nimbushouse · Nimbushouse',
                'location_name' => 'Maya Cunha Nimbushouse',
                'attachment_ref' => 'Austin File reference 3',
                'cost_impact' => 3753.00,
                'next_step' => 'Austin Next step 3',
                'happened_on' => '2026-12-04'
            ]
        );
        ManufacturingBackupDiary::query()->updateOrCreate(
            ['owner_name' => 'Manufacturing Backup diary 4 · Owen Duarte Nimbushouse · Nimbushouse'],
            [
                'owner_name' => 'Manufacturing Backup diary 4 · Owen Duarte Nimbushouse · Nimbushouse',
                'location_name' => 'Owen Duarte Nimbushouse',
                'attachment_ref' => 'Austin File reference 4',
                'cost_impact' => 3777.00,
                'next_step' => 'Austin Next step 4',
                'happened_on' => '2026-12-05'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'manufacturing-backup-open'],
            [
                'title' => 'How Nimbushouse opens Manufacturing Backup',
                'excerpt' => 'Austin is where Nimbushouse put Manufacturing Backup. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Nimbushouse in Austin runs Manufacturing Backup from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'manufacturing-backup-monday'],
            [
                'title' => 'Manufacturing Backup Monday checklist',
                'category' => 'manufacturing',
                'body' => 'Open Manufacturing Backup, then Money · Nimbushouse, then Diary · Nimbushouse. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
