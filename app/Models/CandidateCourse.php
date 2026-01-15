<?php

namespace App\Models;

use App\Models\Course;
use App\Models\Candidate;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CandidateCourse extends Pivot
{
    public function candidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
}
