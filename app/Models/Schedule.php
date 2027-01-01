<?php
class Schedule extends Model {
    protected string $table = 'schedules';
    public array $search = ['bus_name', 'route', 'travel_date'];
    protected function listSql(): string {
        return "SELECT s.*, b.bus_name, b.capacity, CONCAT(r.origin, ' - ', r.destination) AS route
                FROM schedules s JOIN buses b ON b.id = s.bus_id JOIN routes r ON r.id = s.route_id";
    }
}
