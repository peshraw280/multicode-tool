<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $missingColumns = array_filter([
            'security_login_alerts' => !Schema::hasColumn('users', 'security_login_alerts'),
            'security_new_device_alerts' => !Schema::hasColumn('users', 'security_new_device_alerts'),
            'security_auto_logout_minutes' => !Schema::hasColumn('users', 'security_auto_logout_minutes'),
        ]);

        if (empty($missingColumns)) {
            return;
        }

        Schema::table('users', function (Blueprint $table) use ($missingColumns) {
            if (!empty($missingColumns['security_login_alerts'])) {
                $table->boolean('security_login_alerts')->default(true);
            }
            if (!empty($missingColumns['security_new_device_alerts'])) {
                $table->boolean('security_new_device_alerts')->default(true);
            }
            if (!empty($missingColumns['security_auto_logout_minutes'])) {
                $table->unsignedSmallInteger('security_auto_logout_minutes')->default(0);
            }
        });
    }

    public function down(): void
    {
        $dropCandidates = [
            'security_login_alerts',
            'security_new_device_alerts',
            'security_auto_logout_minutes',
        ];

        $existingColumns = array_values(array_filter(
            $dropCandidates,
            fn (string $column): bool => Schema::hasColumn('users', $column)
        ));

        if (empty($existingColumns)) {
            return;
        }

        Schema::table('users', function (Blueprint $table) use ($existingColumns) {
            $table->dropColumn($existingColumns);
        });
    }
};
