<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\BusinessHubRecord;
use App\Models\BusinessHubParty;
use App\Models\BusinessHubCash;
use App\Models\BusinessHubCrew;
use App\Models\BusinessHubSupply;
use App\Models\BusinessHubDiary;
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
                'name' => 'Willowwest Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+2700000999',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@business-hub.test'],
            [
                'name' => 'Amara Adebayo Willowwest',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+27000009991',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@business-hub.test'],
            [
                'name' => 'Chika Abebe Willowwest',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+27000009992',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Willowwest',
            'legal_name' => 'Willowwest Business Hub',
            'tagline' => 'Business Hub in Johannesburg',
            'brand_color' => '#9a3412',
            'logo_path' => 'brand/logo.svg',
            'country' => 'South Africa',
            'city' => 'Johannesburg',
            'currency' => 'ZAR',
            'address' => '1099 Rivonia Road, Johannesburg, South Africa',
            'timezone' => 'Africa/Johannesburg',
            'locale' => 'en_ZA',
            'company_phone' => '+2700000999',
            'company_email' => 'hello@business-hub.test',
            'whatsapp' => '2700000999',
            'service_area' => 'Johannesburg, South Africa',
            'tax_name' => 'VAT',
            'tax_rate' => '15',
            'invoice_prefix' => 'WILL-0999',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                BusinessHubRecord::query()->updateOrCreate(
            ['job_title' => 'Business Hub record 1 · Amara Adebayo Willowwest · Willowwest'],
            [
                'job_title' => 'Business Hub record 1 · Amara Adebayo Willowwest · Willowwest',
                'booked_for' => '2026-12-01 08:15:00',
                'due_on' => '2026-12-01',
                'location_name' => 'Amara Adebayo Willowwest',
                'window_start' => '2026-12-01 08:15:00',
                'renewal_on' => '2026-12-01'
            ]
        );
        BusinessHubRecord::query()->updateOrCreate(
            ['job_title' => 'Business Hub record 2 · Chika Abebe Willowwest · Willowwest'],
            [
                'job_title' => 'Business Hub record 2 · Chika Abebe Willowwest · Willowwest',
                'booked_for' => '2026-12-02 09:15:00',
                'due_on' => '2026-12-02',
                'location_name' => 'Chika Abebe Willowwest',
                'window_start' => '2026-12-02 09:15:00',
                'renewal_on' => '2026-12-02'
            ]
        );
        BusinessHubRecord::query()->updateOrCreate(
            ['job_title' => 'Business Hub record 3 · Kwame Adebayo Willowwest · Willowwest'],
            [
                'job_title' => 'Business Hub record 3 · Kwame Adebayo Willowwest · Willowwest',
                'booked_for' => '2026-12-03 10:15:00',
                'due_on' => '2026-12-03',
                'location_name' => 'Kwame Adebayo Willowwest',
                'window_start' => '2026-12-03 10:15:00',
                'renewal_on' => '2026-12-03'
            ]
        );
        BusinessHubRecord::query()->updateOrCreate(
            ['job_title' => 'Business Hub record 4 · Amina Abebe Willowwest · Willowwest'],
            [
                'job_title' => 'Business Hub record 4 · Amina Abebe Willowwest · Willowwest',
                'booked_for' => '2026-12-04 11:15:00',
                'due_on' => '2026-12-04',
                'location_name' => 'Amina Abebe Willowwest',
                'window_start' => '2026-12-04 11:15:00',
                'renewal_on' => '2026-12-04'
            ]
        );
        BusinessHubParty::query()->updateOrCreate(
            ['account_name' => 'Business Hub party 1 · Jelani Adebayo Willowwest · Willowwest'],
            [
                'account_name' => 'Business Hub party 1 · Jelani Adebayo Willowwest · Willowwest',
                'phone_no' => 'Johannesburg Phone 1',
                'open_balance' => 4632.00,
                'since_on' => '2026-12-01',
                'priority_band' => 'low',
                'renewal_on' => '2026-12-01'
            ]
        );
        BusinessHubParty::query()->updateOrCreate(
            ['account_name' => 'Business Hub party 2 · Zuri Abebe Willowwest · Willowwest'],
            [
                'account_name' => 'Business Hub party 2 · Zuri Abebe Willowwest · Willowwest',
                'phone_no' => 'Johannesburg Phone 2',
                'open_balance' => 4656.00,
                'since_on' => '2026-12-02',
                'priority_band' => 'normal',
                'renewal_on' => '2026-12-02'
            ]
        );
        BusinessHubParty::query()->updateOrCreate(
            ['account_name' => 'Business Hub party 3 · Kofi Adebayo Willowwest · Willowwest'],
            [
                'account_name' => 'Business Hub party 3 · Kofi Adebayo Willowwest · Willowwest',
                'phone_no' => 'Johannesburg Phone 3',
                'open_balance' => 4680.00,
                'since_on' => '2026-12-03',
                'priority_band' => 'high',
                'renewal_on' => '2026-12-03'
            ]
        );
        BusinessHubParty::query()->updateOrCreate(
            ['account_name' => 'Business Hub party 4 · Ayo Abebe Willowwest · Willowwest'],
            [
                'account_name' => 'Business Hub party 4 · Ayo Abebe Willowwest · Willowwest',
                'phone_no' => 'Johannesburg Phone 4',
                'open_balance' => 4704.00,
                'since_on' => '2026-12-04',
                'priority_band' => 'urgent',
                'renewal_on' => '2026-12-04'
            ]
        );
        BusinessHubCash::query()->updateOrCreate(
            ['money_title' => 'Business Hub cash 1 · Imani Adebayo Willowwest · Willowwest'],
            [
                'money_title' => 'Business Hub cash 1 · Imani Adebayo Willowwest · Willowwest',
                'issued_on' => '2026-12-01',
                'due_on' => '2026-12-01',
                'receipt_sent' => true,
                'currency_code' => 'Johannesburg Currency 1',
                'approved_flag' => true
            ]
        );
        BusinessHubCash::query()->updateOrCreate(
            ['money_title' => 'Business Hub cash 2 · Thabo Abebe Willowwest · Willowwest'],
            [
                'money_title' => 'Business Hub cash 2 · Thabo Abebe Willowwest · Willowwest',
                'issued_on' => '2026-12-02',
                'due_on' => '2026-12-02',
                'receipt_sent' => false,
                'currency_code' => 'Johannesburg Currency 2',
                'approved_flag' => false
            ]
        );
        BusinessHubCash::query()->updateOrCreate(
            ['money_title' => 'Business Hub cash 3 · Nia Adebayo Willowwest · Willowwest'],
            [
                'money_title' => 'Business Hub cash 3 · Nia Adebayo Willowwest · Willowwest',
                'issued_on' => '2026-12-03',
                'due_on' => '2026-12-03',
                'receipt_sent' => true,
                'currency_code' => 'Johannesburg Currency 3',
                'approved_flag' => true
            ]
        );
        BusinessHubCash::query()->updateOrCreate(
            ['money_title' => 'Business Hub cash 4 · Sefu Abebe Willowwest · Willowwest'],
            [
                'money_title' => 'Business Hub cash 4 · Sefu Abebe Willowwest · Willowwest',
                'issued_on' => '2026-12-04',
                'due_on' => '2026-12-04',
                'receipt_sent' => false,
                'currency_code' => 'Johannesburg Currency 4',
                'approved_flag' => false
            ]
        );
        BusinessHubCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Hub crew 1 · Amara Adebayo Willowwest · Willowwest'],
            [
                'crew_name' => 'Business Hub crew 1 · Amara Adebayo Willowwest · Willowwest',
                'shift_name' => 'open',
                'phone_no' => 'Johannesburg Phone 1',
                'station_name' => 'Amara Adebayo Willowwest',
                'overtime_ok' => true,
                'emergency_name' => 'Amara Adebayo Willowwest'
            ]
        );
        BusinessHubCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Hub crew 2 · Chika Abebe Willowwest · Willowwest'],
            [
                'crew_name' => 'Business Hub crew 2 · Chika Abebe Willowwest · Willowwest',
                'shift_name' => 'mid',
                'phone_no' => 'Johannesburg Phone 2',
                'station_name' => 'Chika Abebe Willowwest',
                'overtime_ok' => false,
                'emergency_name' => 'Chika Abebe Willowwest'
            ]
        );
        BusinessHubCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Hub crew 3 · Kwame Adebayo Willowwest · Willowwest'],
            [
                'crew_name' => 'Business Hub crew 3 · Kwame Adebayo Willowwest · Willowwest',
                'shift_name' => 'close',
                'phone_no' => 'Johannesburg Phone 3',
                'station_name' => 'Kwame Adebayo Willowwest',
                'overtime_ok' => true,
                'emergency_name' => 'Kwame Adebayo Willowwest'
            ]
        );
        BusinessHubCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Hub crew 4 · Amina Abebe Willowwest · Willowwest'],
            [
                'crew_name' => 'Business Hub crew 4 · Amina Abebe Willowwest · Willowwest',
                'shift_name' => 'night',
                'phone_no' => 'Johannesburg Phone 4',
                'station_name' => 'Amina Abebe Willowwest',
                'overtime_ok' => false,
                'emergency_name' => 'Amina Abebe Willowwest'
            ]
        );
        BusinessHubSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Hub supply 1 · Jelani Adebayo Willowwest · Willowwest'],
            [
                'supplier_name' => 'Business Hub supply 1 · Jelani Adebayo Willowwest · Willowwest',
                'sku_code' => 'Johannesburg Supplier SKU 1',
                'lead_days' => 11,
                'min_order' => 11,
                'contract_until' => '2026-12-01',
                'tax_number' => 'Johannesburg Tax number 1'
            ]
        );
        BusinessHubSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Hub supply 2 · Zuri Abebe Willowwest · Willowwest'],
            [
                'supplier_name' => 'Business Hub supply 2 · Zuri Abebe Willowwest · Willowwest',
                'sku_code' => 'Johannesburg Supplier SKU 2',
                'lead_days' => 16,
                'min_order' => 16,
                'contract_until' => '2026-12-02',
                'tax_number' => 'Johannesburg Tax number 2'
            ]
        );
        BusinessHubSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Hub supply 3 · Kofi Adebayo Willowwest · Willowwest'],
            [
                'supplier_name' => 'Business Hub supply 3 · Kofi Adebayo Willowwest · Willowwest',
                'sku_code' => 'Johannesburg Supplier SKU 3',
                'lead_days' => 21,
                'min_order' => 21,
                'contract_until' => '2026-12-03',
                'tax_number' => 'Johannesburg Tax number 3'
            ]
        );
        BusinessHubSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Hub supply 4 · Ayo Abebe Willowwest · Willowwest'],
            [
                'supplier_name' => 'Business Hub supply 4 · Ayo Abebe Willowwest · Willowwest',
                'sku_code' => 'Johannesburg Supplier SKU 4',
                'lead_days' => 26,
                'min_order' => 26,
                'contract_until' => '2026-12-04',
                'tax_number' => 'Johannesburg Tax number 4'
            ]
        );
        BusinessHubDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Hub diary 1 · Imani Adebayo Willowwest · Willowwest'],
            [
                'entry_title' => 'Business Hub diary 1 · Imani Adebayo Willowwest · Willowwest',
                'happened_at' => '2026-12-01 08:15:00',
                'entry_body' => 'Business Hub diary 1 · Imani Adebayo Willowwest · Willowwest is a local business row for Willowwest in Johannesburg, South Africa. The amount on this row is 4676.00 ZAR. It belongs on the Diary · Willowwest book and is not reused by another application.',
                'severity' => 'info',
                'cost_impact' => 4676.00,
                'public_flag' => true
            ]
        );
        BusinessHubDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Hub diary 2 · Thabo Abebe Willowwest · Willowwest'],
            [
                'entry_title' => 'Business Hub diary 2 · Thabo Abebe Willowwest · Willowwest',
                'happened_at' => '2026-12-02 09:15:00',
                'entry_body' => 'Business Hub diary 2 · Thabo Abebe Willowwest · Willowwest is a local business row for Willowwest in Johannesburg, South Africa. The amount on this row is 4700.00 ZAR. It belongs on the Diary · Willowwest book and is not reused by another application.',
                'severity' => 'watch',
                'cost_impact' => 4700.00,
                'public_flag' => false
            ]
        );
        BusinessHubDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Hub diary 3 · Nia Adebayo Willowwest · Willowwest'],
            [
                'entry_title' => 'Business Hub diary 3 · Nia Adebayo Willowwest · Willowwest',
                'happened_at' => '2026-12-03 10:15:00',
                'entry_body' => 'Business Hub diary 3 · Nia Adebayo Willowwest · Willowwest is a local business row for Willowwest in Johannesburg, South Africa. The amount on this row is 4724.00 ZAR. It belongs on the Diary · Willowwest book and is not reused by another application.',
                'severity' => 'act',
                'cost_impact' => 4724.00,
                'public_flag' => true
            ]
        );
        BusinessHubDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Hub diary 4 · Sefu Abebe Willowwest · Willowwest'],
            [
                'entry_title' => 'Business Hub diary 4 · Sefu Abebe Willowwest · Willowwest',
                'happened_at' => '2026-12-04 11:15:00',
                'entry_body' => 'Business Hub diary 4 · Sefu Abebe Willowwest · Willowwest is a local business row for Willowwest in Johannesburg, South Africa. The amount on this row is 4748.00 ZAR. It belongs on the Diary · Willowwest book and is not reused by another application.',
                'severity' => 'stop',
                'cost_impact' => 4748.00,
                'public_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'business-hub-open'],
            [
                'title' => 'How Willowwest opens Business Hub',
                'excerpt' => 'Willowwest\'s Business Hub is the local business record: a customer, a job, a price, and the person who did the work.',
                'body' => 'Willowwest in Johannesburg runs Business Hub from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'business-hub-monday'],
            [
                'title' => 'Business Hub Monday checklist',
                'category' => 'local business',
                'body' => 'Open Business Hub, then Money · Willowwest, then Diary · Willowwest. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
