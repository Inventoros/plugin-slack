<?php

declare(strict_types=1);

namespace Inventoros\Plugins\Slack\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A Slack member confirmed as one Inventoros user, for one connection.
 *
 * @property int $id
 * @property int $organization_id
 * @property int $connection_id
 * @property int $user_id
 * @property string $slack_team_id
 * @property string $slack_user_id
 * @property-read User $user
 */
final class UserLink extends Model
{
    protected $table = 'plg_slack_user_links';

    protected $fillable = ['organization_id', 'connection_id', 'user_id', 'slack_team_id', 'slack_user_id'];

    protected function casts(): array
    {
        return [
            'organization_id' => 'integer',
            'connection_id' => 'integer',
            'user_id' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
