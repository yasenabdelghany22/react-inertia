<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Storage;

class Puppy extends Model
{

    protected $guarded = ['user_id'];
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function likedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }
    protected static function booted(): void
    {
        static::deleted(function (Puppy $puppy) {
            if ($puppy->image_url) {
                $imagePath = str_replace('/storage/', '', $puppy->image_url);
                if (Storage::disk('public')->exists($imagePath)) {
                    Storage::disk('public')->delete($imagePath);
                }
            }
        });
    }
}
