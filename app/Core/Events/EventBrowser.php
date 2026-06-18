<?php

namespace App\Core\Events;

use App\Core\Geo\CityDirectory;
use App\Data\EventFilters;
use App\Models\Event;
use App\Values\Place;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class EventBrowser
{
    public function __construct(private CityDirectory $cities) {}

    public function paginate(EventFilters $filters, int $perPage = 50): LengthAwarePaginator
    {
        $fromTimestamp = $filters->fromTimestamp();
        $place = $filters->city !== null ? $this->cities->find($filters->city) : null;

        return Event::query()
            ->with('user')
            ->withCount('attendances')
            ->when($filters->status, fn ($query, $status) => $query->where('status', $status))
            ->when($fromTimestamp, fn ($query, $timestamp) => $query->where('created_time', '>=', $timestamp))
            ->when($place, fn ($query, Place $place) => $this->whereNearCity($query, $place))
            ->orderBy('created_time', $filters->upcoming ? 'asc' : 'desc')
            ->paginate($perPage)
            ->withQueryString();
    }

    private function whereNearCity(Builder $query, Place $place): void
    {
        $jitter = CityDirectory::JITTER_DEGREES;
        $latitude = $place->coordinates->latitude;
        $longitude = $place->coordinates->longitude;

        $query
            ->whereBetween('latitude', [$latitude - $jitter, $latitude + $jitter])
            ->whereBetween('longitude', [$longitude - $jitter, $longitude + $jitter]);
    }
}
