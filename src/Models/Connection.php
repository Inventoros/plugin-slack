<?php

declare(strict_types=1);

namespace Inventoros\Plugins\Slack\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A Slack app in one workspace: a bot token for chat.postMessage and,
 * optionally, a signing secret for interactive approval buttons.
 *
 * Credentials are an encrypted array and are never serialized: $hidden keeps
 * them out of toArray()/JSON, and pages receive masked() values only.
 *
 * @property int $id
 * @property int $organization_id
 * @property string $name
 * @property array{bot_token?: string, signing_secret?: string} $credentials
 * @property string|null $team_id
 * @property string|null $team_name
 * @property bool $interactive
 * @property \Illuminate\Support\Carbon|null $verified_at
 * @property string|null $last_error
 */
final class Connection extends Model
{
    protected $table = 'plg_slack_connections';

    protected $fillable = ['organization_id', 'name', 'credentials', 'team_id', 'team_name', 'interactive', 'verified_at', 'last_error'];

    protected $hidden = ['credentials'];

    protected function casts(): array
    {
        return [
            'organization_id' => 'integer',
            'credentials' => 'encrypted:array',
            'interactive' => 'boolean',
            'verified_at' => 'datetime',
        ];
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeForOrganization(Builder $query, int $organizationId): Builder
    {
        return $query->where('organization_id', $organizationId);
    }

    public function channels(): HasMany
    {
        return $this->hasMany(Channel::class, 'connection_id');
    }

    public function botToken(): ?string
    {
        $token = $this->credentials['bot_token'] ?? null;

        return is_string($token) && $token !== '' ? $token : null;
    }

    public function signingSecret(): ?string
    {
        $secret = $this->credentials['signing_secret'] ?? null;

        return is_string($secret) && $secret !== '' ? $secret : null;
    }

    /**
     * Interactive buttons need both the signing secret (to trust Slack's
     * requests) and the bot token (to open the reject dialog and confirm
     * account links by direct message).
     */
    public function acceptsInteractions(): bool
    {
        return $this->interactive && $this->signingSecret() !== null && $this->botToken() !== null;
    }
}
