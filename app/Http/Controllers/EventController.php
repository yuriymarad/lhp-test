<?php

namespace App\Http\Controllers;

use App\Core\Events\EventBrowser;
use App\Core\Events\EventCardPresenter;
use App\Core\Geo\CityDirectory;
use App\Data\EventFilters;
use App\Models\Event;
use App\Values\Place;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class EventController extends Controller
{
    public function __construct(
        private EventCardPresenter $presenter,
        private EventBrowser $browser,
        private CityDirectory $cities,
    ) {}

    public function index(Request $request): Response
    {
        return Inertia::render('Events/Index', [
            'filters' => [
                'status' => $request->status,
                'from' => $request->input('from', '2023-01-01'),
            ],
            'statuses' => ['draft', 'published', 'cancelled', 'sold_out'],
        ]);
    }

    public function data(Request $request): JsonResponse
    {
        [$events, $stats] = $this->loadListing($request);

        return response()->json([
            'data' => array_map(
                fn (Event $event) => $this->presenter->present($event)->toArray(),
                $events->items(),
            ),
            'current_page' => $events->currentPage(),
            'last_page' => $events->lastPage(),
            'total' => $events->total(),
            'stats' => $stats,
        ]);
    }

    public function visualOne(): Response
    {
        return Inertia::render('Events/VisualOne', [
            'cities' => $this->cityOptions(),
        ]);
    }

    public function visualTwo(): Response
    {
        return Inertia::render('Events/VisualTwo', [
            'cities' => $this->cityOptions(),
        ]);
    }

    private function cityOptions(): array
    {
        return array_map(
            fn (Place $place) => ['value' => $place->city, 'label' => $place->label()],
            $this->cities->all(),
        );
    }

    public function show(Event $event): Response
    {
        $event->load('user');

        return Inertia::render('Events/Show', [
            'event' => $event,
        ]);
    }

    private function loadListing(Request $request): array
    {
        $start = microtime(true);

        $events = $this->browser->paginate(EventFilters::fromRequest($request));

        $stats = [
            'ms' => (int) round((microtime(true) - $start) * 1000),
            'bytes' => strlen((string) json_encode($events->items())),
        ];

        return [$events, $stats];
    }
}
