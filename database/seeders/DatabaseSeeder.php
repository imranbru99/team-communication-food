<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\TeamCommunicationFoodRecord;
use App\Models\TeamCommunicationFoodParty;
use App\Models\TeamCommunicationFoodCash;
use App\Models\TeamCommunicationFoodCrew;
use App\Models\TeamCommunicationFoodSupply;
use App\Models\TeamCommunicationFoodDiary;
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
                'name' => 'Umberdesk Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5500000147',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@team-communication-food.test'],
            [
                'name' => 'Mateo Almeida Umberdesk',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+55000001471',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@team-communication-food.test'],
            [
                'name' => 'Sofia Costa Umberdesk',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+55000001472',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Umberdesk',
            'legal_name' => 'Umberdesk Team Communication Food',
            'tagline' => 'Team Communication Food in Sao Paulo',
            'brand_color' => '#9a3412',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Brazil',
            'city' => 'Sao Paulo',
            'currency' => 'BRL',
            'address' => '247 Avenida Paulista, Sao Paulo, Brazil',
            'timezone' => 'America/Sao_Paulo',
            'locale' => 'pt_BR',
            'company_phone' => '+5500000147',
            'company_email' => 'hello@team-communication-food.test',
            'whatsapp' => '5500000147',
            'service_area' => 'Sao Paulo, Brazil',
            'tax_name' => 'ICMS',
            'tax_rate' => '18',
            'invoice_prefix' => 'UMBE-0147',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                TeamCommunicationFoodRecord::query()->updateOrCreate(
            ['ticket_no' => 'Team Communication Food record 1 · Mateo Almeida Umberdesk · Umberdesk'],
            [
                'ticket_no' => 'Team Communication Food record 1 · Mateo Almeida Umberdesk · Umberdesk',
                'table_code' => 'Sao Paulo Table 1',
                'course_name' => 'Mateo Almeida Umberdesk',
                'bill_total' => 2833.00,
                'quantity_count' => 59,
                'external_ref' => 'Sao Paulo External reference 1'
            ]
        );
        TeamCommunicationFoodRecord::query()->updateOrCreate(
            ['ticket_no' => 'Team Communication Food record 2 · Sofia Costa Umberdesk · Umberdesk'],
            [
                'ticket_no' => 'Team Communication Food record 2 · Sofia Costa Umberdesk · Umberdesk',
                'table_code' => 'Sao Paulo Table 2',
                'course_name' => 'Sofia Costa Umberdesk',
                'bill_total' => 2857.00,
                'quantity_count' => 64,
                'external_ref' => 'Sao Paulo External reference 2'
            ]
        );
        TeamCommunicationFoodRecord::query()->updateOrCreate(
            ['ticket_no' => 'Team Communication Food record 3 · Camila Almeida Umberdesk · Umberdesk'],
            [
                'ticket_no' => 'Team Communication Food record 3 · Camila Almeida Umberdesk · Umberdesk',
                'table_code' => 'Sao Paulo Table 3',
                'course_name' => 'Camila Almeida Umberdesk',
                'bill_total' => 2881.00,
                'quantity_count' => 69,
                'external_ref' => 'Sao Paulo External reference 3'
            ]
        );
        TeamCommunicationFoodRecord::query()->updateOrCreate(
            ['ticket_no' => 'Team Communication Food record 4 · Andre Costa Umberdesk · Umberdesk'],
            [
                'ticket_no' => 'Team Communication Food record 4 · Andre Costa Umberdesk · Umberdesk',
                'table_code' => 'Sao Paulo Table 4',
                'course_name' => 'Andre Costa Umberdesk',
                'bill_total' => 2905.00,
                'quantity_count' => 74,
                'external_ref' => 'Sao Paulo External reference 4'
            ]
        );
        TeamCommunicationFoodParty::query()->updateOrCreate(
            ['guest_name' => 'Team Communication Food party 1 · Lucia Almeida Umberdesk · Umberdesk'],
            [
                'guest_name' => 'Team Communication Food party 1 · Lucia Almeida Umberdesk · Umberdesk',
                'favourite_dish' => 'Sao Paulo Favourite dish 1',
                'cover_count' => 59,
                'contact_name' => 'Lucia Almeida Umberdesk',
                'since_on' => '2026-12-13',
                'money_amount' => 2844.00
            ]
        );
        TeamCommunicationFoodParty::query()->updateOrCreate(
            ['guest_name' => 'Team Communication Food party 2 · Diego Costa Umberdesk · Umberdesk'],
            [
                'guest_name' => 'Team Communication Food party 2 · Diego Costa Umberdesk · Umberdesk',
                'favourite_dish' => 'Sao Paulo Favourite dish 2',
                'cover_count' => 64,
                'contact_name' => 'Diego Costa Umberdesk',
                'since_on' => '2026-12-14',
                'money_amount' => 2868.00
            ]
        );
        TeamCommunicationFoodParty::query()->updateOrCreate(
            ['guest_name' => 'Team Communication Food party 3 · Valentina Almeida Umberdesk · Umberdesk'],
            [
                'guest_name' => 'Team Communication Food party 3 · Valentina Almeida Umberdesk · Umberdesk',
                'favourite_dish' => 'Sao Paulo Favourite dish 3',
                'cover_count' => 69,
                'contact_name' => 'Valentina Almeida Umberdesk',
                'since_on' => '2026-12-15',
                'money_amount' => 2892.00
            ]
        );
        TeamCommunicationFoodParty::query()->updateOrCreate(
            ['guest_name' => 'Team Communication Food party 4 · Noah Costa Umberdesk · Umberdesk'],
            [
                'guest_name' => 'Team Communication Food party 4 · Noah Costa Umberdesk · Umberdesk',
                'favourite_dish' => 'Sao Paulo Favourite dish 4',
                'cover_count' => 74,
                'contact_name' => 'Noah Costa Umberdesk',
                'since_on' => '2026-12-16',
                'money_amount' => 2916.00
            ]
        );
        TeamCommunicationFoodCash::query()->updateOrCreate(
            ['money_title' => 'Team Communication Food cash 1 · Isabella Almeida Umberdesk · Umberdesk'],
            [
                'money_title' => 'Team Communication Food cash 1 · Isabella Almeida Umberdesk · Umberdesk',
                'tax_amount' => 2855.00,
                'chase_on' => '2026-12-13',
                'currency_code' => 'Sao Paulo Currency 1',
                'approved_flag' => true,
                'money_note' => 'Team Communication Food cash 1 · Isabella Almeida Umberdesk · Umberdesk is a restaurant row for Umberdesk in Sao Paulo, Brazil. The amount on this row is 2855.00 BRL. It belongs on the Money · Umberdesk book and is not reused by another application.'
            ]
        );
        TeamCommunicationFoodCash::query()->updateOrCreate(
            ['money_title' => 'Team Communication Food cash 2 · Leo Costa Umberdesk · Umberdesk'],
            [
                'money_title' => 'Team Communication Food cash 2 · Leo Costa Umberdesk · Umberdesk',
                'tax_amount' => 2879.00,
                'chase_on' => '2026-12-14',
                'currency_code' => 'Sao Paulo Currency 2',
                'approved_flag' => false,
                'money_note' => 'Team Communication Food cash 2 · Leo Costa Umberdesk · Umberdesk is a restaurant row for Umberdesk in Sao Paulo, Brazil. The amount on this row is 2879.00 BRL. It belongs on the Money · Umberdesk book and is not reused by another application.'
            ]
        );
        TeamCommunicationFoodCash::query()->updateOrCreate(
            ['money_title' => 'Team Communication Food cash 3 · Maya Almeida Umberdesk · Umberdesk'],
            [
                'money_title' => 'Team Communication Food cash 3 · Maya Almeida Umberdesk · Umberdesk',
                'tax_amount' => 2903.00,
                'chase_on' => '2026-12-15',
                'currency_code' => 'Sao Paulo Currency 3',
                'approved_flag' => true,
                'money_note' => 'Team Communication Food cash 3 · Maya Almeida Umberdesk · Umberdesk is a restaurant row for Umberdesk in Sao Paulo, Brazil. The amount on this row is 2903.00 BRL. It belongs on the Money · Umberdesk book and is not reused by another application.'
            ]
        );
        TeamCommunicationFoodCash::query()->updateOrCreate(
            ['money_title' => 'Team Communication Food cash 4 · Owen Costa Umberdesk · Umberdesk'],
            [
                'money_title' => 'Team Communication Food cash 4 · Owen Costa Umberdesk · Umberdesk',
                'tax_amount' => 2927.00,
                'chase_on' => '2026-12-16',
                'currency_code' => 'Sao Paulo Currency 4',
                'approved_flag' => false,
                'money_note' => 'Team Communication Food cash 4 · Owen Costa Umberdesk · Umberdesk is a restaurant row for Umberdesk in Sao Paulo, Brazil. The amount on this row is 2927.00 BRL. It belongs on the Money · Umberdesk book and is not reused by another application.'
            ]
        );
        TeamCommunicationFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'Team Communication Food crew 1 · Mateo Almeida Umberdesk · Umberdesk'],
            [
                'crew_name' => 'Team Communication Food crew 1 · Mateo Almeida Umberdesk · Umberdesk',
                'hours_week' => 59,
                'overtime_ok' => true,
                'crew_note' => 'Team Communication Food crew 1 · Mateo Almeida Umberdesk · Umberdesk is a restaurant row for Umberdesk in Sao Paulo, Brazil. The amount on this row is 2866.00 BRL. It belongs on the Crew · Sao Paulo book and is not reused by another application.',
                'emergency_name' => 'Mateo Almeida Umberdesk',
                'language_name' => 'Mateo Almeida Umberdesk'
            ]
        );
        TeamCommunicationFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'Team Communication Food crew 2 · Sofia Costa Umberdesk · Umberdesk'],
            [
                'crew_name' => 'Team Communication Food crew 2 · Sofia Costa Umberdesk · Umberdesk',
                'hours_week' => 64,
                'overtime_ok' => false,
                'crew_note' => 'Team Communication Food crew 2 · Sofia Costa Umberdesk · Umberdesk is a restaurant row for Umberdesk in Sao Paulo, Brazil. The amount on this row is 2890.00 BRL. It belongs on the Crew · Sao Paulo book and is not reused by another application.',
                'emergency_name' => 'Sofia Costa Umberdesk',
                'language_name' => 'Sofia Costa Umberdesk'
            ]
        );
        TeamCommunicationFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'Team Communication Food crew 3 · Camila Almeida Umberdesk · Umberdesk'],
            [
                'crew_name' => 'Team Communication Food crew 3 · Camila Almeida Umberdesk · Umberdesk',
                'hours_week' => 69,
                'overtime_ok' => true,
                'crew_note' => 'Team Communication Food crew 3 · Camila Almeida Umberdesk · Umberdesk is a restaurant row for Umberdesk in Sao Paulo, Brazil. The amount on this row is 2914.00 BRL. It belongs on the Crew · Sao Paulo book and is not reused by another application.',
                'emergency_name' => 'Camila Almeida Umberdesk',
                'language_name' => 'Camila Almeida Umberdesk'
            ]
        );
        TeamCommunicationFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'Team Communication Food crew 4 · Andre Costa Umberdesk · Umberdesk'],
            [
                'crew_name' => 'Team Communication Food crew 4 · Andre Costa Umberdesk · Umberdesk',
                'hours_week' => 74,
                'overtime_ok' => false,
                'crew_note' => 'Team Communication Food crew 4 · Andre Costa Umberdesk · Umberdesk is a restaurant row for Umberdesk in Sao Paulo, Brazil. The amount on this row is 2938.00 BRL. It belongs on the Crew · Sao Paulo book and is not reused by another application.',
                'emergency_name' => 'Andre Costa Umberdesk',
                'language_name' => 'Andre Costa Umberdesk'
            ]
        );
        TeamCommunicationFoodSupply::query()->updateOrCreate(
            ['item_name' => 'Team Communication Food supply 1 · Lucia Almeida Umberdesk · Umberdesk'],
            [
                'item_name' => 'Team Communication Food supply 1 · Lucia Almeida Umberdesk · Umberdesk',
                'sku_code' => 'Sao Paulo Supplier SKU 1',
                'pack_qty' => 59,
                'last_cost' => 2877.00,
                'lead_days' => 59,
                'min_order' => 59
            ]
        );
        TeamCommunicationFoodSupply::query()->updateOrCreate(
            ['item_name' => 'Team Communication Food supply 2 · Diego Costa Umberdesk · Umberdesk'],
            [
                'item_name' => 'Team Communication Food supply 2 · Diego Costa Umberdesk · Umberdesk',
                'sku_code' => 'Sao Paulo Supplier SKU 2',
                'pack_qty' => 64,
                'last_cost' => 2901.00,
                'lead_days' => 64,
                'min_order' => 64
            ]
        );
        TeamCommunicationFoodSupply::query()->updateOrCreate(
            ['item_name' => 'Team Communication Food supply 3 · Valentina Almeida Umberdesk · Umberdesk'],
            [
                'item_name' => 'Team Communication Food supply 3 · Valentina Almeida Umberdesk · Umberdesk',
                'sku_code' => 'Sao Paulo Supplier SKU 3',
                'pack_qty' => 69,
                'last_cost' => 2925.00,
                'lead_days' => 69,
                'min_order' => 69
            ]
        );
        TeamCommunicationFoodSupply::query()->updateOrCreate(
            ['item_name' => 'Team Communication Food supply 4 · Noah Costa Umberdesk · Umberdesk'],
            [
                'item_name' => 'Team Communication Food supply 4 · Noah Costa Umberdesk · Umberdesk',
                'sku_code' => 'Sao Paulo Supplier SKU 4',
                'pack_qty' => 74,
                'last_cost' => 2949.00,
                'lead_days' => 74,
                'min_order' => 74
            ]
        );
        TeamCommunicationFoodDiary::query()->updateOrCreate(
            ['owner_name' => 'Team Communication Food diary 1 · Isabella Almeida Umberdesk · Umberdesk'],
            [
                'owner_name' => 'Team Communication Food diary 1 · Isabella Almeida Umberdesk · Umberdesk',
                'closed_flag' => true,
                'public_flag' => true,
                'diary_note' => 'Team Communication Food diary 1 · Isabella Almeida Umberdesk · Umberdesk is a restaurant row for Umberdesk in Sao Paulo, Brazil. The amount on this row is 2888.00 BRL. It belongs on the Diary · Umberdesk book and is not reused by another application.',
                'happened_on' => '2026-12-13',
                'happened_at' => '2026-12-13 08:15:00'
            ]
        );
        TeamCommunicationFoodDiary::query()->updateOrCreate(
            ['owner_name' => 'Team Communication Food diary 2 · Leo Costa Umberdesk · Umberdesk'],
            [
                'owner_name' => 'Team Communication Food diary 2 · Leo Costa Umberdesk · Umberdesk',
                'closed_flag' => false,
                'public_flag' => false,
                'diary_note' => 'Team Communication Food diary 2 · Leo Costa Umberdesk · Umberdesk is a restaurant row for Umberdesk in Sao Paulo, Brazil. The amount on this row is 2912.00 BRL. It belongs on the Diary · Umberdesk book and is not reused by another application.',
                'happened_on' => '2026-12-14',
                'happened_at' => '2026-12-14 09:15:00'
            ]
        );
        TeamCommunicationFoodDiary::query()->updateOrCreate(
            ['owner_name' => 'Team Communication Food diary 3 · Maya Almeida Umberdesk · Umberdesk'],
            [
                'owner_name' => 'Team Communication Food diary 3 · Maya Almeida Umberdesk · Umberdesk',
                'closed_flag' => true,
                'public_flag' => true,
                'diary_note' => 'Team Communication Food diary 3 · Maya Almeida Umberdesk · Umberdesk is a restaurant row for Umberdesk in Sao Paulo, Brazil. The amount on this row is 2936.00 BRL. It belongs on the Diary · Umberdesk book and is not reused by another application.',
                'happened_on' => '2026-12-15',
                'happened_at' => '2026-12-15 10:15:00'
            ]
        );
        TeamCommunicationFoodDiary::query()->updateOrCreate(
            ['owner_name' => 'Team Communication Food diary 4 · Owen Costa Umberdesk · Umberdesk'],
            [
                'owner_name' => 'Team Communication Food diary 4 · Owen Costa Umberdesk · Umberdesk',
                'closed_flag' => false,
                'public_flag' => false,
                'diary_note' => 'Team Communication Food diary 4 · Owen Costa Umberdesk · Umberdesk is a restaurant row for Umberdesk in Sao Paulo, Brazil. The amount on this row is 2960.00 BRL. It belongs on the Diary · Umberdesk book and is not reused by another application.',
                'happened_on' => '2026-12-16',
                'happened_at' => '2026-12-16 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'team-communication-food-open'],
            [
                'title' => 'How Umberdesk opens Team Communication Food',
                'excerpt' => 'Umberdesk keeps Team Communication Food on one screen so a restaurant team in Sao Paulo can see jobs, stock, and cash together.',
                'body' => 'Umberdesk in Sao Paulo runs Team Communication Food from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'team-communication-food-monday'],
            [
                'title' => 'Team Communication Food Monday checklist',
                'category' => 'restaurant',
                'body' => 'Open Team Communication Food, then Money · Umberdesk, then Diary · Umberdesk. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
