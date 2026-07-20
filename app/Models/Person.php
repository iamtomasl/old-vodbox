<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class Person extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'bio',
    ];

    public static function boot(): void
    {
        parent::boot();

        static::saving(function (Person $person) {
            if (empty($person->slug) || $person->isDirty('name')) {
                $person->slug = Str::slug($person->name);
            }
        });
    }

    public function resolveRouteBinding($value, $field = null): static|null
    {
        $id = (int) Str::before($value, '-');

        return $this->where($this->getKeyName(), $id)->firstOrFail();
    }

    public function getRouteKey(): string
    {
        return $this->getKey() . '-' . $this->slug;
    }

    public function videos(): BelongsToMany
    {
        return $this->belongsToMany(Video::class);
    }
}
