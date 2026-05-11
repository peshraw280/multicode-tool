<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('qr_code_scan_events')) {
            return;
        }

        Schema::create('qr_code_scan_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('qr_code_id')->constrained('qr_codes')->cascadeOnDelete();
            $table->timestamp('scanned_at');
            $table->date('scan_date');
            $table->string('visitor_hash', 64);
            $table->string('device_type', 20)->default('unknown');
            $table->string('locale', 32)->nullable();
            $table->string('country_code', 8)->nullable();
            $table->string('user_agent', 512)->nullable();
            $table->string('referrer', 512)->nullable();
            $table->string('ip_hash', 64)->nullable();
            $table->timestamps();

            $table->index(['qr_code_id', 'scanned_at']);
            $table->index(['qr_code_id', 'scan_date']);
            $table->index('device_type');
            $table->index('country_code');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('qr_code_scan_events');
    }
};
