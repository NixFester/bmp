<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('phone', 30)->nullable()->after('email');
            $table->string('verification_status', 20)->default('verified')->after('is_admin');
            $table->string('preferred_payment_method', 40)->default('QRIS')->after('verification_status');
            $table->boolean('notifications_enabled')->default(true)->after('preferred_payment_method');
            $table->text('notes')->nullable()->after('notifications_enabled');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn([
                'phone',
                'verification_status',
                'preferred_payment_method',
                'notifications_enabled',
                'notes',
            ]);
        });
    }
};
