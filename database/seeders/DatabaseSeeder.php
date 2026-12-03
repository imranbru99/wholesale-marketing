<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\WholesaleMarketingRecord;
use App\Models\WholesaleMarketingParty;
use App\Models\WholesaleMarketingCash;
use App\Models\WholesaleMarketingCrew;
use App\Models\WholesaleMarketingSupply;
use App\Models\WholesaleMarketingDiary;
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
                'name' => 'Velvetdock Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+23300000814',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@wholesale-marketing.test'],
            [
                'name' => 'Amara Abebe Velvetdock',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+233000008141',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@wholesale-marketing.test'],
            [
                'name' => 'Chika Adebayo Velvetdock',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+233000008142',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Velvetdock',
            'legal_name' => 'Velvetdock Wholesale Marketing',
            'tagline' => 'Wholesale Marketing in Accra',
            'brand_color' => '#0e7490',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Ghana',
            'city' => 'Accra',
            'currency' => 'GHS',
            'address' => '914 Oxford Street, Accra, Ghana',
            'timezone' => 'Africa/Accra',
            'locale' => 'en_GH',
            'company_phone' => '+23300000814',
            'company_email' => 'hello@wholesale-marketing.test',
            'whatsapp' => '23300000814',
            'service_area' => 'Accra, Ghana',
            'tax_name' => 'VAT',
            'tax_rate' => '15',
            'invoice_prefix' => 'VELV-0814',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                WholesaleMarketingRecord::query()->updateOrCreate(
            ['order_no' => 'Wholesale Marketing record 1 · Amara Abebe Velvetdock · Velvetdock'],
            [
                'order_no' => 'Wholesale Marketing record 1 · Amara Abebe Velvetdock · Velvetdock',
                'account_name' => 'Amara Abebe Velvetdock',
                'channel_name' => 'Amara Abebe Velvetdock',
                'handler_name' => 'Amara Abebe Velvetdock',
                'external_ref' => 'Accra External reference 1',
                'source_name' => 'Amara Abebe Velvetdock'
            ]
        );
        WholesaleMarketingRecord::query()->updateOrCreate(
            ['order_no' => 'Wholesale Marketing record 2 · Chika Adebayo Velvetdock · Velvetdock'],
            [
                'order_no' => 'Wholesale Marketing record 2 · Chika Adebayo Velvetdock · Velvetdock',
                'account_name' => 'Chika Adebayo Velvetdock',
                'channel_name' => 'Chika Adebayo Velvetdock',
                'handler_name' => 'Chika Adebayo Velvetdock',
                'external_ref' => 'Accra External reference 2',
                'source_name' => 'Chika Adebayo Velvetdock'
            ]
        );
        WholesaleMarketingRecord::query()->updateOrCreate(
            ['order_no' => 'Wholesale Marketing record 3 · Kwame Abebe Velvetdock · Velvetdock'],
            [
                'order_no' => 'Wholesale Marketing record 3 · Kwame Abebe Velvetdock · Velvetdock',
                'account_name' => 'Kwame Abebe Velvetdock',
                'channel_name' => 'Kwame Abebe Velvetdock',
                'handler_name' => 'Kwame Abebe Velvetdock',
                'external_ref' => 'Accra External reference 3',
                'source_name' => 'Kwame Abebe Velvetdock'
            ]
        );
        WholesaleMarketingRecord::query()->updateOrCreate(
            ['order_no' => 'Wholesale Marketing record 4 · Amina Adebayo Velvetdock · Velvetdock'],
            [
                'order_no' => 'Wholesale Marketing record 4 · Amina Adebayo Velvetdock · Velvetdock',
                'account_name' => 'Amina Adebayo Velvetdock',
                'channel_name' => 'Amina Adebayo Velvetdock',
                'handler_name' => 'Amina Adebayo Velvetdock',
                'external_ref' => 'Accra External reference 4',
                'source_name' => 'Amina Adebayo Velvetdock'
            ]
        );
        WholesaleMarketingParty::query()->updateOrCreate(
            ['account_name' => 'Wholesale Marketing party 1 · Jelani Abebe Velvetdock · Velvetdock'],
            [
                'account_name' => 'Wholesale Marketing party 1 · Jelani Abebe Velvetdock · Velvetdock',
                'contact_name' => 'Jelani Abebe Velvetdock',
                'location_name' => 'Jelani Abebe Velvetdock',
                'quantity_count' => 6,
                'money_amount' => 1117.00,
                'tax_amount' => 1117.00
            ]
        );
        WholesaleMarketingParty::query()->updateOrCreate(
            ['account_name' => 'Wholesale Marketing party 2 · Zuri Adebayo Velvetdock · Velvetdock'],
            [
                'account_name' => 'Wholesale Marketing party 2 · Zuri Adebayo Velvetdock · Velvetdock',
                'contact_name' => 'Zuri Adebayo Velvetdock',
                'location_name' => 'Zuri Adebayo Velvetdock',
                'quantity_count' => 11,
                'money_amount' => 1141.00,
                'tax_amount' => 1141.00
            ]
        );
        WholesaleMarketingParty::query()->updateOrCreate(
            ['account_name' => 'Wholesale Marketing party 3 · Kofi Abebe Velvetdock · Velvetdock'],
            [
                'account_name' => 'Wholesale Marketing party 3 · Kofi Abebe Velvetdock · Velvetdock',
                'contact_name' => 'Kofi Abebe Velvetdock',
                'location_name' => 'Kofi Abebe Velvetdock',
                'quantity_count' => 16,
                'money_amount' => 1165.00,
                'tax_amount' => 1165.00
            ]
        );
        WholesaleMarketingParty::query()->updateOrCreate(
            ['account_name' => 'Wholesale Marketing party 4 · Ayo Adebayo Velvetdock · Velvetdock'],
            [
                'account_name' => 'Wholesale Marketing party 4 · Ayo Adebayo Velvetdock · Velvetdock',
                'contact_name' => 'Ayo Adebayo Velvetdock',
                'location_name' => 'Ayo Adebayo Velvetdock',
                'quantity_count' => 21,
                'money_amount' => 1189.00,
                'tax_amount' => 1189.00
            ]
        );
        WholesaleMarketingCash::query()->updateOrCreate(
            ['reference_code' => 'Wholesale Marketing cash 1 · Imani Abebe Velvetdock · Velvetdock'],
            [
                'reference_code' => 'Wholesale Marketing cash 1 · Imani Abebe Velvetdock · Velvetdock',
                'approved_flag' => true,
                'money_note' => 'Wholesale Marketing cash 1 · Imani Abebe Velvetdock · Velvetdock is a wholesale row for Velvetdock in Accra, Ghana. The amount on this row is 1128.00 GHS. It belongs on the Money · Velvetdock book and is not reused by another application.',
                'issued_on' => '2026-12-05',
                'paid_amount' => 1128.00,
                'method_name' => 'cash'
            ]
        );
        WholesaleMarketingCash::query()->updateOrCreate(
            ['reference_code' => 'Wholesale Marketing cash 2 · Thabo Adebayo Velvetdock · Velvetdock'],
            [
                'reference_code' => 'Wholesale Marketing cash 2 · Thabo Adebayo Velvetdock · Velvetdock',
                'approved_flag' => false,
                'money_note' => 'Wholesale Marketing cash 2 · Thabo Adebayo Velvetdock · Velvetdock is a wholesale row for Velvetdock in Accra, Ghana. The amount on this row is 1152.00 GHS. It belongs on the Money · Velvetdock book and is not reused by another application.',
                'issued_on' => '2026-12-06',
                'paid_amount' => 1152.00,
                'method_name' => 'card'
            ]
        );
        WholesaleMarketingCash::query()->updateOrCreate(
            ['reference_code' => 'Wholesale Marketing cash 3 · Nia Abebe Velvetdock · Velvetdock'],
            [
                'reference_code' => 'Wholesale Marketing cash 3 · Nia Abebe Velvetdock · Velvetdock',
                'approved_flag' => true,
                'money_note' => 'Wholesale Marketing cash 3 · Nia Abebe Velvetdock · Velvetdock is a wholesale row for Velvetdock in Accra, Ghana. The amount on this row is 1176.00 GHS. It belongs on the Money · Velvetdock book and is not reused by another application.',
                'issued_on' => '2026-12-07',
                'paid_amount' => 1176.00,
                'method_name' => 'transfer'
            ]
        );
        WholesaleMarketingCash::query()->updateOrCreate(
            ['reference_code' => 'Wholesale Marketing cash 4 · Sefu Adebayo Velvetdock · Velvetdock'],
            [
                'reference_code' => 'Wholesale Marketing cash 4 · Sefu Adebayo Velvetdock · Velvetdock',
                'approved_flag' => false,
                'money_note' => 'Wholesale Marketing cash 4 · Sefu Adebayo Velvetdock · Velvetdock is a wholesale row for Velvetdock in Accra, Ghana. The amount on this row is 1200.00 GHS. It belongs on the Money · Velvetdock book and is not reused by another application.',
                'issued_on' => '2026-12-08',
                'paid_amount' => 1200.00,
                'method_name' => 'credit'
            ]
        );
        WholesaleMarketingCrew::query()->updateOrCreate(
            ['skill_name' => 'Wholesale Marketing crew 1 · Amara Abebe Velvetdock · Velvetdock'],
            [
                'skill_name' => 'Wholesale Marketing crew 1 · Amara Abebe Velvetdock · Velvetdock',
                'review_on' => '2026-12-05',
                'badge_code' => 'Accra Badge 1',
                'emergency_name' => 'Amara Abebe Velvetdock',
                'shift_name' => 'open',
                'active_crew' => true
            ]
        );
        WholesaleMarketingCrew::query()->updateOrCreate(
            ['skill_name' => 'Wholesale Marketing crew 2 · Chika Adebayo Velvetdock · Velvetdock'],
            [
                'skill_name' => 'Wholesale Marketing crew 2 · Chika Adebayo Velvetdock · Velvetdock',
                'review_on' => '2026-12-06',
                'badge_code' => 'Accra Badge 2',
                'emergency_name' => 'Chika Adebayo Velvetdock',
                'shift_name' => 'mid',
                'active_crew' => false
            ]
        );
        WholesaleMarketingCrew::query()->updateOrCreate(
            ['skill_name' => 'Wholesale Marketing crew 3 · Kwame Abebe Velvetdock · Velvetdock'],
            [
                'skill_name' => 'Wholesale Marketing crew 3 · Kwame Abebe Velvetdock · Velvetdock',
                'review_on' => '2026-12-07',
                'badge_code' => 'Accra Badge 3',
                'emergency_name' => 'Kwame Abebe Velvetdock',
                'shift_name' => 'close',
                'active_crew' => true
            ]
        );
        WholesaleMarketingCrew::query()->updateOrCreate(
            ['skill_name' => 'Wholesale Marketing crew 4 · Amina Adebayo Velvetdock · Velvetdock'],
            [
                'skill_name' => 'Wholesale Marketing crew 4 · Amina Adebayo Velvetdock · Velvetdock',
                'review_on' => '2026-12-08',
                'badge_code' => 'Accra Badge 4',
                'emergency_name' => 'Amina Adebayo Velvetdock',
                'shift_name' => 'night',
                'active_crew' => false
            ]
        );
        WholesaleMarketingSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Wholesale Marketing supply 1 · Jelani Abebe Velvetdock · Velvetdock'],
            [
                'warehouse_name' => 'Wholesale Marketing supply 1 · Jelani Abebe Velvetdock · Velvetdock',
                'pack_qty' => 6,
                'last_cost' => 1150.00,
                'lead_days' => 6,
                'preferred' => true,
                'min_order' => 6
            ]
        );
        WholesaleMarketingSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Wholesale Marketing supply 2 · Zuri Adebayo Velvetdock · Velvetdock'],
            [
                'warehouse_name' => 'Wholesale Marketing supply 2 · Zuri Adebayo Velvetdock · Velvetdock',
                'pack_qty' => 11,
                'last_cost' => 1174.00,
                'lead_days' => 11,
                'preferred' => false,
                'min_order' => 11
            ]
        );
        WholesaleMarketingSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Wholesale Marketing supply 3 · Kofi Abebe Velvetdock · Velvetdock'],
            [
                'warehouse_name' => 'Wholesale Marketing supply 3 · Kofi Abebe Velvetdock · Velvetdock',
                'pack_qty' => 16,
                'last_cost' => 1198.00,
                'lead_days' => 16,
                'preferred' => true,
                'min_order' => 16
            ]
        );
        WholesaleMarketingSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Wholesale Marketing supply 4 · Ayo Adebayo Velvetdock · Velvetdock'],
            [
                'warehouse_name' => 'Wholesale Marketing supply 4 · Ayo Adebayo Velvetdock · Velvetdock',
                'pack_qty' => 21,
                'last_cost' => 1222.00,
                'lead_days' => 21,
                'preferred' => false,
                'min_order' => 21
            ]
        );
        WholesaleMarketingDiary::query()->updateOrCreate(
            ['owner_name' => 'Wholesale Marketing diary 1 · Imani Abebe Velvetdock · Velvetdock'],
            [
                'owner_name' => 'Wholesale Marketing diary 1 · Imani Abebe Velvetdock · Velvetdock',
                'location_name' => 'Imani Abebe Velvetdock',
                'closed_flag' => true,
                'witness_name' => 'Imani Abebe Velvetdock',
                'minutes_spent' => 6,
                'next_step' => 'Accra Next step 1'
            ]
        );
        WholesaleMarketingDiary::query()->updateOrCreate(
            ['owner_name' => 'Wholesale Marketing diary 2 · Thabo Adebayo Velvetdock · Velvetdock'],
            [
                'owner_name' => 'Wholesale Marketing diary 2 · Thabo Adebayo Velvetdock · Velvetdock',
                'location_name' => 'Thabo Adebayo Velvetdock',
                'closed_flag' => false,
                'witness_name' => 'Thabo Adebayo Velvetdock',
                'minutes_spent' => 11,
                'next_step' => 'Accra Next step 2'
            ]
        );
        WholesaleMarketingDiary::query()->updateOrCreate(
            ['owner_name' => 'Wholesale Marketing diary 3 · Nia Abebe Velvetdock · Velvetdock'],
            [
                'owner_name' => 'Wholesale Marketing diary 3 · Nia Abebe Velvetdock · Velvetdock',
                'location_name' => 'Nia Abebe Velvetdock',
                'closed_flag' => true,
                'witness_name' => 'Nia Abebe Velvetdock',
                'minutes_spent' => 16,
                'next_step' => 'Accra Next step 3'
            ]
        );
        WholesaleMarketingDiary::query()->updateOrCreate(
            ['owner_name' => 'Wholesale Marketing diary 4 · Sefu Adebayo Velvetdock · Velvetdock'],
            [
                'owner_name' => 'Wholesale Marketing diary 4 · Sefu Adebayo Velvetdock · Velvetdock',
                'location_name' => 'Sefu Adebayo Velvetdock',
                'closed_flag' => false,
                'witness_name' => 'Sefu Adebayo Velvetdock',
                'minutes_spent' => 21,
                'next_step' => 'Accra Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'wholesale-marketing-open'],
            [
                'title' => 'How Velvetdock opens Wholesale Marketing',
                'excerpt' => 'Accra is where Velvetdock put Wholesale Marketing. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Velvetdock in Accra runs Wholesale Marketing from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'wholesale-marketing-monday'],
            [
                'title' => 'Wholesale Marketing Monday checklist',
                'category' => 'wholesale',
                'body' => 'Open Wholesale Marketing, then Money · Velvetdock, then Diary · Velvetdock. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
