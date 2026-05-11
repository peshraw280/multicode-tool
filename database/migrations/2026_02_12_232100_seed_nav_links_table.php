<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        $rows = [
            ['label' => 'Home', 'url' => '/home', 'sort_order' => 1, 'is_active' => true, 'requires_auth' => true, 'open_in_new_tab' => false],
            ['label' => 'Account', 'url' => '/account', 'sort_order' => 2, 'is_active' => true, 'requires_auth' => true, 'open_in_new_tab' => false],
            ['label' => 'Contact', 'url' => '/contact', 'sort_order' => 3, 'is_active' => true, 'requires_auth' => false, 'open_in_new_tab' => false],
            ['label' => 'Payment Methods', 'url' => '/payment-methods', 'sort_order' => 4, 'is_active' => true, 'requires_auth' => false, 'open_in_new_tab' => false],
        ];

        foreach ($rows as $row) {
            DB::table('nav_links')->updateOrInsert(
                ['label' => $row['label']],
                [
                    'url' => $row['url'],
                    'sort_order' => $row['sort_order'],
                    'is_active' => $row['is_active'],
                    'requires_auth' => $row['requires_auth'],
                    'open_in_new_tab' => $row['open_in_new_tab'],
                    'updated_at' => $now,
                    'created_at' => $now,
                ]
            );
        }
    }

    public function down(): void
    {
        DB::table('nav_links')->whereIn('label', [
            'Home',
            'Account',
            'Contact',
            'Payment Methods',
        ])->delete();
    }
};
