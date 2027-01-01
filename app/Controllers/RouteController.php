<?php
class RouteController extends CrudController {
    protected string $page = 'routes', $title = 'Waddooyinka';
    protected function model(): Model { return new Route(); }
    protected function columns(): array { return ['origin' => 'Laga baxayo', 'destination' => 'Loo socdo', 'distance_km' => 'KM']; }
    protected function fields(): array {
        return ['origin' => ['Laga baxayo', 'text'], 'destination' => ['Loo socdo', 'text'], 'distance_km' => ['Masaafada', 'number']];
    }
    protected function check(array &$d, ?int $id): ?string {
        return strcasecmp($d['origin'], $d['destination']) === 0 ? 'Labada magaalo isku mid ma noqon karaan' : null;
    }
}
