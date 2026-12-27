<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Opportunity extends Model
{
    public const WORK_MODES = ['remote', 'hybrid', 'onsite'];

    public const TYPES = ['full-time', 'part-time', 'internship', 'contract'];

    protected $fillable = ['title', 'description', 'location', 'status', 'work_mode', 'city', 'type', 'deadline'];

    protected $attributes = ['work_mode' => 'onsite', 'type' => 'full-time'];

    protected function casts(): array
    {
        return ['deadline' => 'date'];
    }

    public function skills(): BelongsToMany
    {
        return $this->belongsToMany(Skill::class);
    }

    // Open means published and not past its deadline
    public function scopeOpen(Builder $query): Builder
    {
        return $query->where('status', 'active')
            ->where(fn (Builder $q) => $q->whereNull('deadline')->orWhereDate('deadline', '>=', today()));
    }

    public function isOpen(): bool
    {
        return $this->status === 'active'
            && ($this->deadline === null || $this->deadline->gte(today()));
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    public function scopeForCompany(Builder $query, int $companyId): Builder
    {
        return $query->where('company_id', $companyId);
    }
}
