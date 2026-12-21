<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'type',
        'excerpt',
        'content',
        'thumbnail',
        'is_published',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function thumbnailUrl(): string
    {
        if (! $this->thumbnail) {
            return asset('images/berita-1.jpg');
        }

        if (str_starts_with($this->thumbnail, 'http://') || str_starts_with($this->thumbnail, 'https://') || str_starts_with($this->thumbnail, 'images/')) {
            return asset($this->thumbnail);
        }

        $disk = config('filesystems.media_disk', 'public');

        if ($disk === 'public') {
            return asset('storage/' . ltrim($this->thumbnail, '/'));
        }

        return \Illuminate\Support\Facades\Storage::disk($disk)->url(ltrim($this->thumbnail, '/'));
    }

    public function typeLabel(): string
    {
        return $this->type === 'pengumuman' ? 'Pengumuman' : 'Berita';
    }

    public function badgeClass(): string
    {
        return $this->type === 'pengumuman'
            ? 'bg-accent-container text-on-accent-container'
            : 'bg-primary-container text-on-primary-container';
    }

    public function bgClass(): string
    {
        return $this->type === 'pengumuman' ? 'bg-accent-container' : 'bg-primary-container';
    }
}
