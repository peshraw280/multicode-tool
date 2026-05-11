<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $missingColumns = array_filter([
            'phone' => !Schema::hasColumn('users', 'phone'),
            'job_title' => !Schema::hasColumn('users', 'job_title'),
            'country' => !Schema::hasColumn('users', 'country'),
            'city' => !Schema::hasColumn('users', 'city'),
            'address_line' => !Schema::hasColumn('users', 'address_line'),
            'billing_type' => !Schema::hasColumn('users', 'billing_type'),
            'billing_full_name' => !Schema::hasColumn('users', 'billing_full_name'),
            'billing_company_name' => !Schema::hasColumn('users', 'billing_company_name'),
            'billing_tax_id' => !Schema::hasColumn('users', 'billing_tax_id'),
            'billing_email' => !Schema::hasColumn('users', 'billing_email'),
            'billing_phone' => !Schema::hasColumn('users', 'billing_phone'),
            'billing_country' => !Schema::hasColumn('users', 'billing_country'),
            'billing_city' => !Schema::hasColumn('users', 'billing_city'),
            'billing_address' => !Schema::hasColumn('users', 'billing_address'),
            'billing_postal_code' => !Schema::hasColumn('users', 'billing_postal_code'),
        ]);

        if (empty($missingColumns)) {
            return;
        }

        Schema::table('users', function (Blueprint $table) use ($missingColumns) {
            if (!empty($missingColumns['phone'])) {
                $table->string('phone', 40)->nullable();
            }
            if (!empty($missingColumns['job_title'])) {
                $table->string('job_title', 100)->nullable();
            }
            if (!empty($missingColumns['country'])) {
                $table->string('country', 120)->nullable();
            }
            if (!empty($missingColumns['city'])) {
                $table->string('city', 120)->nullable();
            }
            if (!empty($missingColumns['address_line'])) {
                $table->string('address_line', 255)->nullable();
            }
            if (!empty($missingColumns['billing_type'])) {
                $table->string('billing_type', 20)->default('personal');
            }
            if (!empty($missingColumns['billing_full_name'])) {
                $table->string('billing_full_name', 255)->nullable();
            }
            if (!empty($missingColumns['billing_company_name'])) {
                $table->string('billing_company_name', 255)->nullable();
            }
            if (!empty($missingColumns['billing_tax_id'])) {
                $table->string('billing_tax_id', 120)->nullable();
            }
            if (!empty($missingColumns['billing_email'])) {
                $table->string('billing_email', 255)->nullable();
            }
            if (!empty($missingColumns['billing_phone'])) {
                $table->string('billing_phone', 40)->nullable();
            }
            if (!empty($missingColumns['billing_country'])) {
                $table->string('billing_country', 120)->nullable();
            }
            if (!empty($missingColumns['billing_city'])) {
                $table->string('billing_city', 120)->nullable();
            }
            if (!empty($missingColumns['billing_address'])) {
                $table->string('billing_address', 255)->nullable();
            }
            if (!empty($missingColumns['billing_postal_code'])) {
                $table->string('billing_postal_code', 40)->nullable();
            }
        });
    }

    public function down(): void
    {
        $dropCandidates = [
            'phone',
            'job_title',
            'country',
            'city',
            'address_line',
            'billing_type',
            'billing_full_name',
            'billing_company_name',
            'billing_tax_id',
            'billing_email',
            'billing_phone',
            'billing_country',
            'billing_city',
            'billing_address',
            'billing_postal_code',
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
