<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SalonMarketingRecord;
use App\Models\SalonMarketingParty;
use App\Models\SalonMarketingCash;
use App\Models\SalonMarketingCrew;
use App\Models\SalonMarketingSupply;
use App\Models\SalonMarketingDiary;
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
                'name' => 'Boldloft Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+96600000716',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@salon-marketing.test'],
            [
                'name' => 'Omar Qureshi Boldloft',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+966000007161',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@salon-marketing.test'],
            [
                'name' => 'Layla Haddad Boldloft',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+966000007162',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Boldloft',
            'legal_name' => 'Boldloft Salon Marketing',
            'tagline' => 'Salon Marketing in Riyadh',
            'brand_color' => '#334155',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Saudi Arabia',
            'city' => 'Riyadh',
            'currency' => 'SAR',
            'address' => '816 King Fahd Road, Riyadh, Saudi Arabia',
            'timezone' => 'Asia/Riyadh',
            'locale' => 'ar_SA',
            'company_phone' => '+96600000716',
            'company_email' => 'hello@salon-marketing.test',
            'whatsapp' => '96600000716',
            'service_area' => 'Riyadh, Saudi Arabia',
            'tax_name' => 'VAT',
            'tax_rate' => '15',
            'invoice_prefix' => 'BOLD-0716',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                SalonMarketingRecord::query()->updateOrCreate(
            ['service_name' => 'Salon Marketing record 1 · Omar Qureshi Boldloft · Boldloft'],
            [
                'service_name' => 'Salon Marketing record 1 · Omar Qureshi Boldloft · Boldloft',
                'stylist_name' => 'Omar Qureshi Boldloft',
                'retail_added' => true,
                'priority_band' => 'low',
                'channel_name' => 'Omar Qureshi Boldloft',
                'condition_note' => 'Salon Marketing record 1 · Omar Qureshi Boldloft · Boldloft is a salon and wellness row for Boldloft in Riyadh, Saudi Arabia. The amount on this row is 4044.00 SAR. It belongs on the Salon Marketing book and is not reused by another application.'
            ]
        );
        SalonMarketingRecord::query()->updateOrCreate(
            ['service_name' => 'Salon Marketing record 2 · Layla Haddad Boldloft · Boldloft'],
            [
                'service_name' => 'Salon Marketing record 2 · Layla Haddad Boldloft · Boldloft',
                'stylist_name' => 'Layla Haddad Boldloft',
                'retail_added' => false,
                'priority_band' => 'normal',
                'channel_name' => 'Layla Haddad Boldloft',
                'condition_note' => 'Salon Marketing record 2 · Layla Haddad Boldloft · Boldloft is a salon and wellness row for Boldloft in Riyadh, Saudi Arabia. The amount on this row is 4068.00 SAR. It belongs on the Salon Marketing book and is not reused by another application.'
            ]
        );
        SalonMarketingRecord::query()->updateOrCreate(
            ['service_name' => 'Salon Marketing record 3 · Hassan Qureshi Boldloft · Boldloft'],
            [
                'service_name' => 'Salon Marketing record 3 · Hassan Qureshi Boldloft · Boldloft',
                'stylist_name' => 'Hassan Qureshi Boldloft',
                'retail_added' => true,
                'priority_band' => 'high',
                'channel_name' => 'Hassan Qureshi Boldloft',
                'condition_note' => 'Salon Marketing record 3 · Hassan Qureshi Boldloft · Boldloft is a salon and wellness row for Boldloft in Riyadh, Saudi Arabia. The amount on this row is 4092.00 SAR. It belongs on the Salon Marketing book and is not reused by another application.'
            ]
        );
        SalonMarketingRecord::query()->updateOrCreate(
            ['service_name' => 'Salon Marketing record 4 · Yara Haddad Boldloft · Boldloft'],
            [
                'service_name' => 'Salon Marketing record 4 · Yara Haddad Boldloft · Boldloft',
                'stylist_name' => 'Yara Haddad Boldloft',
                'retail_added' => false,
                'priority_band' => 'urgent',
                'channel_name' => 'Yara Haddad Boldloft',
                'condition_note' => 'Salon Marketing record 4 · Yara Haddad Boldloft · Boldloft is a salon and wellness row for Boldloft in Riyadh, Saudi Arabia. The amount on this row is 4116.00 SAR. It belongs on the Salon Marketing book and is not reused by another application.'
            ]
        );
        SalonMarketingParty::query()->updateOrCreate(
            ['account_name' => 'Salon Marketing party 1 · Karim Qureshi Boldloft · Boldloft'],
            [
                'account_name' => 'Salon Marketing party 1 · Karim Qureshi Boldloft · Boldloft',
                'contact_name' => 'Karim Qureshi Boldloft',
                'opened_on' => '2026-12-15',
                'quantity_count' => 88,
                'money_amount' => 4055.00,
                'window_end' => '2026-12-15 08:15:00'
            ]
        );
        SalonMarketingParty::query()->updateOrCreate(
            ['account_name' => 'Salon Marketing party 2 · Hiba Haddad Boldloft · Boldloft'],
            [
                'account_name' => 'Salon Marketing party 2 · Hiba Haddad Boldloft · Boldloft',
                'contact_name' => 'Hiba Haddad Boldloft',
                'opened_on' => '2026-12-16',
                'quantity_count' => 3,
                'money_amount' => 4079.00,
                'window_end' => '2026-12-16 09:15:00'
            ]
        );
        SalonMarketingParty::query()->updateOrCreate(
            ['account_name' => 'Salon Marketing party 3 · Samir Qureshi Boldloft · Boldloft'],
            [
                'account_name' => 'Salon Marketing party 3 · Samir Qureshi Boldloft · Boldloft',
                'contact_name' => 'Samir Qureshi Boldloft',
                'opened_on' => '2026-12-17',
                'quantity_count' => 8,
                'money_amount' => 4103.00,
                'window_end' => '2026-12-17 10:15:00'
            ]
        );
        SalonMarketingParty::query()->updateOrCreate(
            ['account_name' => 'Salon Marketing party 4 · Dina Haddad Boldloft · Boldloft'],
            [
                'account_name' => 'Salon Marketing party 4 · Dina Haddad Boldloft · Boldloft',
                'contact_name' => 'Dina Haddad Boldloft',
                'opened_on' => '2026-12-18',
                'quantity_count' => 13,
                'money_amount' => 4127.00,
                'window_end' => '2026-12-18 11:15:00'
            ]
        );
        SalonMarketingCash::query()->updateOrCreate(
            ['payer_name' => 'Salon Marketing cash 1 · Rashid Qureshi Boldloft · Boldloft'],
            [
                'payer_name' => 'Salon Marketing cash 1 · Rashid Qureshi Boldloft · Boldloft',
                'net_amount' => 4066.00,
                'paid_amount' => 4066.00,
                'receipt_sent' => true,
                'currency_code' => 'Riyadh Currency 1',
                'money_note' => 'Salon Marketing cash 1 · Rashid Qureshi Boldloft · Boldloft is a salon and wellness row for Boldloft in Riyadh, Saudi Arabia. The amount on this row is 4066.00 SAR. It belongs on the Money · Boldloft book and is not reused by another application.'
            ]
        );
        SalonMarketingCash::query()->updateOrCreate(
            ['payer_name' => 'Salon Marketing cash 2 · Salma Haddad Boldloft · Boldloft'],
            [
                'payer_name' => 'Salon Marketing cash 2 · Salma Haddad Boldloft · Boldloft',
                'net_amount' => 4090.00,
                'paid_amount' => 4090.00,
                'receipt_sent' => false,
                'currency_code' => 'Riyadh Currency 2',
                'money_note' => 'Salon Marketing cash 2 · Salma Haddad Boldloft · Boldloft is a salon and wellness row for Boldloft in Riyadh, Saudi Arabia. The amount on this row is 4090.00 SAR. It belongs on the Money · Boldloft book and is not reused by another application.'
            ]
        );
        SalonMarketingCash::query()->updateOrCreate(
            ['payer_name' => 'Salon Marketing cash 3 · Farid Qureshi Boldloft · Boldloft'],
            [
                'payer_name' => 'Salon Marketing cash 3 · Farid Qureshi Boldloft · Boldloft',
                'net_amount' => 4114.00,
                'paid_amount' => 4114.00,
                'receipt_sent' => true,
                'currency_code' => 'Riyadh Currency 3',
                'money_note' => 'Salon Marketing cash 3 · Farid Qureshi Boldloft · Boldloft is a salon and wellness row for Boldloft in Riyadh, Saudi Arabia. The amount on this row is 4114.00 SAR. It belongs on the Money · Boldloft book and is not reused by another application.'
            ]
        );
        SalonMarketingCash::query()->updateOrCreate(
            ['payer_name' => 'Salon Marketing cash 4 · Amira Haddad Boldloft · Boldloft'],
            [
                'payer_name' => 'Salon Marketing cash 4 · Amira Haddad Boldloft · Boldloft',
                'net_amount' => 4138.00,
                'paid_amount' => 4138.00,
                'receipt_sent' => false,
                'currency_code' => 'Riyadh Currency 4',
                'money_note' => 'Salon Marketing cash 4 · Amira Haddad Boldloft · Boldloft is a salon and wellness row for Boldloft in Riyadh, Saudi Arabia. The amount on this row is 4138.00 SAR. It belongs on the Money · Boldloft book and is not reused by another application.'
            ]
        );
        SalonMarketingCrew::query()->updateOrCreate(
            ['role_title' => 'Salon Marketing crew 1 · Omar Qureshi Boldloft · Boldloft'],
            [
                'role_title' => 'Salon Marketing crew 1 · Omar Qureshi Boldloft · Boldloft',
                'phone_no' => 'Riyadh Phone 1',
                'overtime_ok' => true,
                'badge_code' => 'Riyadh Badge 1',
                'emergency_name' => 'Omar Qureshi Boldloft',
                'language_name' => 'Omar Qureshi Boldloft'
            ]
        );
        SalonMarketingCrew::query()->updateOrCreate(
            ['role_title' => 'Salon Marketing crew 2 · Layla Haddad Boldloft · Boldloft'],
            [
                'role_title' => 'Salon Marketing crew 2 · Layla Haddad Boldloft · Boldloft',
                'phone_no' => 'Riyadh Phone 2',
                'overtime_ok' => false,
                'badge_code' => 'Riyadh Badge 2',
                'emergency_name' => 'Layla Haddad Boldloft',
                'language_name' => 'Layla Haddad Boldloft'
            ]
        );
        SalonMarketingCrew::query()->updateOrCreate(
            ['role_title' => 'Salon Marketing crew 3 · Hassan Qureshi Boldloft · Boldloft'],
            [
                'role_title' => 'Salon Marketing crew 3 · Hassan Qureshi Boldloft · Boldloft',
                'phone_no' => 'Riyadh Phone 3',
                'overtime_ok' => true,
                'badge_code' => 'Riyadh Badge 3',
                'emergency_name' => 'Hassan Qureshi Boldloft',
                'language_name' => 'Hassan Qureshi Boldloft'
            ]
        );
        SalonMarketingCrew::query()->updateOrCreate(
            ['role_title' => 'Salon Marketing crew 4 · Yara Haddad Boldloft · Boldloft'],
            [
                'role_title' => 'Salon Marketing crew 4 · Yara Haddad Boldloft · Boldloft',
                'phone_no' => 'Riyadh Phone 4',
                'overtime_ok' => false,
                'badge_code' => 'Riyadh Badge 4',
                'emergency_name' => 'Yara Haddad Boldloft',
                'language_name' => 'Yara Haddad Boldloft'
            ]
        );
        SalonMarketingSupply::query()->updateOrCreate(
            ['item_name' => 'Salon Marketing supply 1 · Karim Qureshi Boldloft · Boldloft'],
            [
                'item_name' => 'Salon Marketing supply 1 · Karim Qureshi Boldloft · Boldloft',
                'lead_days' => 88,
                'preferred' => true,
                'contract_until' => '2026-12-15',
                'supply_note' => 'Salon Marketing supply 1 · Karim Qureshi Boldloft · Boldloft is a salon and wellness row for Boldloft in Riyadh, Saudi Arabia. The amount on this row is 4088.00 SAR. It belongs on the Suppliers · Salon Marketing book and is not reused by another application.',
                'currency_code' => 'Riyadh Currency 1'
            ]
        );
        SalonMarketingSupply::query()->updateOrCreate(
            ['item_name' => 'Salon Marketing supply 2 · Hiba Haddad Boldloft · Boldloft'],
            [
                'item_name' => 'Salon Marketing supply 2 · Hiba Haddad Boldloft · Boldloft',
                'lead_days' => 3,
                'preferred' => false,
                'contract_until' => '2026-12-16',
                'supply_note' => 'Salon Marketing supply 2 · Hiba Haddad Boldloft · Boldloft is a salon and wellness row for Boldloft in Riyadh, Saudi Arabia. The amount on this row is 4112.00 SAR. It belongs on the Suppliers · Salon Marketing book and is not reused by another application.',
                'currency_code' => 'Riyadh Currency 2'
            ]
        );
        SalonMarketingSupply::query()->updateOrCreate(
            ['item_name' => 'Salon Marketing supply 3 · Samir Qureshi Boldloft · Boldloft'],
            [
                'item_name' => 'Salon Marketing supply 3 · Samir Qureshi Boldloft · Boldloft',
                'lead_days' => 8,
                'preferred' => true,
                'contract_until' => '2026-12-17',
                'supply_note' => 'Salon Marketing supply 3 · Samir Qureshi Boldloft · Boldloft is a salon and wellness row for Boldloft in Riyadh, Saudi Arabia. The amount on this row is 4136.00 SAR. It belongs on the Suppliers · Salon Marketing book and is not reused by another application.',
                'currency_code' => 'Riyadh Currency 3'
            ]
        );
        SalonMarketingSupply::query()->updateOrCreate(
            ['item_name' => 'Salon Marketing supply 4 · Dina Haddad Boldloft · Boldloft'],
            [
                'item_name' => 'Salon Marketing supply 4 · Dina Haddad Boldloft · Boldloft',
                'lead_days' => 13,
                'preferred' => false,
                'contract_until' => '2026-12-18',
                'supply_note' => 'Salon Marketing supply 4 · Dina Haddad Boldloft · Boldloft is a salon and wellness row for Boldloft in Riyadh, Saudi Arabia. The amount on this row is 4160.00 SAR. It belongs on the Suppliers · Salon Marketing book and is not reused by another application.',
                'currency_code' => 'Riyadh Currency 4'
            ]
        );
        SalonMarketingDiary::query()->updateOrCreate(
            ['next_step' => 'Salon Marketing diary 1 · Rashid Qureshi Boldloft · Boldloft'],
            [
                'next_step' => 'Salon Marketing diary 1 · Rashid Qureshi Boldloft · Boldloft',
                'happened_on' => '2026-12-15',
                'closed_flag' => true,
                'entry_body' => 'Salon Marketing diary 1 · Rashid Qureshi Boldloft · Boldloft is a salon and wellness row for Boldloft in Riyadh, Saudi Arabia. The amount on this row is 4099.00 SAR. It belongs on the Diary · Boldloft book and is not reused by another application.',
                'minutes_spent' => 88,
                'public_flag' => true
            ]
        );
        SalonMarketingDiary::query()->updateOrCreate(
            ['next_step' => 'Salon Marketing diary 2 · Salma Haddad Boldloft · Boldloft'],
            [
                'next_step' => 'Salon Marketing diary 2 · Salma Haddad Boldloft · Boldloft',
                'happened_on' => '2026-12-16',
                'closed_flag' => false,
                'entry_body' => 'Salon Marketing diary 2 · Salma Haddad Boldloft · Boldloft is a salon and wellness row for Boldloft in Riyadh, Saudi Arabia. The amount on this row is 4123.00 SAR. It belongs on the Diary · Boldloft book and is not reused by another application.',
                'minutes_spent' => 3,
                'public_flag' => false
            ]
        );
        SalonMarketingDiary::query()->updateOrCreate(
            ['next_step' => 'Salon Marketing diary 3 · Farid Qureshi Boldloft · Boldloft'],
            [
                'next_step' => 'Salon Marketing diary 3 · Farid Qureshi Boldloft · Boldloft',
                'happened_on' => '2026-12-17',
                'closed_flag' => true,
                'entry_body' => 'Salon Marketing diary 3 · Farid Qureshi Boldloft · Boldloft is a salon and wellness row for Boldloft in Riyadh, Saudi Arabia. The amount on this row is 4147.00 SAR. It belongs on the Diary · Boldloft book and is not reused by another application.',
                'minutes_spent' => 8,
                'public_flag' => true
            ]
        );
        SalonMarketingDiary::query()->updateOrCreate(
            ['next_step' => 'Salon Marketing diary 4 · Amira Haddad Boldloft · Boldloft'],
            [
                'next_step' => 'Salon Marketing diary 4 · Amira Haddad Boldloft · Boldloft',
                'happened_on' => '2026-12-18',
                'closed_flag' => false,
                'entry_body' => 'Salon Marketing diary 4 · Amira Haddad Boldloft · Boldloft is a salon and wellness row for Boldloft in Riyadh, Saudi Arabia. The amount on this row is 4171.00 SAR. It belongs on the Diary · Boldloft book and is not reused by another application.',
                'minutes_spent' => 13,
                'public_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'salon-marketing-open'],
            [
                'title' => 'How Boldloft opens Salon Marketing',
                'excerpt' => 'Salon Marketing at Boldloft is how a Riyadh salon opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Boldloft in Riyadh runs Salon Marketing from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'salon-marketing-monday'],
            [
                'title' => 'Salon Marketing Monday checklist',
                'category' => 'salon and wellness',
                'body' => 'Open Salon Marketing, then Money · Boldloft, then Diary · Boldloft. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
