<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait HasPublicationSchedule
{
    public function scopePublicationDue(Builder $query): Builder
    {
        return $query->where(fn (Builder $query) => $query
            ->whereNull('published_at')->orWhere('published_at', '<=', now()));
    }

    public function scopeScheduled(Builder $query): Builder
    {
        return $query->where('status', 'published')->where('published_at', '>', now());
    }

    public function isScheduled(): bool
    {
        return $this->status === 'published' && ($this->published_at?->isFuture() ?? false);
    }

    public function isPubliclyAvailable(): bool
    {
        return $this->status === 'published' && !$this->isScheduled();
    }
}
