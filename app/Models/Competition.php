<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Competition extends Model
{
    protected $fillable = [
    'name',
    'description',
    'image',
    'max_participants',
    'status',
    'start_date',
    'end_date'
];

public function registrations()
{
    return $this->hasMany(\App\Models\Registration::class);
}

public function submissions()
{
    return $this->hasMany(\App\Models\Submission::class);
}
    public function participants()
{
    return $this->hasMany(\App\Models\Registration::class, 'competition_id');
}

}