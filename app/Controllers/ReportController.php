<?php
class ReportController extends Controller {
    private array $heads = ['passenger_name' => 'Rakaab', 'route' => 'Safar', 'travel_date' => 'Taariikh', 'seat_number' => 'Kursi', 'fare' => 'Qiime', 'payment_status' => 'Lacag', 'status' => 'Status'];
    private function criteria(): array {
        return ['from' => (string) ($_GET['from'] ?? date('Y-m-01')), 'to' => (string) ($_GET['to'] ?? date('Y-m-d', strtotime('+30 days'))),
                'pay' => (string) ($_GET['pay'] ?? '')];
    }
    private function rows(): array { return (new Booking())->report(...array_values($this->criteria())); }
    public function index(): void { $this->view('reports/index', $this->criteria() + ['heads' => $this->heads, 'rows' => $this->rows()]); }
    public function csv(): void {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="report.csv"');
        $out = fopen('php://output', 'w'); fputcsv($out, array_values($this->heads), ',', '"', '');
        foreach ($this->rows() as $r) {   // ka hortag formula Excel
            fputcsv($out, array_map(fn($k) => preg_match('/^[=+\-@]/', (string) $r[$k]) ? "'" . $r[$k] : $r[$k], array_keys($this->heads)), ',', '"', '');
        }
    }
    public function pdf(): void {
        require __DIR__ . '/../../lib/fpdf.php';
        $pdf = new FPDF('L'); $pdf->AddPage(); $pdf->SetFont('Arial', 'B', 14);
        $pdf->Cell(0, 10, 'Bus Ticket Report', 0, 1);
        $text = static fn($value) => iconv('UTF-8', 'windows-1252//TRANSLIT//IGNORE', (string) $value);
        foreach ($this->rows() as $row) {
            foreach ($this->heads as $key => $label) {
                $pdf->SetFont('Arial', 'B', 9);
                $pdf->Cell(35, 6, $text("$label:"), 0, 0);
                $pdf->SetFont('Arial', '', 9);
                $pdf->MultiCell(0, 6, $text($row[$key]), 0, 'L');
            }
            $pdf->Ln(2);
        }
        $pdf->Output('D', 'report.pdf');
    }
}
