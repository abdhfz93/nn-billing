<?php

namespace Database\Seeders;

use App\Models\PriceItem;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Default admin user
        User::firstOrCreate(['email' => 'admin@nautilus.sg'], [
            'name'     => 'Admin',
            'password' => Hash::make('password'),
            'role'     => 'admin',
            'status'   => 'active',
        ]);

        User::firstOrCreate(['email' => 'billing@nautilus.sg'], [
            'name'     => 'Billing Team',
            'password' => Hash::make('password'),
            'role'     => 'billing',
            'status'   => 'active',
        ]);

        User::firstOrCreate(['email' => 'sales@nautilus.sg'], [
            'name'     => 'Sales Team',
            'password' => Hash::make('password'),
            'role'     => 'sales',
            'status'   => 'active',
        ]);

        // Seed sample price items
        $items = [
            ['code' => 'UCBIZ-1', 'name' => 'UC Biz 1 User', 'category' => 'UC', 'unit_price' => 25.00, 'unit' => 'user/month'],
            ['code' => 'UCBIZ-5', 'name' => 'UC Biz 5 Users', 'category' => 'UC', 'unit_price' => 110.00, 'unit' => 'month'],
            ['code' => 'DID-SG', 'name' => 'DID Number (SG)', 'category' => 'DID', 'unit_price' => 5.00, 'unit' => 'number/month'],
            ['code' => 'DID-MY', 'name' => 'DID Number (MY)', 'category' => 'DID', 'unit_price' => 8.00, 'unit' => 'number/month'],
            ['code' => 'SIP-TRUNK', 'name' => 'SIP Trunk (5 channels)', 'category' => 'SIP', 'unit_price' => 45.00, 'unit' => 'month'],
            ['code' => 'CLOUD-PBX', 'name' => 'Cloud PBX Hosting', 'category' => 'Hosting', 'unit_price' => 80.00, 'unit' => 'month'],
            ['code' => 'SUPPORT-STD', 'name' => 'Standard Support', 'category' => 'Support', 'unit_price' => 50.00, 'unit' => 'month'],
            ['code' => 'SUPPORT-PREM', 'name' => 'Premium Support', 'category' => 'Support', 'unit_price' => 150.00, 'unit' => 'month'],
        ];

        foreach ($items as $item) {
            PriceItem::firstOrCreate(['code' => $item['code']], $item);
        }
    }
}
