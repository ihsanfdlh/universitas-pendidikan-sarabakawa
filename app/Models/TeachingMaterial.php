<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TeachingMaterial extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'study_program_id',
        'title',
        'slug',
        'category',
        'lecturer_name',
        'description',
        'file_path',
        'file_type',
        'file_size',
        'download_count',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'download_count' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function studyProgram(): BelongsTo
    {
        return $this->belongsTo(StudyProgram::class);
    }

    public function badgeClass(): string
    {
        return match ($this->category) {
            'RPS' => 'bg-academic-blue text-on-academic-blue',
            'Modul' => 'bg-accent-gold text-on-accent-gold',
            'Silabus' => 'bg-deep-navy text-on-deep-navy',
            default => 'bg-success text-on-success',
        };
    }

    public function iconName(): string
    {
        return match ($this->category) {
            'RPS' => 'description',
            'Modul' => 'menu_book',
            'Silabus' => 'article',
            default => 'co_present',
        };
    }
}
