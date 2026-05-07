<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'kelas',
        'tema',
        'status',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // =========================
    // ROLE CHECK
    // =========================
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isJuri()
    {
        return $this->role === 'juri';
    }

    public function isPeserta()
    {
        return $this->role === 'peserta';
    }

    // =========================
    // RELASI (PENTING 🔥)
    // =========================

    // peserta ikut lomba
    
    public function registrations()
{
    return $this->hasMany(\App\Models\Registration::class);
}

    // karya peserta
    public function submissions()
    {
        return $this->hasMany(Submission::class);
    }

    public function scores()
{
    return $this->hasMany(\App\Models\Score::class, 'juri_id');
}
}