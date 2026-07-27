<?php

namespace App\Datatable;

use Closure;
use Illuminate\Support\Str;

abstract class Column
{
    protected ?string $label = null;
    protected ?Closure $formatStateUsing = null;
    protected bool|Closure $visible = true;
    protected bool $isBadge = false;
    protected string|Closure|null $color = null;

    public function __construct(protected string $name)
    {
    }

    public static function make(string $name): static
    {
        return new static($name);
    }

    public function label(string $label): static
    {
        $this->label = $label;
        return $this;
    }

    /**
     * @param Closure(mixed $state, mixed $record): mixed $callback
     */
    public function formatStateUsing(Closure $callback): static
    {
        $this->formatStateUsing = $callback;

        return $this;
    }

    public function visible(bool|Closure $condition): static
    {
        $this->visible = $condition;
        return $this;
    }

    public function badge(bool $condition = true): static
    {
        $this->isBadge = $condition;
        return $this;
    }

    /**
     * @param string|Closure(mixed $state): string $color
     */
    public function color(string|Closure $color): static
    {
        $this->color = $color;
        return $this;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getLabel(): string
    {
        return $this->label ?? Str::headline($this->name);
    }

    public function getState(mixed $record): mixed
    {
        $state = data_get($record, $this->name);

        if ($this->formatStateUsing) {
            $state = ($this->formatStateUsing)($state, $record);
        }

        return $state;
    }

    public function getRawState(mixed $record): mixed
    {
        return data_get($record, $this->name);
    }

    public function isBadge(): bool
    {
        return $this->isBadge;
    }

    public function getColor(mixed $record): ?string
    {
        if ($this->color instanceof Closure) {
            return ($this->color)($this->getRawState($record));
        }

        return $this->color;
    }

    public function isVisible(): bool
    {
        if ($this->visible instanceof Closure) {
            return (bool) ($this->visible)();
        }

        return $this->visible;
    }
}
