<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\CustomerPortalAutoRecord;
use App\Models\CustomerPortalAutoParty;
use App\Models\CustomerPortalAutoCash;
use App\Models\CustomerPortalAutoCrew;
use App\Models\CustomerPortalAutoSupply;
use App\Models\CustomerPortalAutoDiary;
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
                'name' => 'Willowloft Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+4400000749',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@customer-portal-auto.test'],
            [
                'name' => 'Elena Costa Willowloft',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+44000007491',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@customer-portal-auto.test'],
            [
                'name' => 'Jonas Moreau Willowloft',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+44000007492',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Willowloft',
            'legal_name' => 'Willowloft Customer Portal Auto',
            'tagline' => 'Customer Portal Auto in London',
            'brand_color' => '#7c2d12',
            'logo_path' => 'brand/logo.svg',
            'country' => 'United Kingdom',
            'city' => 'London',
            'currency' => 'GBP',
            'address' => '849 High Street, London, United Kingdom',
            'timezone' => 'Europe/London',
            'locale' => 'en_GB',
            'company_phone' => '+4400000749',
            'company_email' => 'hello@customer-portal-auto.test',
            'whatsapp' => '4400000749',
            'service_area' => 'London, United Kingdom',
            'tax_name' => 'VAT',
            'tax_rate' => '20',
            'invoice_prefix' => 'WILL-0749',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                CustomerPortalAutoRecord::query()->updateOrCreate(
            ['job_card' => 'Customer Portal Auto record 1 · Elena Costa Willowloft · Willowloft'],
            [
                'job_card' => 'Customer Portal Auto record 1 · Elena Costa Willowloft · Willowloft',
                'plate_no' => 'London Plate 1',
                'due_on' => '2026-12-21',
                'channel_name' => 'Elena Costa Willowloft',
                'handler_name' => 'Elena Costa Willowloft',
                'external_ref' => 'London External reference 1'
            ]
        );
        CustomerPortalAutoRecord::query()->updateOrCreate(
            ['job_card' => 'Customer Portal Auto record 2 · Jonas Moreau Willowloft · Willowloft'],
            [
                'job_card' => 'Customer Portal Auto record 2 · Jonas Moreau Willowloft · Willowloft',
                'plate_no' => 'London Plate 2',
                'due_on' => '2026-12-22',
                'channel_name' => 'Jonas Moreau Willowloft',
                'handler_name' => 'Jonas Moreau Willowloft',
                'external_ref' => 'London External reference 2'
            ]
        );
        CustomerPortalAutoRecord::query()->updateOrCreate(
            ['job_card' => 'Customer Portal Auto record 3 · Ines Costa Willowloft · Willowloft'],
            [
                'job_card' => 'Customer Portal Auto record 3 · Ines Costa Willowloft · Willowloft',
                'plate_no' => 'London Plate 3',
                'due_on' => '2026-12-23',
                'channel_name' => 'Ines Costa Willowloft',
                'handler_name' => 'Ines Costa Willowloft',
                'external_ref' => 'London External reference 3'
            ]
        );
        CustomerPortalAutoRecord::query()->updateOrCreate(
            ['job_card' => 'Customer Portal Auto record 4 · Hugo Moreau Willowloft · Willowloft'],
            [
                'job_card' => 'Customer Portal Auto record 4 · Hugo Moreau Willowloft · Willowloft',
                'plate_no' => 'London Plate 4',
                'due_on' => '2026-12-24',
                'channel_name' => 'Hugo Moreau Willowloft',
                'handler_name' => 'Hugo Moreau Willowloft',
                'external_ref' => 'London External reference 4'
            ]
        );
        CustomerPortalAutoParty::query()->updateOrCreate(
            ['account_name' => 'Customer Portal Auto party 1 · Greta Costa Willowloft · Willowloft'],
            [
                'account_name' => 'Customer Portal Auto party 1 · Greta Costa Willowloft · Willowloft',
                'contact_name' => 'Greta Costa Willowloft',
                'due_on' => '2026-12-21',
                'quantity_count' => 31,
                'money_amount' => 4682.00,
                'tax_amount' => 4682.00
            ]
        );
        CustomerPortalAutoParty::query()->updateOrCreate(
            ['account_name' => 'Customer Portal Auto party 2 · Luca Moreau Willowloft · Willowloft'],
            [
                'account_name' => 'Customer Portal Auto party 2 · Luca Moreau Willowloft · Willowloft',
                'contact_name' => 'Luca Moreau Willowloft',
                'due_on' => '2026-12-22',
                'quantity_count' => 36,
                'money_amount' => 4706.00,
                'tax_amount' => 4706.00
            ]
        );
        CustomerPortalAutoParty::query()->updateOrCreate(
            ['account_name' => 'Customer Portal Auto party 3 · Freya Costa Willowloft · Willowloft'],
            [
                'account_name' => 'Customer Portal Auto party 3 · Freya Costa Willowloft · Willowloft',
                'contact_name' => 'Freya Costa Willowloft',
                'due_on' => '2026-12-23',
                'quantity_count' => 41,
                'money_amount' => 4730.00,
                'tax_amount' => 4730.00
            ]
        );
        CustomerPortalAutoParty::query()->updateOrCreate(
            ['account_name' => 'Customer Portal Auto party 4 · Mateo Moreau Willowloft · Willowloft'],
            [
                'account_name' => 'Customer Portal Auto party 4 · Mateo Moreau Willowloft · Willowloft',
                'contact_name' => 'Mateo Moreau Willowloft',
                'due_on' => '2026-12-24',
                'quantity_count' => 46,
                'money_amount' => 4754.00,
                'tax_amount' => 4754.00
            ]
        );
        CustomerPortalAutoCash::query()->updateOrCreate(
            ['payer_name' => 'Customer Portal Auto cash 1 · Clara Costa Willowloft · Willowloft'],
            [
                'payer_name' => 'Customer Portal Auto cash 1 · Clara Costa Willowloft · Willowloft',
                'money_state' => 'draft',
                'chase_on' => '2026-12-21',
                'receipt_sent' => true,
                'currency_code' => 'London Currency 1',
                'approved_flag' => true
            ]
        );
        CustomerPortalAutoCash::query()->updateOrCreate(
            ['payer_name' => 'Customer Portal Auto cash 2 · Soren Moreau Willowloft · Willowloft'],
            [
                'payer_name' => 'Customer Portal Auto cash 2 · Soren Moreau Willowloft · Willowloft',
                'money_state' => 'sent',
                'chase_on' => '2026-12-22',
                'receipt_sent' => false,
                'currency_code' => 'London Currency 2',
                'approved_flag' => false
            ]
        );
        CustomerPortalAutoCash::query()->updateOrCreate(
            ['payer_name' => 'Customer Portal Auto cash 3 · Petra Costa Willowloft · Willowloft'],
            [
                'payer_name' => 'Customer Portal Auto cash 3 · Petra Costa Willowloft · Willowloft',
                'money_state' => 'partial',
                'chase_on' => '2026-12-23',
                'receipt_sent' => true,
                'currency_code' => 'London Currency 3',
                'approved_flag' => true
            ]
        );
        CustomerPortalAutoCash::query()->updateOrCreate(
            ['payer_name' => 'Customer Portal Auto cash 4 · Nolan Moreau Willowloft · Willowloft'],
            [
                'payer_name' => 'Customer Portal Auto cash 4 · Nolan Moreau Willowloft · Willowloft',
                'money_state' => 'paid',
                'chase_on' => '2026-12-24',
                'receipt_sent' => false,
                'currency_code' => 'London Currency 4',
                'approved_flag' => false
            ]
        );
        CustomerPortalAutoCrew::query()->updateOrCreate(
            ['phone_no' => 'Customer Portal Auto crew 1 · Elena Costa Willowloft · Willowloft'],
            [
                'phone_no' => 'Customer Portal Auto crew 1 · Elena Costa Willowloft · Willowloft',
                'active_crew' => true,
                'review_on' => '2026-12-21',
                'crew_note' => 'Customer Portal Auto crew 1 · Elena Costa Willowloft · Willowloft is a automotive row for Willowloft in London, United Kingdom. The amount on this row is 4704.00 GBP. It belongs on the Crew · London book and is not reused by another application.',
                'shift_name' => 'open',
                'hourly_rate' => 4704.00
            ]
        );
        CustomerPortalAutoCrew::query()->updateOrCreate(
            ['phone_no' => 'Customer Portal Auto crew 2 · Jonas Moreau Willowloft · Willowloft'],
            [
                'phone_no' => 'Customer Portal Auto crew 2 · Jonas Moreau Willowloft · Willowloft',
                'active_crew' => false,
                'review_on' => '2026-12-22',
                'crew_note' => 'Customer Portal Auto crew 2 · Jonas Moreau Willowloft · Willowloft is a automotive row for Willowloft in London, United Kingdom. The amount on this row is 4728.00 GBP. It belongs on the Crew · London book and is not reused by another application.',
                'shift_name' => 'mid',
                'hourly_rate' => 4728.00
            ]
        );
        CustomerPortalAutoCrew::query()->updateOrCreate(
            ['phone_no' => 'Customer Portal Auto crew 3 · Ines Costa Willowloft · Willowloft'],
            [
                'phone_no' => 'Customer Portal Auto crew 3 · Ines Costa Willowloft · Willowloft',
                'active_crew' => true,
                'review_on' => '2026-12-23',
                'crew_note' => 'Customer Portal Auto crew 3 · Ines Costa Willowloft · Willowloft is a automotive row for Willowloft in London, United Kingdom. The amount on this row is 4752.00 GBP. It belongs on the Crew · London book and is not reused by another application.',
                'shift_name' => 'close',
                'hourly_rate' => 4752.00
            ]
        );
        CustomerPortalAutoCrew::query()->updateOrCreate(
            ['phone_no' => 'Customer Portal Auto crew 4 · Hugo Moreau Willowloft · Willowloft'],
            [
                'phone_no' => 'Customer Portal Auto crew 4 · Hugo Moreau Willowloft · Willowloft',
                'active_crew' => false,
                'review_on' => '2026-12-24',
                'crew_note' => 'Customer Portal Auto crew 4 · Hugo Moreau Willowloft · Willowloft is a automotive row for Willowloft in London, United Kingdom. The amount on this row is 4776.00 GBP. It belongs on the Crew · London book and is not reused by another application.',
                'shift_name' => 'night',
                'hourly_rate' => 4776.00
            ]
        );
        CustomerPortalAutoSupply::query()->updateOrCreate(
            ['sku_code' => 'Customer Portal Auto supply 1 · Greta Costa Willowloft · Willowloft'],
            [
                'sku_code' => 'Customer Portal Auto supply 1 · Greta Costa Willowloft · Willowloft',
                'pack_qty' => 31,
                'lead_days' => 31,
                'preferred' => true,
                'supply_note' => 'Customer Portal Auto supply 1 · Greta Costa Willowloft · Willowloft is a automotive row for Willowloft in London, United Kingdom. The amount on this row is 4715.00 GBP. It belongs on the Suppliers · Customer Portal Auto book and is not reused by another application.',
                'currency_code' => 'London Currency 1'
            ]
        );
        CustomerPortalAutoSupply::query()->updateOrCreate(
            ['sku_code' => 'Customer Portal Auto supply 2 · Luca Moreau Willowloft · Willowloft'],
            [
                'sku_code' => 'Customer Portal Auto supply 2 · Luca Moreau Willowloft · Willowloft',
                'pack_qty' => 36,
                'lead_days' => 36,
                'preferred' => false,
                'supply_note' => 'Customer Portal Auto supply 2 · Luca Moreau Willowloft · Willowloft is a automotive row for Willowloft in London, United Kingdom. The amount on this row is 4739.00 GBP. It belongs on the Suppliers · Customer Portal Auto book and is not reused by another application.',
                'currency_code' => 'London Currency 2'
            ]
        );
        CustomerPortalAutoSupply::query()->updateOrCreate(
            ['sku_code' => 'Customer Portal Auto supply 3 · Freya Costa Willowloft · Willowloft'],
            [
                'sku_code' => 'Customer Portal Auto supply 3 · Freya Costa Willowloft · Willowloft',
                'pack_qty' => 41,
                'lead_days' => 41,
                'preferred' => true,
                'supply_note' => 'Customer Portal Auto supply 3 · Freya Costa Willowloft · Willowloft is a automotive row for Willowloft in London, United Kingdom. The amount on this row is 4763.00 GBP. It belongs on the Suppliers · Customer Portal Auto book and is not reused by another application.',
                'currency_code' => 'London Currency 3'
            ]
        );
        CustomerPortalAutoSupply::query()->updateOrCreate(
            ['sku_code' => 'Customer Portal Auto supply 4 · Mateo Moreau Willowloft · Willowloft'],
            [
                'sku_code' => 'Customer Portal Auto supply 4 · Mateo Moreau Willowloft · Willowloft',
                'pack_qty' => 46,
                'lead_days' => 46,
                'preferred' => false,
                'supply_note' => 'Customer Portal Auto supply 4 · Mateo Moreau Willowloft · Willowloft is a automotive row for Willowloft in London, United Kingdom. The amount on this row is 4787.00 GBP. It belongs on the Suppliers · Customer Portal Auto book and is not reused by another application.',
                'currency_code' => 'London Currency 4'
            ]
        );
        CustomerPortalAutoDiary::query()->updateOrCreate(
            ['owner_name' => 'Customer Portal Auto diary 1 · Clara Costa Willowloft · Willowloft'],
            [
                'owner_name' => 'Customer Portal Auto diary 1 · Clara Costa Willowloft · Willowloft',
                'closed_flag' => true,
                'attachment_ref' => 'London File reference 1',
                'next_step' => 'London Next step 1',
                'diary_note' => 'Customer Portal Auto diary 1 · Clara Costa Willowloft · Willowloft is a automotive row for Willowloft in London, United Kingdom. The amount on this row is 4726.00 GBP. It belongs on the Diary · Willowloft book and is not reused by another application.',
                'happened_at' => '2026-12-21 08:15:00'
            ]
        );
        CustomerPortalAutoDiary::query()->updateOrCreate(
            ['owner_name' => 'Customer Portal Auto diary 2 · Soren Moreau Willowloft · Willowloft'],
            [
                'owner_name' => 'Customer Portal Auto diary 2 · Soren Moreau Willowloft · Willowloft',
                'closed_flag' => false,
                'attachment_ref' => 'London File reference 2',
                'next_step' => 'London Next step 2',
                'diary_note' => 'Customer Portal Auto diary 2 · Soren Moreau Willowloft · Willowloft is a automotive row for Willowloft in London, United Kingdom. The amount on this row is 4750.00 GBP. It belongs on the Diary · Willowloft book and is not reused by another application.',
                'happened_at' => '2026-12-22 09:15:00'
            ]
        );
        CustomerPortalAutoDiary::query()->updateOrCreate(
            ['owner_name' => 'Customer Portal Auto diary 3 · Petra Costa Willowloft · Willowloft'],
            [
                'owner_name' => 'Customer Portal Auto diary 3 · Petra Costa Willowloft · Willowloft',
                'closed_flag' => true,
                'attachment_ref' => 'London File reference 3',
                'next_step' => 'London Next step 3',
                'diary_note' => 'Customer Portal Auto diary 3 · Petra Costa Willowloft · Willowloft is a automotive row for Willowloft in London, United Kingdom. The amount on this row is 4774.00 GBP. It belongs on the Diary · Willowloft book and is not reused by another application.',
                'happened_at' => '2026-12-23 10:15:00'
            ]
        );
        CustomerPortalAutoDiary::query()->updateOrCreate(
            ['owner_name' => 'Customer Portal Auto diary 4 · Nolan Moreau Willowloft · Willowloft'],
            [
                'owner_name' => 'Customer Portal Auto diary 4 · Nolan Moreau Willowloft · Willowloft',
                'closed_flag' => false,
                'attachment_ref' => 'London File reference 4',
                'next_step' => 'London Next step 4',
                'diary_note' => 'Customer Portal Auto diary 4 · Nolan Moreau Willowloft · Willowloft is a automotive row for Willowloft in London, United Kingdom. The amount on this row is 4798.00 GBP. It belongs on the Diary · Willowloft book and is not reused by another application.',
                'happened_at' => '2026-12-24 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'customer-portal-auto-open'],
            [
                'title' => 'How Willowloft opens Customer Portal Auto',
                'excerpt' => 'Open Willowloft when the garage in London needs Customer Portal Auto handled beside payroll, vendors, and the week\'s cash.',
                'body' => 'Willowloft in London runs Customer Portal Auto from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'customer-portal-auto-monday'],
            [
                'title' => 'Customer Portal Auto Monday checklist',
                'category' => 'automotive',
                'body' => 'Open Customer Portal Auto, then Money · Willowloft, then Diary · Willowloft. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
