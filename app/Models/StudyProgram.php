<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StudyProgram extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'degree',
        'faculty',
        'accreditation',
        'description',
        'image',
    ];

    public function teachingMaterials(): HasMany
    {
        return $this->hasMany(TeachingMaterial::class);
    }

    public function imageUrl(): string
    {
        if (! $this->image) {
            return asset('images/hero.jpg');
        }

        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://') || str_starts_with($this->image, 'images/')) {
            return asset($this->image);
        }

        $disk = config('filesystems.media_disk', 'public');

        if ($disk === 'public') {
            return asset('storage/' . ltrim($this->image, '/'));
        }

        return \Illuminate\Support\Facades\Storage::disk($disk)->url(ltrim($this->image, '/'));
    }

    public function degreeLabel(): string
    {
        return match ($this->degree) {
            'S1' => 'S1 • Sarjana',
            'S2' => 'S2 • Magister',
            'PPG' => 'PPG • Profesi',
            default => $this->degree,
        };
    }

    public function degreeBadgeClass(): string
    {
        return match ($this->degree) {
            'S2' => 'bg-secondary-container text-on-secondary-container',
            'PPG' => 'bg-accent-container text-on-accent-container',
            default => 'bg-primary-container text-on-primary-container',
        };
    }

    public function iconName(): string
    {
        return match ($this->degree) {
            'S2' => 'devices',
            'PPG' => 'workspace_premium',
            default => 'school',
        };
    }

    public function iconClass(): string
    {
        return $this->degree === 'PPG' ? 'text-accent-gold' : 'text-academic-blue';
    }
}
