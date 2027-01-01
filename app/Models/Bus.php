<?php
class Bus extends Model {
    protected string $table = 'buses';
    public array $search = ['bus_number', 'bus_name'];
}
