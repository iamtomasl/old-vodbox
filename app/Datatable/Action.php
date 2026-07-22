<?php

namespace App\Datatable;

use Closure;

class Action
{
    protected string $label = '';

    protected ?string $icon = null;

    protected string $variant = 'ghost';

    protected string|Closure|null $url = null;

    protected string $method = 'GET';
    protected bool $isIconButton = false;

    protected bool|Closure $visible = true;

    protected bool $requiresConfirmation = false;

    protected ?string $confirmationMessage = null;

    protected function __construct(protected string $name)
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

    public function icon(string $icon): static
    {
        $this->icon = $icon;
        return $this;
    }

    public function variant(string $variant): static
    {
        $this->variant = $variant;
        return $this;
    }

    /**
     * @param string|Closure(mixed $record): string $url
     */
    public function url(string|Closure $url): static
    {
        $this->url = $url;
        return $this;
    }

    public function method(string $method): static
    {
        $this->method = strtoupper($method);
        return $this;
    }

    public function visible(bool|Closure $condition): static
    {
        $this->visible = $condition;
        return $this;
    }

    public function iconButton(bool $condition = true): static
    {
        $this->isIconButton = $condition;
        return $this;
    }

    public function requiresConfirmation(?string $message = null): static
    {
        $this->requiresConfirmation = true;
        $this->confirmationMessage = $message;
        return $this;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getLabel(): string
    {
        return $this->label;
    }

    public function getIcon(): ?string
    {
        return $this->icon;
    }

    public function getVariant(): string
    {
        return $this->variant;
    }

    public function getMethod(): string
    {
        return $this->method;
    }

    public function isConfirmationRequired(): bool
    {
        return $this->requiresConfirmation;
    }

    public function isIconButton(): bool
    {
        return $this->isIconButton;
    }

    public function getConfirmationMessage(): string
    {
        return $this->confirmationMessage ?? __('common.confirm_action');
    }

    public function getUrl(mixed $record = null): ?string
    {
        if ($this->url instanceof Closure) {
            return ($this->url)($record);
        }

        return $this->url;
    }

    public function isVisible(mixed $record = null): bool
    {
        if ($this->visible instanceof Closure) {
            return (bool) ($this->visible)($record);
        }

        return $this->visible;
    }
}
