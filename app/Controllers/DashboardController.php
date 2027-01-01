<?php
class DashboardController extends Controller {
    public function index(): void {
        $tickets = (new Booking())->all('', ['status' => 'confirmed']);
        $income = array_sum(array_column(array_filter($tickets, fn($t) => $t['payment_status'] === 'paid'), 'fare'));
        $this->view('dashboard/index', ['chart' => (new Booking())->perRoute(), 'cards' => [
            'Basas' => count((new Bus())->all()), 'Waddooyin' => count((new Route())->all()),
            'Safarro' => count((new Schedule())->all()), 'Tigidho' => count($tickets), 'Dakhli $' => number_format($income, 2)]]);
    }
}
