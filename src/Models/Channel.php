<?php

declare(strict_types=1);

namespace Inventoros\Plugins\Slack\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A destination: an incoming webhook (the URL is the secret, encrypted) or a
 * Slack channel a connection's bot posts to with chat.postMessage.
 *
 * @property int $id
 * @property int $organization_id
 * @property int|null $connection_id
 * @property string $name
 * @property string $kind
 * @property string|null $webhook_url
 * @property string|null $slack_channel
 * @property int $rate_per_minute
 * @property bool $is_active
 * @property \Illuminate\Support\Carbon|null $last_success_at
 * @property \Illuminate\Support\Carbon|null $last_failure_at
 * @property string|null $last_error
 * @property int $consecutive_failures
 * @property-read Connection|null $connection
 */
final class Channel extends Model
{
    public const KIND_WEBHOOK = 'webhook';

    public const KIND_BOT = 'bot';

    protected $table = 'plg_slack_channels';

    protected $fillable = [
        'organization_id', 'connection_id', 'name', 'kind', 'webhook_url', 'slack_channel', 'rate_per_minute', 'is_active',
        'last_success_at', 'last_failure_at', 'last_error', 'consecutive_failures',
    ];

    protected $hidden = ['webhook_url'];

    protected function casts(): array
    {
        return [
            'organization_id' => 'integer',
            'connection_id' => 'integer',
            'webhook_url' => 'encrypted',
            'rate_per_minute' => 'integer',
            'is_active' => 'boolean',
            'last_success_at' => 'datetime',
            'last_failure_at' => 'datetime',
            'consecutive_failures' => 'integer',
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

    public function connection(): BelongsTo
    {
        return $this->belongsTo(Connection::class, 'connection_id');
    }

    public function rules(): HasMany
    {
        return $this->hasMany(Rule::class, 'channel_id');
    }

    public function recordSuccess(): void
    {
        $this->forceFill(['last_success_at' => now(), 'consecutive_failures' => 0, 'last_error' => null])->save();
    }

    public function recordFailure(string $error): void
    {
        $this->forceFill([
            'last_failure_at' => now(),
            'last_error' => mb_substr($error, 0, 500),
            'consecutive_failures' => $this->consecutive_failures + 1,
        ])->save();
    }
}
