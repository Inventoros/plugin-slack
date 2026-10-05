<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Where messages go: an incoming webhook URL (encrypted) or a Slack channel
 * a connection's bot posts to. Health and the per-channel rate limit live
 * here.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plg_slack_channels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained('organizations')->cascadeOnDelete();
            $table->foreignId('connection_id')->nullable()->constrained('plg_slack_connections')->cascadeOnDelete();
            $table->string('name', 120);
            $table->string('kind', 16);
            $table->text('webhook_url')->nullable();
            $table->string('slack_channel', 120)->nullable();
            $table->unsignedSmallInteger('rate_per_minute')->default(20);
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_success_at')->nullable();
            $table->timestamp('last_failure_at')->nullable();
            $table->string('last_error', 500)->nullable();
            $table->unsignedInteger('consecutive_failures')->default(0);
            $table->timestamps();

            $table->index('organization_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plg_slack_channels');
    }
};
