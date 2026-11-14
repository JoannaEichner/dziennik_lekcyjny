<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GradeHistory extends Model
{
    protected $fillable = [
        'grade_id',
        'changed_by',
        'old_grade',
        'new_grade',
    ];

    protected function casts(): array
    {
        return [
            'old_grade' => 'decimal:1',
            'new_grade' => 'decimal:1',
        ];
    }
}
