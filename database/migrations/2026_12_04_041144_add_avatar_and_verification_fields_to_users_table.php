<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('avatar_path')->nullable()->after('phone');
            $table->string('verification_document_path')->nullable()->after('verification_status');
            $table->text('verification_note')->nullable()->after('verification_document_path');
            $table->timestamp('verification_requested_at')->nullable()->after('verification_note');
            $table->timestamp('verified_at')->nullable()->after('verification_requested_at');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn([
                'avatar_path',
                'verification_document_path',
                'verification_note',
                'verification_requested_at',
                'verified_at',
            ]);
        });
    }
};
