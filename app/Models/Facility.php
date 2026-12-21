<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'category',
        'description',
        'image',
    ];

    public function imageUrl(): string
    {
        if (! $this->image) {
            return asset('images/fasilitas-1.jpg');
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

    public function categoryBadgeClass(): string
    {
        return match ($this->category) {
            'Laboratorium' => 'bg-primary-container text-on-primary-container',
            'Perpustakaan', 'Studio Digital' => 'bg-secondary-container text-on-secondary-container',
            default => 'bg-accent-container text-on-accent-container',
        };
    }
}
