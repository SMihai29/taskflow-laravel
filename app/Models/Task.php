<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'title',
        'description',
        'status',
        'deadline',
        'duration_minutes',
        'started_at',
        'completed_at',
        'user_id',
    ];

    protected $casts = [
        'deadline'     => 'datetime',
        'started_at'   => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Durata formatata frumos ex: "1h 30min"
    public function getDurationLabelAttribute(): string
    {
        if (!$this->duration_minutes) return 'Nedefinit';
        $h = intdiv($this->duration_minutes, 60);
        $m = $this->duration_minutes % 60;
        if ($h > 0 && $m > 0) return "{$h}h {$m}min";
        if ($h > 0) return "{$h}h";
        return "{$m}min";
    }

    // Timp scurs de cand a inceput
    public function getElapsedAttribute(): ?string
    {
        if (!$this->started_at) return null;
        $end = $this->completed_at ?? now();
        $diff = $this->started_at->diff($end);
        if ($diff->h > 0) return $diff->h . 'h ' . $diff->i . 'min';
        if ($diff->i > 0) return $diff->i . 'min';
        return $diff->s . 'sec';
    }

    // Procent din durata estimata consumat
    public function getProgressPercentAttribute(): int
    {
        if (!$this->started_at || !$this->duration_minutes) return 0;
        if ($this->completed_at) return 100;
        $elapsed = $this->started_at->diffInMinutes(now());
        return min(100, (int) round(($elapsed / $this->duration_minutes) * 100));
    }
}