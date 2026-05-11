<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('qr_codes', function (Blueprint $table) {
        $table->id();
        $table->string('type'); // e.g., 'url', 'wifi', 'vcard'
        $table->text('content'); // The main data
        $table->json('settings')->nullable(); // Stores colors, logo, shapes
        $table->timestamps();
    });
}
};
