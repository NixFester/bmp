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
        Schema::create('distribution_reports', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('campaign_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('summary');
            $table->unsignedBigInteger('distributed_amount')->default(0);
            $table->string('beneficiaries');
            $table->string('location');
            $table->date('report_date');
            $table->string('documentation_image')->nullable();
            $table->string('attachment_path')->nullable();
            $table->string('status', 20)->default('published');
            $table->timestamps();

            $table->index(['status', 'report_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('distribution_reports');
    }
};
