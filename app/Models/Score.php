<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Score extends Model
{
    protected $fillable = ['submission_id','juri_id','score'];

    public function submission()
    {
        return $this->belongsTo(Submission::class);
    }

    public function juri()
    {
        return $this->belongsTo(User::class, 'juri_id');
    }
}