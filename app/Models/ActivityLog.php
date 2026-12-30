<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use LogicException;

// Append-only: rows can be created but never changed or deleted through the model
class ActivityLog extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['actor_id', 'action', 'subject_type', 'subject_id', 'metadata'];

    protected function casts(): array
    {
        return ['metadata' => 'array'];
    }

    protected static function booted(): void
    {
        static::updating(fn () => throw new LogicException('Activity logs are immutable.'));
        static::deleting(fn () => throw new LogicException('Activity logs are immutable.'));
    }

    public static function record(User $actor, string $action, Model $subject, array $metadata = []): self
    {
        return self::create([
            'actor_id' => $actor->id,
            'action' => $action,
            'subject_type' => $subject->getMorphClass(),
            'subject_id' => $subject->getKey(),
            'metadata' => $metadata,
        ]);
    }
}
