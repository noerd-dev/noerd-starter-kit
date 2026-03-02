<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Noerd\Models\Tenant;
use Noerd\Models\TenantApp;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $app = TenantApp::firstOrCreate(
            ['name' => 'DEMO'],
            [
                'title' => 'Demo',
                'icon' => 'noerd::icons.app',
                'route' => 'demo-customers',
                'is_active' => true,
            ],
        );

        $tenants = Tenant::all();

        foreach ($tenants as $tenant) {
            $app->tenants()->syncWithoutDetaching([$tenant->id]);
        }
    }
}
