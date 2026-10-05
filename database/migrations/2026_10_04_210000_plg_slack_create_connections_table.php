<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * A Slack app installed in a workspace: its bot token (chat.postMessage) and
 * signing secret (interactive buttons), both encrypted. Incoming-webhook
 * channels do not need one.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plg_slack_connections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained('organizations')->cascadeOnDelete();
            $table->string('name', 120);
            $table->text('credentials');
            $table->string('team_id', 32)->nullable();
            $table->string('team_name', 190)->nullable();
            $table->boolean('interactive')->default(false);
            $table->timestamp('verified_at')->nullable();
            $table->string('last_error', 500)->nullable();
            $table->timestamps();

            $table->index('organization_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plg_slack_connections');
    }
};
