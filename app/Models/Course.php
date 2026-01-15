<?php

namespace App\Models;

use App\Models\CandidateCourse;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Course extends Model
{
    /** @use HasFactory<\Database\Factories\CourseFactory> */
    use HasFactory;

    protected $fillable = [
        'date',
        'instructor',
    ];

    public function casts()
    {
        return [
            'date' => 'datetime',
        ];
    }

    public function candidates(): BelongsToMany
    {
        return $this->belongsToMany(Candidate::class)
            ->withPivot('id', 'receipt_path', 'created_at', 'updated_at')
            ->using(CandidateCourse::class);
    }
}
