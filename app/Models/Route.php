<?php
class Route extends Model {
    protected string $table = 'routes';
    public array $search = ['origin', 'destination'];
}
