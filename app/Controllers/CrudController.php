<?php
// index, create, store, edit, update, delete: module kasta wuu dhaxlaa
abstract class CrudController extends Controller
{
    protected string $page, $title;
    protected ?array $filter = null;          // [column, label, options]
    abstract protected function model(): Model;
    abstract protected function fields(): array;   // name => [label, type, options]
    abstract protected function columns(): array;  // column => label
    protected function check(array &$d, ?int $id): ?string { return null; }

    public function index(): void {
        $q = trim((string) ($_GET['q'] ?? '')); $f = (string) ($_GET['f'] ?? ''); $where = [];
        if ($this->filter && $f !== '') $where[$this->filter[0]] = $f;
        $this->view('crud/index', ['title' => $this->title, 'page' => $this->page, 'columns' => $this->columns(),
            'rows' => $this->model()->all($q, $where), 'q' => $q, 'f' => $f, 'filter' => $this->filter]);
    }
    protected function form(array $row, ?int $id): void {
        $this->view('crud/form', ['title' => $this->title, 'page' => $this->page,
            'fields' => $this->fields(), 'row' => $row, 'id' => $id]);
    }
    private function existing(): array {
        $row = $this->model()->find((int) ($_GET['id'] ?? 0));
        if (!$row) { flash('Xogta lama helin', 'danger'); redirect($this->page); }
        return $row;
    }
    public function create(): void { $this->form($_GET, null); }
    public function edit(): void { $row = $this->existing(); $this->form($row, $row['id']); }
    public function store(): void { $this->save(null); }
    public function update(): void { $this->save($this->existing()['id']); }
    public function delete(): void {
        $this->model()->delete($this->existing()['id']);
        flash('Waa la tirtiray'); redirect($this->page);
    }
    // Server-side validation
    private function save(?int $id): void {
        $d = []; $error = null;
        foreach ($this->fields() as $name => [$label, $type]) {
            $v = trim((string) ($_POST[$name] ?? '')); $d[$name] = $v;
            if ($type === 'password') continue;
            if ($v === '') $error = "$label waa qasab";
            elseif ($type === 'number' && (!is_numeric($v) || $v <= 0)) $error = "$label waa inuu ka weyn yahay 0";
            elseif ($type === 'select' && !array_key_exists($v, $this->fields()[$name][2])) $error = "$label waa khaldan";
            elseif ($type === 'date' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $v)) $error = "$label waa khaldan";
        }
        $error ??= $this->check($d, $id);
        if (!$error && !$this->persist($d, $id)) $error = 'Kursigan hore ayaa loo qabsaday';
        if ($error) { flash($error, 'danger'); $this->form($d, $id); return; }
        flash('Waa la kaydiyay'); redirect($this->page);
    }
    protected function persist(array $d, ?int $id): bool {
        $id ? $this->model()->update($id, $d) : $this->model()->create($d);
        return true;
    }
}
