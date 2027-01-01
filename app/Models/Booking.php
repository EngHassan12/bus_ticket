<?php
class Booking extends Model {
    protected string $table = 'bookings';
    public array $search = ['passenger_name', 'phone', 'route'];
    protected function listSql(): string {
        return "SELECT k.*, s.travel_date, s.fare, CONCAT(r.origin, ' - ', r.destination) AS route
                FROM bookings k JOIN schedules s ON s.id = k.schedule_id JOIN routes r ON r.id = s.route_id";
    }
    public function takenSeats($schedule, $except = 0): array {
        return $this->run("SELECT seat_number FROM bookings WHERE schedule_id = ? AND status = 'confirmed' AND id <> ?",
            [$schedule, $except])->fetchAll(PDO::FETCH_COLUMN);
    }
    public function markPaid(int $id): bool {
        return $this->run("UPDATE bookings SET payment_status = 'paid'
                           WHERE id = ? AND status = 'confirmed' AND payment_status = 'unpaid'", [$id])->rowCount() === 1;
    }
    public function cancelUnpaidForUser(int $id, int $userId): bool {
        return $this->run("UPDATE bookings SET status = 'cancelled'
                           WHERE id = ? AND user_id = ? AND status = 'confirmed' AND payment_status = 'unpaid'",
            [$id, $userId])->rowCount() === 1;
    }
    // Transaction: laba qof isku kursi ma qaadan karaan
    public function save(array $d, $id = null): bool {
        db()->beginTransaction();
        $this->run('SELECT id FROM schedules WHERE id = ? FOR UPDATE', [$d['schedule_id']]);
        if ($d['status'] !== 'cancelled' && in_array($d['seat_number'], $this->takenSeats($d['schedule_id'], $id ?? 0))) {
            db()->rollBack(); return false;
        }
        $id ? $this->update($id, $d) : $this->create($d);
        db()->commit(); return true;
    }
    public function report(string $from, string $to, string $pay): array {
        $sql = "SELECT * FROM ({$this->listSql()}) t WHERE travel_date BETWEEN ? AND ?"; $p = [$from, $to];
        if ($pay !== '') { $sql .= ' AND payment_status = ?'; $p[] = $pay; }
        return $this->run("$sql ORDER BY travel_date", $p)->fetchAll();
    }
    public function perRoute(): array {
        return $this->run("SELECT route, COUNT(*) AS total FROM ({$this->listSql()}) t WHERE status = 'confirmed' GROUP BY route")->fetchAll();
    }
}
