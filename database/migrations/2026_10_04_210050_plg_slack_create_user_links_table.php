<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Which Inventoros user a Slack member is, per connection. A row is only
 * created by the signed-in user confirming a short-lived link Slack handed
 * them, so an approve button always acts as a known user, with that user's
 * permissions.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plg_slack_user_links', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained('organizations')->cascadeOnDelete();
            $table->foreignId('connection_id')->constrained('plg_slack_connections')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('slack_team_id', 32);
            $table->string('slack_user_id', 32);
            $table->timestamps();

            $table->unique(['connection_id', 'slack_team_id', 'slack_user_id'], 'plg_slack_links_member_uq');
            $table->unique(['connection_id', 'user_id'], 'plg_slack_links_user_uq');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plg_slack_user_links');
    }
};
