<?php
class BookingController extends CrudController {
    protected string $page = 'bookings', $title = 'Tigidhada';
    protected ?array $filter = ['payment_status', 'Lacag', ['unpaid' => 'unpaid', 'paid' => 'paid']];
    protected function model(): Model { return new Booking(); }
    protected function columns(): array { return ['passenger_name' => 'Rakaab', 'phone' => 'Telefoon', 'route' => 'Safar', 'travel_date' => 'Taariikh', 'seat_number' => 'Kursi', 'payment_status' => 'Lacag', 'status' => 'Status']; }

    private function schedules(): array {
        $list = [];
        foreach ((new Schedule())->all() as $s) {
            if (role() === 'passenger' && $s['travel_date'] < date('Y-m-d')) continue;
            $list[$s['id']] = "{$s['route']} | {$s['travel_date']} {$s['departure_time']} | \${$s['fare']}";
        }
        return $list;
    }
    protected function fields(): array {
        $f = ['schedule_id' => ['Safar', 'select', $this->schedules()], 'seat_number' => ['Kursi', 'number'],
              'passenger_name' => ['Magaca rakaabka', 'text'], 'phone' => ['Telefoon', 'text']];
        if (role() !== 'passenger') {
            $f['payment_status'] = ['Lacag', 'select', $this->filter[2]];
            $f['status'] = ['Status', 'select', ['confirmed' => 'confirmed', 'cancelled' => 'cancelled']];
        }
        return $f;
    }
    public function index(): void {
        if (role() !== 'passenger') { parent::index(); return; }
        $this->view('crud/index', ['title' => 'Tigidhadayda', 'page' => 'bookings', 'columns' => $this->columns(), 'q' => '', 'f' => '', 'filter' => null,
            'rows' => (new Booking())->all('', ['user_id' => $_SESSION['user']['id']])]);
    }
    protected function form(array $row, ?int $id): void {
        $sid = (int) ($row['schedule_id'] ?? 0); $capacity = 0; $taken = [];
        foreach ((new Schedule())->all('', ['id' => $sid]) as $s) {
            $capacity = $s['capacity']; $taken = (new Booking())->takenSeats($sid, $id ?? 0);
        }
        $this->view('bookings/form', ['fields' => $this->fields(), 'row' => $row, 'id' => $id, 'capacity' => $capacity, 'taken' => $taken]);
    }
    protected function check(array &$d, ?int $id): ?string {
        $schedules = (new Schedule())->all('', ['id' => $d['schedule_id']]);
        if (!$schedules) return 'Safarka lama helin';
        $s = $schedules[0];
        $seat = filter_var($d['seat_number'], FILTER_VALIDATE_INT);
        if ($seat === false || $seat < 1 || $seat > (int) $s['capacity']) return 'Kursi khaldan';
        $d['seat_number'] = $seat;
        if (role() === 'passenger') {
            if ($s['travel_date'] < date('Y-m-d')) return 'Safarku hore ayuu u dhacay';
            $d += ['payment_status' => 'unpaid', 'status' => 'confirmed'];
        }
        if (!$id) $d['user_id'] = $_SESSION['user']['id'];
        return null;
    }
    protected function persist(array $d, ?int $id): bool { return (new Booking())->save($d, $id); }
    public function pay(): void {
        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
        if ($id === false || $id < 1 || !(new Booking())->markPaid($id)) {
            flash('Tigidhka lama helin ama lama bixin karo', 'danger'); redirect('bookings');
        }
        flash('Lacagta waa la xaqiijiyay'); redirect('bookings');
    }
    public function delete(): void {
        if (role() !== 'passenger') { parent::delete(); return; }
        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
        if ($id !== false && $id > 0 && (new Booking())->cancelUnpaidForUser($id, (int) $_SESSION['user']['id'])) {
            flash('Tigidhka waa la joojiyay');
        } else flash('Lama joojin karo', 'danger');
        redirect('bookings');
    }
}
