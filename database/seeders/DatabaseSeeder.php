<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\MultiBranchRestaurantRecord;
use App\Models\MultiBranchRestaurantParty;
use App\Models\MultiBranchRestaurantCash;
use App\Models\MultiBranchRestaurantCrew;
use App\Models\MultiBranchRestaurantSupply;
use App\Models\MultiBranchRestaurantDiary;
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
                'name' => 'Swiftdesk Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+2700000125',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@multi-branch-restaurant.test'],
            [
                'name' => 'Amara Osei Swiftdesk',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+27000001251',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@multi-branch-restaurant.test'],
            [
                'name' => 'Chika Boateng Swiftdesk',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+27000001252',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Swiftdesk',
            'legal_name' => 'Swiftdesk Multi Branch Restaurant',
            'tagline' => 'Multi Branch Restaurant in Johannesburg',
            'brand_color' => '#7c2d12',
            'logo_path' => 'brand/logo.svg',
            'country' => 'South Africa',
            'city' => 'Johannesburg',
            'currency' => 'ZAR',
            'address' => '225 Rivonia Road, Johannesburg, South Africa',
            'timezone' => 'Africa/Johannesburg',
            'locale' => 'en_ZA',
            'company_phone' => '+2700000125',
            'company_email' => 'hello@multi-branch-restaurant.test',
            'whatsapp' => '2700000125',
            'service_area' => 'Johannesburg, South Africa',
            'tax_name' => 'VAT',
            'tax_rate' => '15',
            'invoice_prefix' => 'SWIF-0125',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                MultiBranchRestaurantRecord::query()->updateOrCreate(
            ['ticket_no' => 'Multi Branch Restaurant record 1 · Amara Osei Swiftdesk · Swiftdesk'],
            [
                'ticket_no' => 'Multi Branch Restaurant record 1 · Amara Osei Swiftdesk · Swiftdesk',
                'table_code' => 'Johannesburg Table 1',
                'cover_count' => 37,
                'money_amount' => 2415.00,
                'tax_amount' => 2415.00,
                'approved_flag' => true
            ]
        );
        MultiBranchRestaurantRecord::query()->updateOrCreate(
            ['ticket_no' => 'Multi Branch Restaurant record 2 · Chika Boateng Swiftdesk · Swiftdesk'],
            [
                'ticket_no' => 'Multi Branch Restaurant record 2 · Chika Boateng Swiftdesk · Swiftdesk',
                'table_code' => 'Johannesburg Table 2',
                'cover_count' => 42,
                'money_amount' => 2439.00,
                'tax_amount' => 2439.00,
                'approved_flag' => false
            ]
        );
        MultiBranchRestaurantRecord::query()->updateOrCreate(
            ['ticket_no' => 'Multi Branch Restaurant record 3 · Kwame Osei Swiftdesk · Swiftdesk'],
            [
                'ticket_no' => 'Multi Branch Restaurant record 3 · Kwame Osei Swiftdesk · Swiftdesk',
                'table_code' => 'Johannesburg Table 3',
                'cover_count' => 47,
                'money_amount' => 2463.00,
                'tax_amount' => 2463.00,
                'approved_flag' => true
            ]
        );
        MultiBranchRestaurantRecord::query()->updateOrCreate(
            ['ticket_no' => 'Multi Branch Restaurant record 4 · Amina Boateng Swiftdesk · Swiftdesk'],
            [
                'ticket_no' => 'Multi Branch Restaurant record 4 · Amina Boateng Swiftdesk · Swiftdesk',
                'table_code' => 'Johannesburg Table 4',
                'cover_count' => 52,
                'money_amount' => 2487.00,
                'tax_amount' => 2487.00,
                'approved_flag' => false
            ]
        );
        MultiBranchRestaurantParty::query()->updateOrCreate(
            ['guest_name' => 'Multi Branch Restaurant party 1 · Jelani Osei Swiftdesk · Swiftdesk'],
            [
                'guest_name' => 'Multi Branch Restaurant party 1 · Jelani Osei Swiftdesk · Swiftdesk',
                'favourite_dish' => 'Johannesburg Favourite dish 1',
                'cover_count' => 37,
                'account_name' => 'Jelani Osei Swiftdesk',
                'city_name' => 'Jelani Osei Swiftdesk',
                'priority_band' => 'low'
            ]
        );
        MultiBranchRestaurantParty::query()->updateOrCreate(
            ['guest_name' => 'Multi Branch Restaurant party 2 · Zuri Boateng Swiftdesk · Swiftdesk'],
            [
                'guest_name' => 'Multi Branch Restaurant party 2 · Zuri Boateng Swiftdesk · Swiftdesk',
                'favourite_dish' => 'Johannesburg Favourite dish 2',
                'cover_count' => 42,
                'account_name' => 'Zuri Boateng Swiftdesk',
                'city_name' => 'Zuri Boateng Swiftdesk',
                'priority_band' => 'normal'
            ]
        );
        MultiBranchRestaurantParty::query()->updateOrCreate(
            ['guest_name' => 'Multi Branch Restaurant party 3 · Kofi Osei Swiftdesk · Swiftdesk'],
            [
                'guest_name' => 'Multi Branch Restaurant party 3 · Kofi Osei Swiftdesk · Swiftdesk',
                'favourite_dish' => 'Johannesburg Favourite dish 3',
                'cover_count' => 47,
                'account_name' => 'Kofi Osei Swiftdesk',
                'city_name' => 'Kofi Osei Swiftdesk',
                'priority_band' => 'high'
            ]
        );
        MultiBranchRestaurantParty::query()->updateOrCreate(
            ['guest_name' => 'Multi Branch Restaurant party 4 · Ayo Boateng Swiftdesk · Swiftdesk'],
            [
                'guest_name' => 'Multi Branch Restaurant party 4 · Ayo Boateng Swiftdesk · Swiftdesk',
                'favourite_dish' => 'Johannesburg Favourite dish 4',
                'cover_count' => 52,
                'account_name' => 'Ayo Boateng Swiftdesk',
                'city_name' => 'Ayo Boateng Swiftdesk',
                'priority_band' => 'urgent'
            ]
        );
        MultiBranchRestaurantCash::query()->updateOrCreate(
            ['money_title' => 'Multi Branch Restaurant cash 1 · Imani Osei Swiftdesk · Swiftdesk'],
            [
                'money_title' => 'Multi Branch Restaurant cash 1 · Imani Osei Swiftdesk · Swiftdesk',
                'net_amount' => 2437.00,
                'paid_amount' => 2437.00,
                'money_state' => 'draft',
                'receipt_sent' => true,
                'currency_code' => 'Johannesburg Currency 1'
            ]
        );
        MultiBranchRestaurantCash::query()->updateOrCreate(
            ['money_title' => 'Multi Branch Restaurant cash 2 · Thabo Boateng Swiftdesk · Swiftdesk'],
            [
                'money_title' => 'Multi Branch Restaurant cash 2 · Thabo Boateng Swiftdesk · Swiftdesk',
                'net_amount' => 2461.00,
                'paid_amount' => 2461.00,
                'money_state' => 'sent',
                'receipt_sent' => false,
                'currency_code' => 'Johannesburg Currency 2'
            ]
        );
        MultiBranchRestaurantCash::query()->updateOrCreate(
            ['money_title' => 'Multi Branch Restaurant cash 3 · Nia Osei Swiftdesk · Swiftdesk'],
            [
                'money_title' => 'Multi Branch Restaurant cash 3 · Nia Osei Swiftdesk · Swiftdesk',
                'net_amount' => 2485.00,
                'paid_amount' => 2485.00,
                'money_state' => 'partial',
                'receipt_sent' => true,
                'currency_code' => 'Johannesburg Currency 3'
            ]
        );
        MultiBranchRestaurantCash::query()->updateOrCreate(
            ['money_title' => 'Multi Branch Restaurant cash 4 · Sefu Boateng Swiftdesk · Swiftdesk'],
            [
                'money_title' => 'Multi Branch Restaurant cash 4 · Sefu Boateng Swiftdesk · Swiftdesk',
                'net_amount' => 2509.00,
                'paid_amount' => 2509.00,
                'money_state' => 'paid',
                'receipt_sent' => false,
                'currency_code' => 'Johannesburg Currency 4'
            ]
        );
        MultiBranchRestaurantCrew::query()->updateOrCreate(
            ['crew_name' => 'Multi Branch Restaurant crew 1 · Amara Osei Swiftdesk · Swiftdesk'],
            [
                'crew_name' => 'Multi Branch Restaurant crew 1 · Amara Osei Swiftdesk · Swiftdesk',
                'phone_no' => 'Johannesburg Phone 1',
                'station_name' => 'Amara Osei Swiftdesk',
                'overtime_ok' => true,
                'emergency_name' => 'Amara Osei Swiftdesk',
                'language_name' => 'Amara Osei Swiftdesk'
            ]
        );
        MultiBranchRestaurantCrew::query()->updateOrCreate(
            ['crew_name' => 'Multi Branch Restaurant crew 2 · Chika Boateng Swiftdesk · Swiftdesk'],
            [
                'crew_name' => 'Multi Branch Restaurant crew 2 · Chika Boateng Swiftdesk · Swiftdesk',
                'phone_no' => 'Johannesburg Phone 2',
                'station_name' => 'Chika Boateng Swiftdesk',
                'overtime_ok' => false,
                'emergency_name' => 'Chika Boateng Swiftdesk',
                'language_name' => 'Chika Boateng Swiftdesk'
            ]
        );
        MultiBranchRestaurantCrew::query()->updateOrCreate(
            ['crew_name' => 'Multi Branch Restaurant crew 3 · Kwame Osei Swiftdesk · Swiftdesk'],
            [
                'crew_name' => 'Multi Branch Restaurant crew 3 · Kwame Osei Swiftdesk · Swiftdesk',
                'phone_no' => 'Johannesburg Phone 3',
                'station_name' => 'Kwame Osei Swiftdesk',
                'overtime_ok' => true,
                'emergency_name' => 'Kwame Osei Swiftdesk',
                'language_name' => 'Kwame Osei Swiftdesk'
            ]
        );
        MultiBranchRestaurantCrew::query()->updateOrCreate(
            ['crew_name' => 'Multi Branch Restaurant crew 4 · Amina Boateng Swiftdesk · Swiftdesk'],
            [
                'crew_name' => 'Multi Branch Restaurant crew 4 · Amina Boateng Swiftdesk · Swiftdesk',
                'phone_no' => 'Johannesburg Phone 4',
                'station_name' => 'Amina Boateng Swiftdesk',
                'overtime_ok' => false,
                'emergency_name' => 'Amina Boateng Swiftdesk',
                'language_name' => 'Amina Boateng Swiftdesk'
            ]
        );
        MultiBranchRestaurantSupply::query()->updateOrCreate(
            ['supplier_name' => 'Multi Branch Restaurant supply 1 · Jelani Osei Swiftdesk · Swiftdesk'],
            [
                'supplier_name' => 'Multi Branch Restaurant supply 1 · Jelani Osei Swiftdesk · Swiftdesk',
                'lead_days' => 37,
                'preferred' => true,
                'contact_name' => 'Jelani Osei Swiftdesk',
                'contract_until' => '2026-12-18',
                'warehouse_name' => 'Jelani Osei Swiftdesk'
            ]
        );
        MultiBranchRestaurantSupply::query()->updateOrCreate(
            ['supplier_name' => 'Multi Branch Restaurant supply 2 · Zuri Boateng Swiftdesk · Swiftdesk'],
            [
                'supplier_name' => 'Multi Branch Restaurant supply 2 · Zuri Boateng Swiftdesk · Swiftdesk',
                'lead_days' => 42,
                'preferred' => false,
                'contact_name' => 'Zuri Boateng Swiftdesk',
                'contract_until' => '2026-12-19',
                'warehouse_name' => 'Zuri Boateng Swiftdesk'
            ]
        );
        MultiBranchRestaurantSupply::query()->updateOrCreate(
            ['supplier_name' => 'Multi Branch Restaurant supply 3 · Kofi Osei Swiftdesk · Swiftdesk'],
            [
                'supplier_name' => 'Multi Branch Restaurant supply 3 · Kofi Osei Swiftdesk · Swiftdesk',
                'lead_days' => 47,
                'preferred' => true,
                'contact_name' => 'Kofi Osei Swiftdesk',
                'contract_until' => '2026-12-20',
                'warehouse_name' => 'Kofi Osei Swiftdesk'
            ]
        );
        MultiBranchRestaurantSupply::query()->updateOrCreate(
            ['supplier_name' => 'Multi Branch Restaurant supply 4 · Ayo Boateng Swiftdesk · Swiftdesk'],
            [
                'supplier_name' => 'Multi Branch Restaurant supply 4 · Ayo Boateng Swiftdesk · Swiftdesk',
                'lead_days' => 52,
                'preferred' => false,
                'contact_name' => 'Ayo Boateng Swiftdesk',
                'contract_until' => '2026-12-21',
                'warehouse_name' => 'Ayo Boateng Swiftdesk'
            ]
        );
        MultiBranchRestaurantDiary::query()->updateOrCreate(
            ['entry_title' => 'Multi Branch Restaurant diary 1 · Imani Osei Swiftdesk · Swiftdesk'],
            [
                'entry_title' => 'Multi Branch Restaurant diary 1 · Imani Osei Swiftdesk · Swiftdesk',
                'closed_flag' => true,
                'entry_body' => 'Multi Branch Restaurant diary 1 · Imani Osei Swiftdesk · Swiftdesk is a restaurant row for Swiftdesk in Johannesburg, South Africa. The amount on this row is 2470.00 ZAR. It belongs on the Diary · Swiftdesk book and is not reused by another application.',
                'severity' => 'info',
                'minutes_spent' => 37,
                'public_flag' => true
            ]
        );
        MultiBranchRestaurantDiary::query()->updateOrCreate(
            ['entry_title' => 'Multi Branch Restaurant diary 2 · Thabo Boateng Swiftdesk · Swiftdesk'],
            [
                'entry_title' => 'Multi Branch Restaurant diary 2 · Thabo Boateng Swiftdesk · Swiftdesk',
                'closed_flag' => false,
                'entry_body' => 'Multi Branch Restaurant diary 2 · Thabo Boateng Swiftdesk · Swiftdesk is a restaurant row for Swiftdesk in Johannesburg, South Africa. The amount on this row is 2494.00 ZAR. It belongs on the Diary · Swiftdesk book and is not reused by another application.',
                'severity' => 'watch',
                'minutes_spent' => 42,
                'public_flag' => false
            ]
        );
        MultiBranchRestaurantDiary::query()->updateOrCreate(
            ['entry_title' => 'Multi Branch Restaurant diary 3 · Nia Osei Swiftdesk · Swiftdesk'],
            [
                'entry_title' => 'Multi Branch Restaurant diary 3 · Nia Osei Swiftdesk · Swiftdesk',
                'closed_flag' => true,
                'entry_body' => 'Multi Branch Restaurant diary 3 · Nia Osei Swiftdesk · Swiftdesk is a restaurant row for Swiftdesk in Johannesburg, South Africa. The amount on this row is 2518.00 ZAR. It belongs on the Diary · Swiftdesk book and is not reused by another application.',
                'severity' => 'act',
                'minutes_spent' => 47,
                'public_flag' => true
            ]
        );
        MultiBranchRestaurantDiary::query()->updateOrCreate(
            ['entry_title' => 'Multi Branch Restaurant diary 4 · Sefu Boateng Swiftdesk · Swiftdesk'],
            [
                'entry_title' => 'Multi Branch Restaurant diary 4 · Sefu Boateng Swiftdesk · Swiftdesk',
                'closed_flag' => false,
                'entry_body' => 'Multi Branch Restaurant diary 4 · Sefu Boateng Swiftdesk · Swiftdesk is a restaurant row for Swiftdesk in Johannesburg, South Africa. The amount on this row is 2542.00 ZAR. It belongs on the Diary · Swiftdesk book and is not reused by another application.',
                'severity' => 'stop',
                'minutes_spent' => 52,
                'public_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'multi-branch-restaurant-open'],
            [
                'title' => 'How Swiftdesk opens Multi Branch Restaurant',
                'excerpt' => 'Open Swiftdesk when the kitchen in Johannesburg needs Multi Branch Restaurant handled beside payroll, vendors, and the week\'s cash.',
                'body' => 'Swiftdesk in Johannesburg runs Multi Branch Restaurant from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'multi-branch-restaurant-monday'],
            [
                'title' => 'Multi Branch Restaurant Monday checklist',
                'category' => 'restaurant',
                'body' => 'Open Multi Branch Restaurant, then Money · Swiftdesk, then Diary · Swiftdesk. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
