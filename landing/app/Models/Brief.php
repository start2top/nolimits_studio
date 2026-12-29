<?php

namespace App\Models;

use Database\Factories\BriefFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'contact', 'email', 'answers'])]
class Brief extends Model
{
    /** @use HasFactory<BriefFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'answers' => 'array',
        ];
    }
}
