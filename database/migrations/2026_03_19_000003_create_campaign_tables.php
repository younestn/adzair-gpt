<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('campaigns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('status', 20)->default('draft')->index();
            $table->string('ad_type', 30)->index();
            $table->string('bid_model', 10)->index(); // cpc, cpm
            $table->decimal('bid_amount', 12, 4);
            $table->decimal('total_budget', 14, 4);
            $table->decimal('daily_budget', 14, 4)->nullable();
            $table->unsignedInteger('frequency_cap')->nullable();
            $table->timestamp('starts_at')->nullable()->index();
            $table->timestamp('ends_at')->nullable()->index();
            $table->boolean('requires_review')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('ad_creatives', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campaign_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('creative_type', 20)->index();
            $table->string('file_path')->nullable();
            $table->text('html_code')->nullable();
            $table->string('destination_url')->nullable();
            $table->unsignedInteger('width')->nullable();
            $table->unsignedInteger('height')->nullable();
            $table->string('status', 20)->default('pending')->index();
            $table->timestamps();
        });

        Schema::create('campaign_targeting_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campaign_id')->constrained()->cascadeOnDelete();
            $table->string('rule_type', 30)->index(); // geo_country, geo_city, os, browser, isp, device, schedule
            $table->string('operator', 15)->default('include');
            $table->json('rule_value');
            $table->timestamps();
        });

        Schema::create('campaign_budgets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campaign_id')->constrained()->cascadeOnDelete();
            $table->date('budget_date')->index();
            $table->decimal('allocated_budget', 14, 4);
            $table->decimal('spent_budget', 14, 4)->default(0);
            $table->unsignedBigInteger('impressions_count')->default(0);
            $table->unsignedBigInteger('clicks_count')->default(0);
            $table->timestamps();
            $table->unique(['campaign_id', 'budget_date']);
        });

        Schema::create('conversion_pixels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campaign_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('event_name');
            $table->string('token')->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conversion_pixels');
        Schema::dropIfExists('campaign_budgets');
        Schema::dropIfExists('campaign_targeting_rules');
        Schema::dropIfExists('ad_creatives');
        Schema::dropIfExists('campaigns');
    }
};
