<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Note extends Model
{
    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'content',
        'is_public',
        'share_token',
        'share_slug',
    ];

    protected $casts = [
        'is_public' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(Attachment::class);
    }

    public function tokenUrl(): string
    {
        return url('/share?token=' . $this->share_token);
    }

    public function slugUrl(): ?string
    {
        if (!$this->share_slug) {
            return null;
        }

        return url('/' . $this->share_slug);
    }
}
