<?php
// Aabaha Models-ka: dhammaan query-yadu waa prepared statements
abstract class Model
{
    protected string $table;
    public array $search = [];

    protected function listSql(): string { return "SELECT * FROM {$this->table}"; }

    protected function run(string $sql, array $p = []): PDOStatement {
        $st = db()->prepare($sql); $st->execute($p); return $st;
    }
    // $where: magacyada columns-ka waxay ka yimaadaan code-ka oo keliya
    public function all(string $q = '', array $where = []): array {
        $sql = "SELECT * FROM ({$this->listSql()}) t WHERE 1=1"; $p = [];
        if ($q !== '' && $this->search) {
            $sql .= ' AND (' . implode(' OR ', array_map(fn($c) => "$c LIKE ?", $this->search)) . ')';
            $p = array_fill(0, count($this->search), "%$q%");
        }
        foreach ($where as $col => $val) { $sql .= " AND $col = ?"; $p[] = $val; }
        return $this->run("$sql ORDER BY id DESC", $p)->fetchAll();
    }
    public function find($id): ?array {
        return $this->run("SELECT * FROM {$this->table} WHERE id = ?", [$id])->fetch() ?: null;
    }
    public function create(array $d): void {
        $marks = implode(',', array_fill(0, count($d), '?'));
        $this->run("INSERT INTO {$this->table} (" . implode(',', array_keys($d)) . ") VALUES ($marks)", array_values($d));
    }
    public function update($id, array $d): void {
        $set = implode(',', array_map(fn($c) => "$c = ?", array_keys($d)));
        $this->run("UPDATE {$this->table} SET $set WHERE id = ?", [...array_values($d), $id]);
    }
    public function delete($id): void { $this->run("DELETE FROM {$this->table} WHERE id = ?", [$id]); }
}
