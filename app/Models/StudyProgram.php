<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use Database\Factories\StudyProgramFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudyProgram extends Model
{
    /** @use HasFactory<StudyProgramFactory> */
    use HasFactory, HasUniqueSlug;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'slug',
        'name',
        'degree',
        'accreditation',
        'icon',
        'summary',
        'description',
        'competencies',
        'sort_order',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'competencies' => 'array',
            'sort_order' => 'integer',
        ];
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function degreeLabel(): string
    {
        return match ($this->degree) {
            'D4' => 'Sarjana Terapan (D4)',
            'D3' => 'Ahli Madya (D3)',
            default => (string) $this->degree,
        };
    }
}
