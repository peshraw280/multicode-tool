<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        $rows = [
            ['text_key' => 'hero_chip', 'text_value' => 'Premium QR Experience'],
            ['text_key' => 'hero_title', 'text_value' => 'Turn every code into a polished brand moment.'],
            ['text_key' => 'hero_subtitle', 'text_value' => 'Showcase your offers, run product campaigns, and let users preview the tool before entering the dashboard. Built for premium presentation and fast conversion.'],
            ['text_key' => 'offers_title', 'text_value' => 'Choose the plan that fits your campaign scale'],
            ['text_key' => 'demo_title', 'text_value' => 'How users flow through your platform'],
        ];

        foreach ($rows as $row) {
            DB::table('site_texts')->updateOrInsert(
                ['text_key' => $row['text_key']],
                ['text_value' => $row['text_value'], 'updated_at' => $now, 'created_at' => $now]
            );
        }
    }

    public function down(): void
    {
        DB::table('site_texts')->whereIn('text_key', [
            'hero_chip',
            'hero_title',
            'hero_subtitle',
            'offers_title',
            'demo_title',
        ])->delete();
    }
};
