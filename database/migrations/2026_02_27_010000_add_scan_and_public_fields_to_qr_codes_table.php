<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $missing = array_filter([
            'public_token' => !Schema::hasColumn('qr_codes', 'public_token'),
            'is_archived' => !Schema::hasColumn('qr_codes', 'is_archived'),
            'scan_count' => !Schema::hasColumn('qr_codes', 'scan_count'),
            'unique_scan_count' => !Schema::hasColumn('qr_codes', 'unique_scan_count'),
            'last_scanned_at' => !Schema::hasColumn('qr_codes', 'last_scanned_at'),
        ]);

        if (empty($missing)) {
            return;
        }

        Schema::table('qr_codes', function (Blueprint $table) use ($missing) {
            if (!empty($missing['public_token'])) {
                $table->string('public_token', 80)->nullable()->unique()->after('user_id');
            }
            if (!empty($missing['is_archived'])) {
                $table->boolean('is_archived')->default(false)->after('settings');
            }
            if (!empty($missing['scan_count'])) {
                $table->unsignedInteger('scan_count')->default(0)->after('is_archived');
            }
            if (!empty($missing['unique_scan_count'])) {
                $table->unsignedInteger('unique_scan_count')->default(0)->after('scan_count');
            }
            if (!empty($missing['last_scanned_at'])) {
                $table->timestamp('last_scanned_at')->nullable()->after('unique_scan_count');
            }
        });
    }

    public function down(): void
    {
        $candidates = [
            'public_token',
            'is_archived',
            'scan_count',
            'unique_scan_count',
            'last_scanned_at',
        ];

        $existing = array_values(array_filter(
            $candidates,
            static fn (string $column): bool => Schema::hasColumn('qr_codes', $column)
        ));

        if (empty($existing)) {
            return;
        }

        Schema::table('qr_codes', function (Blueprint $table) use ($existing) {
            if (in_array('public_token', $existing, true)) {
                $table->dropUnique(['public_token']);
            }
            $table->dropColumn($existing);
        });
    }
};
