<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;
use Laravel\Scout\Searchable;

class Person extends Model
{
    use Searchable;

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

    public function toSearchableArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'bio' => $this->bio,
        ];
    }

    public function videos(): BelongsToMany
    {
        return $this->belongsToMany(Video::class);
    }
}
