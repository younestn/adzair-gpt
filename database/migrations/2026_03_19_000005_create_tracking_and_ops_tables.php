<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('impressions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campaign_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('ad_creative_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('ad_zone_id')->nullable()->constrained('ad_zones')->nullOnDelete();
            $table->foreignId('domain_id')->nullable()->constrained()->nullOnDelete();
            $table->ipAddress('ip_address')->nullable()->index();
            $table->string('country_code', 2)->nullable()->index();
            $table->string('device_type', 20)->nullable()->index();
            $table->string('os_name', 30)->nullable();
            $table->string('browser_name', 30)->nullable();
            $table->text('user_agent')->nullable();
            $table->boolean('is_suspicious')->default(false)->index();
            $table->timestamps();
            $table->index(['campaign_id', 'created_at']);
            $table->index(['ad_zone_id', 'created_at']);
        });

        Schema::create('clicks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campaign_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('ad_creative_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('ad_zone_id')->nullable()->constrained('ad_zones')->nullOnDelete();
            $table->foreignId('domain_id')->nullable()->constrained()->nullOnDelete();
            $table->ipAddress('ip_address')->nullable()->index();
            $table->string('country_code', 2)->nullable()->index();
            $table->string('device_type', 20)->nullable()->index();
            $table->string('os_name', 30)->nullable();
            $table->string('browser_name', 30)->nullable();
            $table->text('user_agent')->nullable();
            $table->boolean('is_suspicious')->default(false)->index();
            $table->timestamps();
            $table->index(['campaign_id', 'created_at']);
            $table->index(['ad_zone_id', 'created_at']);
        });

        Schema::create('hourly_stats', function (Blueprint $table) {
            $table->id();
            $table->date('stat_date')->index();
            $table->unsignedTinyInteger('stat_hour')->index();
            $table->foreignId('campaign_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('ad_zone_id')->nullable()->constrained('ad_zones')->nullOnDelete();
            $table->foreignId('domain_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedBigInteger('impressions_count')->default(0);
            $table->unsignedBigInteger('clicks_count')->default(0);
            $table->decimal('spend', 14, 4)->default(0);
            $table->decimal('revenue', 14, 4)->default(0);
            $table->timestamps();
        });

        Schema::create('daily_stats', function (Blueprint $table) {
            $table->id();
            $table->date('stat_date')->index();
            $table->foreignId('campaign_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('ad_zone_id')->nullable()->constrained('ad_zones')->nullOnDelete();
            $table->foreignId('domain_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedBigInteger('impressions_count')->default(0);
            $table->unsignedBigInteger('clicks_count')->default(0);
            $table->decimal('spend', 14, 4)->default(0);
            $table->decimal('revenue', 14, 4)->default(0);
            $table->timestamps();
        });

        Schema::create('support_tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('subject');
            $table->string('status', 20)->default('open')->index();
            $table->string('priority', 20)->default('normal')->index();
            $table->timestamps();
        });

        Schema::create('ticket_replies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('support_ticket_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->longText('message');
            $table->timestamps();
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('type', 30)->index();
            $table->string('title');
            $table->text('message');
            $table->timestamp('read_at')->nullable();
            $table->json('data')->nullable();
            $table->timestamps();
        });

        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action', 100)->index();
            $table->string('subject_type')->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->ipAddress('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            $table->json('properties')->nullable();
            $table->timestamps();
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('group', 50)->default('general')->index();
            $table->string('key')->unique();
            $table->longText('value')->nullable();
            $table->timestamps();
        });

        Schema::create('languages', function (Blueprint $table) {
            $table->id();
            $table->string('code', 5)->unique();
            $table->string('name');
            $table->string('direction', 3)->default('ltr');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('language_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->longText('content')->nullable();
            $table->json('seo_meta')->nullable();
            $table->boolean('is_published')->default(false)->index();
            $table->timestamps();
        });

        Schema::create('blog_posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('language_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->longText('content')->nullable();
            $table->json('seo_meta')->nullable();
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamps();
        });

        Schema::create('ip_blacklist', function (Blueprint $table) {
            $table->id();
            $table->ipAddress('ip_address')->unique();
            $table->string('reason')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });

        Schema::create('fraud_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('campaign_id')->nullable()->constrained()->nullOnDelete();
            $table->ipAddress('ip_address')->nullable()->index();
            $table->string('fraud_type', 50)->index();
            $table->unsignedTinyInteger('risk_score')->default(0);
            $table->json('evidence')->nullable();
            $table->timestamps();
        });

        Schema::create('countries', function (Blueprint $table) {
            $table->id();
            $table->string('iso2', 2)->unique();
            $table->string('name');
            $table->string('tier', 10)->default('tier_3')->index();
            $table->timestamps();
        });

        Schema::create('pricing_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('country_id')->nullable()->constrained()->nullOnDelete();
            $table->string('ad_type', 30)->index();
            $table->string('bid_model', 10)->index();
            $table->decimal('base_price', 12, 4);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('revenue_shares', function (Blueprint $table) {
            $table->id();
            $table->foreignId('country_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('publisher_percentage', 5, 2);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('revenue_shares');
        Schema::dropIfExists('pricing_rules');
        Schema::dropIfExists('countries');
        Schema::dropIfExists('fraud_logs');
        Schema::dropIfExists('ip_blacklist');
        Schema::dropIfExists('blog_posts');
        Schema::dropIfExists('pages');
        Schema::dropIfExists('languages');
        Schema::dropIfExists('settings');
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('ticket_replies');
        Schema::dropIfExists('support_tickets');
        Schema::dropIfExists('daily_stats');
        Schema::dropIfExists('hourly_stats');
        Schema::dropIfExists('clicks');
        Schema::dropIfExists('impressions');
    }
};
