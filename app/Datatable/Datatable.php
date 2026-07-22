<?php

namespace App\Datatable;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class Datatable
{
    protected ?Builder $query = null;
    /** @var array<Column> */
    protected array $columns = [];
    protected int $perPage = 10;
    protected ?LengthAwarePaginator $cachedRecords = null;
    protected ?string $heading = null;

    protected ?string $description = null;

    protected ?string $emptyStateHeading = null;

    protected ?string $emptyStateDescription = null;

    protected ?string $emptyStateIcon = null;
    /** @var array<Action> */
    protected array $actions = [];
    /** @var array<Action> */
    protected array $headerActions = [];

    protected function __construct()
    {
    }

    public static function make(): static
    {
        return new static();
    }

    public function query(Builder $query): static
    {
        $this->query = $query;
        return $this;
    }

    /**
     * @param array<Column> $columns
     */
    public function columns(array $columns): static
    {
        $this->columns = $columns;
        return $this;
    }

    public function perPage(int $perPage): static
    {
        $this->perPage = $perPage;
        return $this;
    }

    /**
     * @param array<Action> $recordActions
     */
    public function recordActions(array $recordActions): static
    {
        $this->actions = $recordActions;
        return $this;
    }

    /**
     * @param array<Action> $headerActions
     */
    public function headerActions(array $headerActions): static
    {
        $this->headerActions = $headerActions;

        return $this;
    }

    public function heading(string $heading): static
    {
        $this->heading = $heading;
        return $this;
    }

    public function description(string $description): static
    {
        $this->description = $description;
        return $this;
    }

    public function emptyStateHeading(string $heading): static
    {
        $this->emptyStateHeading = $heading;
        return $this;
    }

    public function emptyStateDescription(string $description): static
    {
        $this->emptyStateDescription = $description;
        return $this;
    }

    public function emptyStateIcon(string $icon): static
    {
        $this->emptyStateIcon = $icon;
        return $this;
    }

    public function getRecords(): LengthAwarePaginator
    {
        return $this->cachedRecords ??= $this->query->paginate($this->perPage);
    }

    public function getColumns(): array
    {
        return $this->columns;
    }

    public function getRecordActions(): array
    {
        return $this->actions;
    }

    public function getHeaderActions(): array
    {
        return $this->headerActions;
    }

    public function getHeading(): ?string
    {
        return $this->heading;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getEmptyStateHeading(): string
    {
        return $this->emptyStateHeading ?? __('common.no_records');
    }

    public function getEmptyStateDescription(): ?string
    {
        return $this->emptyStateDescription;
    }

    public function getEmptyStateIcon(): string
    {
        return $this->emptyStateIcon ?? 'lucide-inbox';
    }
}
