<?php
class ScheduleController extends CrudController {
    protected string $page = 'schedules', $title = 'Safarrada';
    protected function model(): Model { return new Schedule(); }
    protected function columns(): array { return ['bus_name' => 'Bas', 'route' => 'Waddo', 'travel_date' => 'Taariikh', 'departure_time' => 'Saacad', 'fare' => 'Qiime $']; }
    protected function fields(): array {
        $buses = []; foreach ((new Bus())->all('', ['status' => 'active']) as $b) $buses[$b['id']] = $b['bus_name'];
        $routes = []; foreach ((new Route())->all() as $r) $routes[$r['id']] = $r['origin'] . ' - ' . $r['destination'];
        return ['bus_id' => ['Bas', 'select', $buses], 'route_id' => ['Waddo', 'select', $routes],
                'travel_date' => ['Taariikh', 'date'], 'departure_time' => ['Saacad', 'time'], 'fare' => ['Qiimaha', 'number']];
    }
}
