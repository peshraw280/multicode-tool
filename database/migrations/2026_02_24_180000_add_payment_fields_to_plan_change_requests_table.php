<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('plan_change_requests')) {
            return;
        }

        $hasPaymentMethod = Schema::hasColumn('plan_change_requests', 'payment_method');
        $hasPaymentCode = Schema::hasColumn('plan_change_requests', 'payment_code');

        if ($hasPaymentMethod && $hasPaymentCode) {
            return;
        }

        Schema::table('plan_change_requests', function (Blueprint $table) use ($hasPaymentMethod, $hasPaymentCode): void {
            if (!$hasPaymentMethod) {
                $table->string('payment_method', 50)->after('currency');
            }

            if (!$hasPaymentCode) {
                $table->string('payment_code', 120)->after('payment_method');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('plan_change_requests')) {
            return;
        }

        $hasPaymentMethod = Schema::hasColumn('plan_change_requests', 'payment_method');
        $hasPaymentCode = Schema::hasColumn('plan_change_requests', 'payment_code');

        if (!$hasPaymentMethod && !$hasPaymentCode) {
            return;
        }

        Schema::table('plan_change_requests', function (Blueprint $table) use ($hasPaymentMethod, $hasPaymentCode): void {
            if ($hasPaymentCode) {
                $table->dropColumn('payment_code');
            }

            if ($hasPaymentMethod) {
                $table->dropColumn('payment_method');
            }
        });
    }
};
