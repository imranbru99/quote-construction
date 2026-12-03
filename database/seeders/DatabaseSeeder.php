<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\QuoteConstructionRecord;
use App\Models\QuoteConstructionParty;
use App\Models\QuoteConstructionCash;
use App\Models\QuoteConstructionCrew;
use App\Models\QuoteConstructionSupply;
use App\Models\QuoteConstructionDiary;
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
                'name' => 'Pioneeryard Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6000000270',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@quote-construction.test'],
            [
                'name' => 'Hana Pham Pioneeryard',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+60000002701',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@quote-construction.test'],
            [
                'name' => 'Kenji Tan Pioneeryard',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+60000002702',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Pioneeryard',
            'legal_name' => 'Pioneeryard Quote Construction',
            'tagline' => 'Quote Construction in Penang',
            'brand_color' => '#1d4ed8',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Malaysia',
            'city' => 'Penang',
            'currency' => 'MYR',
            'address' => '370 George Town, Penang, Malaysia',
            'timezone' => 'Asia/Kuala_Lumpur',
            'locale' => 'en_MY',
            'company_phone' => '+6000000270',
            'company_email' => 'hello@quote-construction.test',
            'whatsapp' => '6000000270',
            'service_area' => 'Penang, Malaysia',
            'tax_name' => 'SST',
            'tax_rate' => '8',
            'invoice_prefix' => 'PION-0270',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                QuoteConstructionRecord::query()->updateOrCreate(
            ['quote_no' => 'Quote Construction record 1 · Hana Pham Pioneeryard · Pioneeryard'],
            [
                'quote_no' => 'Quote Construction record 1 · Hana Pham Pioneeryard · Pioneeryard',
                'prospect_name' => 'Hana Pham Pioneeryard',
                'valid_until' => '2026-12-01',
                'owner_name' => 'Hana Pham Pioneeryard',
                'quantity_count' => 2,
                'sequence_no' => 2
            ]
        );
        QuoteConstructionRecord::query()->updateOrCreate(
            ['quote_no' => 'Quote Construction record 2 · Kenji Tan Pioneeryard · Pioneeryard'],
            [
                'quote_no' => 'Quote Construction record 2 · Kenji Tan Pioneeryard · Pioneeryard',
                'prospect_name' => 'Kenji Tan Pioneeryard',
                'valid_until' => '2026-12-02',
                'owner_name' => 'Kenji Tan Pioneeryard',
                'quantity_count' => 7,
                'sequence_no' => 7
            ]
        );
        QuoteConstructionRecord::query()->updateOrCreate(
            ['quote_no' => 'Quote Construction record 3 · Mei Pham Pioneeryard · Pioneeryard'],
            [
                'quote_no' => 'Quote Construction record 3 · Mei Pham Pioneeryard · Pioneeryard',
                'prospect_name' => 'Mei Pham Pioneeryard',
                'valid_until' => '2026-12-03',
                'owner_name' => 'Mei Pham Pioneeryard',
                'quantity_count' => 12,
                'sequence_no' => 12
            ]
        );
        QuoteConstructionRecord::query()->updateOrCreate(
            ['quote_no' => 'Quote Construction record 4 · Sora Tan Pioneeryard · Pioneeryard'],
            [
                'quote_no' => 'Quote Construction record 4 · Sora Tan Pioneeryard · Pioneeryard',
                'prospect_name' => 'Sora Tan Pioneeryard',
                'valid_until' => '2026-12-04',
                'owner_name' => 'Sora Tan Pioneeryard',
                'quantity_count' => 17,
                'sequence_no' => 17
            ]
        );
        QuoteConstructionParty::query()->updateOrCreate(
            ['account_name' => 'Quote Construction party 1 · Minh Pham Pioneeryard · Pioneeryard'],
            [
                'account_name' => 'Quote Construction party 1 · Minh Pham Pioneeryard · Pioneeryard',
                'contact_name' => 'Minh Pham Pioneeryard',
                'open_balance' => 381.00,
                'credit_ok' => true,
                'money_amount' => 381.00,
                'approved_flag' => true
            ]
        );
        QuoteConstructionParty::query()->updateOrCreate(
            ['account_name' => 'Quote Construction party 2 · Aya Tan Pioneeryard · Pioneeryard'],
            [
                'account_name' => 'Quote Construction party 2 · Aya Tan Pioneeryard · Pioneeryard',
                'contact_name' => 'Aya Tan Pioneeryard',
                'open_balance' => 405.00,
                'credit_ok' => false,
                'money_amount' => 405.00,
                'approved_flag' => false
            ]
        );
        QuoteConstructionParty::query()->updateOrCreate(
            ['account_name' => 'Quote Construction party 3 · Wei Pham Pioneeryard · Pioneeryard'],
            [
                'account_name' => 'Quote Construction party 3 · Wei Pham Pioneeryard · Pioneeryard',
                'contact_name' => 'Wei Pham Pioneeryard',
                'open_balance' => 429.00,
                'credit_ok' => true,
                'money_amount' => 429.00,
                'approved_flag' => true
            ]
        );
        QuoteConstructionParty::query()->updateOrCreate(
            ['account_name' => 'Quote Construction party 4 · Haruto Tan Pioneeryard · Pioneeryard'],
            [
                'account_name' => 'Quote Construction party 4 · Haruto Tan Pioneeryard · Pioneeryard',
                'contact_name' => 'Haruto Tan Pioneeryard',
                'open_balance' => 453.00,
                'credit_ok' => false,
                'money_amount' => 453.00,
                'approved_flag' => false
            ]
        );
        QuoteConstructionCash::query()->updateOrCreate(
            ['payer_name' => 'Quote Construction cash 1 · Linh Pham Pioneeryard · Pioneeryard'],
            [
                'payer_name' => 'Quote Construction cash 1 · Linh Pham Pioneeryard · Pioneeryard',
                'paid_amount' => 392.00,
                'money_state' => 'draft',
                'receipt_sent' => true,
                'currency_code' => 'Penang Currency 1',
                'approved_flag' => true
            ]
        );
        QuoteConstructionCash::query()->updateOrCreate(
            ['payer_name' => 'Quote Construction cash 2 · Jiwoo Tan Pioneeryard · Pioneeryard'],
            [
                'payer_name' => 'Quote Construction cash 2 · Jiwoo Tan Pioneeryard · Pioneeryard',
                'paid_amount' => 416.00,
                'money_state' => 'sent',
                'receipt_sent' => false,
                'currency_code' => 'Penang Currency 2',
                'approved_flag' => false
            ]
        );
        QuoteConstructionCash::query()->updateOrCreate(
            ['payer_name' => 'Quote Construction cash 3 · An Pham Pioneeryard · Pioneeryard'],
            [
                'payer_name' => 'Quote Construction cash 3 · An Pham Pioneeryard · Pioneeryard',
                'paid_amount' => 440.00,
                'money_state' => 'partial',
                'receipt_sent' => true,
                'currency_code' => 'Penang Currency 3',
                'approved_flag' => true
            ]
        );
        QuoteConstructionCash::query()->updateOrCreate(
            ['payer_name' => 'Quote Construction cash 4 · Riku Tan Pioneeryard · Pioneeryard'],
            [
                'payer_name' => 'Quote Construction cash 4 · Riku Tan Pioneeryard · Pioneeryard',
                'paid_amount' => 464.00,
                'money_state' => 'paid',
                'receipt_sent' => false,
                'currency_code' => 'Penang Currency 4',
                'approved_flag' => false
            ]
        );
        QuoteConstructionCrew::query()->updateOrCreate(
            ['role_title' => 'Quote Construction crew 1 · Hana Pham Pioneeryard · Pioneeryard'],
            [
                'role_title' => 'Quote Construction crew 1 · Hana Pham Pioneeryard · Pioneeryard',
                'station_name' => 'Hana Pham Pioneeryard',
                'skill_name' => 'Hana Pham Pioneeryard',
                'badge_code' => 'Penang Badge 1',
                'crew_note' => 'Quote Construction crew 1 · Hana Pham Pioneeryard · Pioneeryard is a construction row for Pioneeryard in Penang, Malaysia. The amount on this row is 403.00 MYR. It belongs on the Crew · Penang book and is not reused by another application.',
                'language_name' => 'Hana Pham Pioneeryard'
            ]
        );
        QuoteConstructionCrew::query()->updateOrCreate(
            ['role_title' => 'Quote Construction crew 2 · Kenji Tan Pioneeryard · Pioneeryard'],
            [
                'role_title' => 'Quote Construction crew 2 · Kenji Tan Pioneeryard · Pioneeryard',
                'station_name' => 'Kenji Tan Pioneeryard',
                'skill_name' => 'Kenji Tan Pioneeryard',
                'badge_code' => 'Penang Badge 2',
                'crew_note' => 'Quote Construction crew 2 · Kenji Tan Pioneeryard · Pioneeryard is a construction row for Pioneeryard in Penang, Malaysia. The amount on this row is 427.00 MYR. It belongs on the Crew · Penang book and is not reused by another application.',
                'language_name' => 'Kenji Tan Pioneeryard'
            ]
        );
        QuoteConstructionCrew::query()->updateOrCreate(
            ['role_title' => 'Quote Construction crew 3 · Mei Pham Pioneeryard · Pioneeryard'],
            [
                'role_title' => 'Quote Construction crew 3 · Mei Pham Pioneeryard · Pioneeryard',
                'station_name' => 'Mei Pham Pioneeryard',
                'skill_name' => 'Mei Pham Pioneeryard',
                'badge_code' => 'Penang Badge 3',
                'crew_note' => 'Quote Construction crew 3 · Mei Pham Pioneeryard · Pioneeryard is a construction row for Pioneeryard in Penang, Malaysia. The amount on this row is 451.00 MYR. It belongs on the Crew · Penang book and is not reused by another application.',
                'language_name' => 'Mei Pham Pioneeryard'
            ]
        );
        QuoteConstructionCrew::query()->updateOrCreate(
            ['role_title' => 'Quote Construction crew 4 · Sora Tan Pioneeryard · Pioneeryard'],
            [
                'role_title' => 'Quote Construction crew 4 · Sora Tan Pioneeryard · Pioneeryard',
                'station_name' => 'Sora Tan Pioneeryard',
                'skill_name' => 'Sora Tan Pioneeryard',
                'badge_code' => 'Penang Badge 4',
                'crew_note' => 'Quote Construction crew 4 · Sora Tan Pioneeryard · Pioneeryard is a construction row for Pioneeryard in Penang, Malaysia. The amount on this row is 475.00 MYR. It belongs on the Crew · Penang book and is not reused by another application.',
                'language_name' => 'Sora Tan Pioneeryard'
            ]
        );
        QuoteConstructionSupply::query()->updateOrCreate(
            ['sku_code' => 'Quote Construction supply 1 · Minh Pham Pioneeryard · Pioneeryard'],
            [
                'sku_code' => 'Quote Construction supply 1 · Minh Pham Pioneeryard · Pioneeryard',
                'pack_qty' => 2,
                'last_cost' => 414.00,
                'preferred' => true,
                'min_order' => 2,
                'tax_number' => 'Penang Tax number 1'
            ]
        );
        QuoteConstructionSupply::query()->updateOrCreate(
            ['sku_code' => 'Quote Construction supply 2 · Aya Tan Pioneeryard · Pioneeryard'],
            [
                'sku_code' => 'Quote Construction supply 2 · Aya Tan Pioneeryard · Pioneeryard',
                'pack_qty' => 7,
                'last_cost' => 438.00,
                'preferred' => false,
                'min_order' => 7,
                'tax_number' => 'Penang Tax number 2'
            ]
        );
        QuoteConstructionSupply::query()->updateOrCreate(
            ['sku_code' => 'Quote Construction supply 3 · Wei Pham Pioneeryard · Pioneeryard'],
            [
                'sku_code' => 'Quote Construction supply 3 · Wei Pham Pioneeryard · Pioneeryard',
                'pack_qty' => 12,
                'last_cost' => 462.00,
                'preferred' => true,
                'min_order' => 12,
                'tax_number' => 'Penang Tax number 3'
            ]
        );
        QuoteConstructionSupply::query()->updateOrCreate(
            ['sku_code' => 'Quote Construction supply 4 · Haruto Tan Pioneeryard · Pioneeryard'],
            [
                'sku_code' => 'Quote Construction supply 4 · Haruto Tan Pioneeryard · Pioneeryard',
                'pack_qty' => 17,
                'last_cost' => 486.00,
                'preferred' => false,
                'min_order' => 17,
                'tax_number' => 'Penang Tax number 4'
            ]
        );
        QuoteConstructionDiary::query()->updateOrCreate(
            ['owner_name' => 'Quote Construction diary 1 · Linh Pham Pioneeryard · Pioneeryard'],
            [
                'owner_name' => 'Quote Construction diary 1 · Linh Pham Pioneeryard · Pioneeryard',
                'follow_up_on' => '2026-12-01',
                'entry_body' => 'Quote Construction diary 1 · Linh Pham Pioneeryard · Pioneeryard is a construction row for Pioneeryard in Penang, Malaysia. The amount on this row is 425.00 MYR. It belongs on the Diary · Pioneeryard book and is not reused by another application.',
                'cost_impact' => 425.00,
                'public_flag' => true,
                'happened_at' => '2026-12-01 08:15:00'
            ]
        );
        QuoteConstructionDiary::query()->updateOrCreate(
            ['owner_name' => 'Quote Construction diary 2 · Jiwoo Tan Pioneeryard · Pioneeryard'],
            [
                'owner_name' => 'Quote Construction diary 2 · Jiwoo Tan Pioneeryard · Pioneeryard',
                'follow_up_on' => '2026-12-02',
                'entry_body' => 'Quote Construction diary 2 · Jiwoo Tan Pioneeryard · Pioneeryard is a construction row for Pioneeryard in Penang, Malaysia. The amount on this row is 449.00 MYR. It belongs on the Diary · Pioneeryard book and is not reused by another application.',
                'cost_impact' => 449.00,
                'public_flag' => false,
                'happened_at' => '2026-12-02 09:15:00'
            ]
        );
        QuoteConstructionDiary::query()->updateOrCreate(
            ['owner_name' => 'Quote Construction diary 3 · An Pham Pioneeryard · Pioneeryard'],
            [
                'owner_name' => 'Quote Construction diary 3 · An Pham Pioneeryard · Pioneeryard',
                'follow_up_on' => '2026-12-03',
                'entry_body' => 'Quote Construction diary 3 · An Pham Pioneeryard · Pioneeryard is a construction row for Pioneeryard in Penang, Malaysia. The amount on this row is 473.00 MYR. It belongs on the Diary · Pioneeryard book and is not reused by another application.',
                'cost_impact' => 473.00,
                'public_flag' => true,
                'happened_at' => '2026-12-03 10:15:00'
            ]
        );
        QuoteConstructionDiary::query()->updateOrCreate(
            ['owner_name' => 'Quote Construction diary 4 · Riku Tan Pioneeryard · Pioneeryard'],
            [
                'owner_name' => 'Quote Construction diary 4 · Riku Tan Pioneeryard · Pioneeryard',
                'follow_up_on' => '2026-12-04',
                'entry_body' => 'Quote Construction diary 4 · Riku Tan Pioneeryard · Pioneeryard is a construction row for Pioneeryard in Penang, Malaysia. The amount on this row is 497.00 MYR. It belongs on the Diary · Pioneeryard book and is not reused by another application.',
                'cost_impact' => 497.00,
                'public_flag' => false,
                'happened_at' => '2026-12-04 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'quote-construction-open'],
            [
                'title' => 'How Pioneeryard opens Quote Construction',
                'excerpt' => 'Penang is where Pioneeryard put Quote Construction. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Pioneeryard in Penang runs Quote Construction from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'quote-construction-monday'],
            [
                'title' => 'Quote Construction Monday checklist',
                'category' => 'construction',
                'body' => 'Open Quote Construction, then Money · Pioneeryard, then Diary · Pioneeryard. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
