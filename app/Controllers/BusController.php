<?php
class BusController extends CrudController {
    protected string $page = 'buses', $title = 'Basaska';
    protected ?array $filter = ['status', 'Status', ['active' => 'active', 'maintenance' => 'maintenance']];
    protected function model(): Model { return new Bus(); }
    protected function columns(): array { return ['bus_number' => 'Lambar', 'bus_name' => 'Magac', 'capacity' => 'Kuraas', 'status' => 'Status']; }
    protected function fields(): array {
        return ['bus_number' => ['Lambarka', 'text'], 'bus_name' => ['Magaca', 'text'], 'capacity' => ['Kuraasta', 'number'],
                'status' => ['Status', 'select', $this->filter[2]]];
    }
}
