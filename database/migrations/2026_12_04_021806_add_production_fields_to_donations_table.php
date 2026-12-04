<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('donations', function (Blueprint $table): void {
            $table->unsignedBigInteger('user_id')->nullable()->change();
            $table->string('transaction_id')->nullable()->after('id');
            $table->string('donor_name')->nullable()->after('user_id');
            $table->string('donation_type', 20)->default('umum')->after('payment_method');
            $table->string('package_label')->nullable()->after('donation_type');
            $table->string('settlement_status', 20)->default('unsettled')->after('status');
            $table->string('receipt_number')->nullable()->after('settlement_status');
            $table->timestamp('donated_at')->nullable()->after('receipt_number');
        });

        DB::table('donations')->orderBy('id')->chunkById(100, function ($rows): void {
            $userIds = $rows->pluck('user_id')->filter()->unique()->values()->all();
            $userNames = empty($userIds)
                ? collect()
                : DB::table('users')->whereIn('id', $userIds)->pluck('name', 'id');

            foreach ($rows as $row) {
                $padded = str_pad((string) $row->id, 5, '0', STR_PAD_LEFT);
                $isSettled = $row->status === 'Berhasil';
                $donorName = $row->donor_name ?? ($row->user_id ? ($userNames[$row->user_id] ?? 'Hamba Allah') : 'Hamba Allah');
                $isPackage = in_array((int) $row->amount, [20000, 50000, 100000], true);

                DB::table('donations')
                    ->where('id', $row->id)
                    ->update([
                        'transaction_id' => $row->transaction_id ?: 'BMP-'.$padded,
                        'receipt_number' => $row->receipt_number ?: 'KWT-'.$padded,
                        'donor_name' => $donorName,
                        'donation_type' => $isPackage ? 'paket' : 'umum',
                        'settlement_status' => $isSettled ? 'settled' : 'unsettled',
                        'donated_at' => $row->donated_at ?: $row->created_at,
                    ]);
            }
        });

        Schema::table('donations', function (Blueprint $table): void {
            $table->unique('transaction_id');
            $table->index(['campaign_id', 'settlement_status']);
            $table->index(['user_id', 'created_at']);
            $table->index('settlement_status');
            $table->index('donation_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('donations', function (Blueprint $table): void {
            $table->dropUnique(['transaction_id']);
            $table->dropIndex(['campaign_id', 'settlement_status']);
            $table->dropIndex(['user_id', 'created_at']);
            $table->dropIndex(['settlement_status']);
            $table->dropIndex(['donation_type']);
            $table->dropColumn([
                'transaction_id',
                'donor_name',
                'donation_type',
                'package_label',
                'settlement_status',
                'receipt_number',
                'donated_at',
            ]);
        });
    }
};
