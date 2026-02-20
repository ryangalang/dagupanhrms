<?php
// app/Models/Application.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Application extends Model
{
    protected $fillable = [
        'reference_code','position_id',
        'family_name','given_name','middle_name','name_extension',
        'birthdate','sex','barangay','city_municipality','province',
        'email','cellphone',
        'txt_education','code_education','code_education_value',
        'code_education_units','code_education_relevant',
        'school_name','graduation_year',
        'txt_training','code_training_hours','code_training_rate',
        'txt_experience','code_experience_years','code_experience_rate',
        'last_position','last_employer',
        'txt_eligibility','code_eligibility_value','code_eligibility_relevant',
        'eligibility_rating','eligibility_date',
        'score_education','score_training','score_experience',
        'score_eligibility','score_total','met_qs',
        'status','admin_remarks',
    ];

    protected $casts = [
        'birthdate'                  => 'date',
        'eligibility_date'           => 'date',
        'code_education_relevant'    => 'boolean',
        'code_eligibility_relevant'  => 'boolean',
        'met_qs'                     => 'boolean',
        'code_education_value'       => 'decimal:2',
        'code_training_hours'        => 'decimal:2',
        'code_experience_years'      => 'decimal:3',
        'score_education'            => 'decimal:4',
        'score_training'             => 'decimal:4',
        'score_experience'           => 'decimal:4',
        'score_eligibility'          => 'decimal:4',
        'score_total'                => 'decimal:4',
    ];

    // ── Relationships ──────────────────────────────────────────────────
    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class);
    }

    // ── Accessors ──────────────────────────────────────────────────────
    public function getFullNameAttribute(): string
    {
        $m = $this->middle_name ? ' ' . mb_substr($this->middle_name, 0, 1) . '.' : '';
        $e = $this->name_extension ? ' ' . $this->name_extension : '';
        return "{$this->given_name}{$m} {$this->family_name}{$e}";
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'submitted'    => 'Submitted',
            'under_review' => 'Under Review',
            'shortlisted'  => 'Shortlisted',
            'rejected'     => 'Not Qualified',
            'hired'        => 'For Appointment',
            default        => 'Submitted',
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'submitted'    => 'blue',
            'under_review' => 'yellow',
            'shortlisted'  => 'green',
            'rejected'     => 'red',
            'hired'        => 'purple',
            default        => 'blue',
        };
    }

    // ── Score Computation (static) ────────────────────────────────────
    public static function computeScores(array $data): array
    {
        $educScore = (float)($data['code_education_value'] ?? 0)
                   + ((int)($data['code_education_units'] ?? 0) * 0.005);

        $trngScore = (float)($data['code_training_hours'] ?? 0)
                   * (float)($data['code_training_rate']  ?? 0.005);

        $expScore  = (float)($data['code_experience_years'] ?? 0)
                   * (float)($data['code_experience_rate']  ?? 0.010);

        $elgScore  = (float)($data['code_eligibility_value'] ?? 0);

        $total     = $educScore + $trngScore + $expScore + $elgScore;

        // Met QS: must have education score and non-zero total
        $metQs = $educScore > 0 && $total > 0;

        return [
            'score_education'    => round($educScore, 4),
            'score_training'     => round($trngScore, 4),
            'score_experience'   => round($expScore,  4),
            'score_eligibility'  => round($elgScore,  4),
            'score_total'        => round($total,     4),
            'met_qs'             => $metQs,
        ];
    }

    // ── Generate unique reference code ────────────────────────────────
    public static function generateRefCode(): string
    {
        $year = now()->year;
        $seq  = static::whereYear('created_at', $year)->count() + 1;
        return 'DGP-' . $year . '-' . str_pad($seq, 5, '0', STR_PAD_LEFT);
    }
}