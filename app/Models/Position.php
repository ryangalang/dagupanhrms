<?php
// app/Models/Position.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Position extends Model
{
    protected $fillable = [
        'code_pub','code_pos','code_office','code_bat','year','batch',
        'position_title','plantilla_item_no','salary_grade','monthly_salary',
        'education_requirement','training_requirement','experience_requirement',
        'eligibility_requirement','place_of_assignment','vacancies',
        'date_publication','date_application','date_open','date_expiration','is_open',
    ];

    protected $casts = [
        'date_publication' => 'date',
        'date_application' => 'date',
        'date_open'        => 'date',
        'date_expiration'  => 'date',
        'is_open'          => 'boolean',
        'monthly_salary'   => 'decimal:2',
    ];

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    // ── Computed Attributes ────────────────────────────────────────────

    public function getIsExpiredAttribute(): bool
    {
        return $this->date_expiration && $this->date_expiration->isPast();
    }

    public function getIsUpcomingAttribute(): bool
    {
        return $this->is_open
            && $this->date_open
            && $this->date_open->isFuture();
    }

    public function getIsAcceptingAttribute(): bool
    {
        $now = now();

        if (! $this->is_open) return false;
        if ($this->date_open && $now->lt($this->date_open)) return false;   // not yet open
        if ($this->date_expiration && $now->gt($this->date_expiration)) return false; // expired

        return true;
    }

    public function getStatusLabelAttribute(): string
    {
        if (! $this->is_open)     return 'Closed';
        if ($this->is_upcoming)   return 'Upcoming';
        if ($this->is_expired)    return 'Expired';
        return 'Open';
    }

    public function getDaysRemainingAttribute(): int
    {
        if (! $this->date_expiration) return 0;
        return max(0, (int) now()->diffInDays($this->date_expiration, false));
    }

    public function getOpensOnLabelAttribute(): ?string
    {
        if (! $this->is_upcoming) return null;
        return $this->date_open->format('M d, Y');
    }
}