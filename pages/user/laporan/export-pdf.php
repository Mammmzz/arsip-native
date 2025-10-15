<?php
require_once '../../../includes/init.php';
requireUser();

// Verify CSRF
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
}

$user = currentUser();
$userId = $user['id'];

$conn = getConnection();

// Get filter parameters
$jenisSurat = $_POST['jenis_surat'] ?? 'semua';
$tanggalMulai = $_POST['tanggal_mulai'] ?? '';
$tanggalSelesai = $_POST['tanggal_selesai'] ?? '';

$suratMasuk = [];
$suratKeluar = [];

if ($tanggalMulai && $tanggalSelesai) {
    // Fetch Surat Masuk (only user's own data)
    if ($jenisSurat === 'masuk' || $jenisSurat === 'semua') {
        $querySM = "SELECT sm.*, u.name as user_name 
                    FROM surat_masuk sm 
                    LEFT JOIN users u ON sm.user_id = u.id 
                    WHERE sm.tanggal BETWEEN ? AND ? 
                    AND sm.user_id = ? 
                    ORDER BY sm.tanggal DESC";
        $stmt = $conn->prepare($querySM);
        $stmt->bind_param('ssi', $tanggalMulai, $tanggalSelesai, $userId);
        $stmt->execute();
        $resultSM = $stmt->get_result();
        while ($row = $resultSM->fetch_assoc()) {
            $suratMasuk[] = $row;
        }
    }

    // Fetch Surat Keluar (only user's own data)
    if ($jenisSurat === 'keluar' || $jenisSurat === 'semua') {
        $querySK = "SELECT sk.*, u.name as user_name 
                    FROM surat_keluar sk 
                    LEFT JOIN users u ON sk.user_id = u.id 
                    WHERE sk.tanggal BETWEEN ? AND ? 
                    AND sk.user_id = ? 
                    ORDER BY sk.tanggal DESC";
        $stmt = $conn->prepare($querySK);
        $stmt->bind_param('ssi', $tanggalMulai, $tanggalSelesai, $userId);
        $stmt->execute();
        $resultSK = $stmt->get_result();
        while ($row = $resultSK->fetch_assoc()) {
            $suratKeluar[] = $row;
        }
    }
}

// Load TCPDF
require_once '../../../vendor/tcpdf/tcpdf.php';

// Create PDF
$pdf = new TCPDF('L', 'mm', 'A4', true, 'UTF-8');

// Set document information
$pdf->SetCreator('E-arsip OSSMEKGATA 25');
$pdf->SetAuthor('OSIS SMK Negeri 3 Tuban');
$pdf->SetTitle('Laporan Surat');
$pdf->SetSubject('Laporan Surat Masuk dan Keluar');

// Remove default header/footer
$pdf->setPrintHeader(false);
$pdf->setPrintFooter(false);

// Set margins
$pdf->SetMargins(15, 15, 15);
$pdf->SetAutoPageBreak(true, 15);

// Add a page
$pdf->AddPage();

// Set font
$pdf->SetFont('helvetica', '', 10);

// Title
$pdf->SetFont('helvetica', 'B', 16);
$pdf->Cell(0, 10, 'LAPORAN SURAT', 0, 1, 'C');
$pdf->SetFont('helvetica', '', 11);
$pdf->Cell(0, 6, 'E-arsip OSSMEKGATA 25', 0, 1, 'C');
$pdf->Cell(0, 6, 'OSIS SMK Negeri 3 Tuban', 0, 1, 'C');
$pdf->Ln(5);

// Period info
$pdf->SetFont('helvetica', 'B', 10);
$pdf->Cell(0, 6, 'Periode: ' . formatTanggalIndonesia($tanggalMulai) . ' s/d ' . formatTanggalIndonesia($tanggalSelesai), 0, 1, 'L');
$jenisSuratLabel = $jenisSurat === 'masuk' ? 'Surat Masuk' : ($jenisSurat === 'keluar' ? 'Surat Keluar' : 'Semua Surat');
$pdf->Cell(0, 6, 'Jenis: ' . $jenisSuratLabel, 0, 1, 'L');
$pdf->Cell(0, 6, 'Dibuat oleh: ' . $user['name'], 0, 1, 'L');
$pdf->Ln(3);

// Surat Masuk Table
if (($jenisSurat === 'masuk' || $jenisSurat === 'semua') && count($suratMasuk) > 0) {
    $pdf->SetFont('helvetica', 'B', 11);
    $pdf->SetFillColor(78, 115, 223);
    $pdf->SetTextColor(255, 255, 255);
    $pdf->Cell(0, 7, 'SURAT MASUK (' . count($suratMasuk) . ')', 0, 1, 'L', true);
    $pdf->SetTextColor(0, 0, 0);
    $pdf->Ln(2);
    
    // Table header
    $pdf->SetFont('helvetica', 'B', 9);
    $pdf->SetFillColor(230, 230, 230);
    $pdf->Cell(10, 7, 'No', 1, 0, 'C', true);
    $pdf->Cell(40, 7, 'No. Surat', 1, 0, 'C', true);
    $pdf->Cell(60, 7, 'Pengirim', 1, 0, 'C', true);
    $pdf->Cell(35, 7, 'Tanggal', 1, 0, 'C', true);
    $pdf->Cell(120, 7, 'Perihal', 1, 1, 'C', true);
    
    // Table body
    $pdf->SetFont('helvetica', '', 8);
    foreach ($suratMasuk as $index => $surat) {
        $pdf->Cell(10, 6, $index + 1, 1, 0, 'C');
        $pdf->Cell(40, 6, $surat['no_surat'], 1, 0, 'L');
        $pdf->Cell(60, 6, $surat['pengirim'], 1, 0, 'L');
        $pdf->Cell(35, 6, formatTanggalIndonesia($surat['tanggal']), 1, 0, 'C');
        $pdf->Cell(120, 6, substr($surat['perihal'], 0, 80), 1, 1, 'L');
    }
    $pdf->Ln(5);
}

// Surat Keluar Table
if (($jenisSurat === 'keluar' || $jenisSurat === 'semua') && count($suratKeluar) > 0) {
    $pdf->SetFont('helvetica', 'B', 11);
    $pdf->SetFillColor(28, 200, 138);
    $pdf->SetTextColor(255, 255, 255);
    $pdf->Cell(0, 7, 'SURAT KELUAR (' . count($suratKeluar) . ')', 0, 1, 'L', true);
    $pdf->SetTextColor(0, 0, 0);
    $pdf->Ln(2);
    
    // Table header
    $pdf->SetFont('helvetica', 'B', 9);
    $pdf->SetFillColor(230, 230, 230);
    $pdf->Cell(10, 7, 'No', 1, 0, 'C', true);
    $pdf->Cell(40, 7, 'No. Surat', 1, 0, 'C', true);
    $pdf->Cell(60, 7, 'Penerima', 1, 0, 'C', true);
    $pdf->Cell(35, 7, 'Tanggal', 1, 0, 'C', true);
    $pdf->Cell(120, 7, 'Perihal', 1, 1, 'C', true);
    
    // Table body
    $pdf->SetFont('helvetica', '', 8);
    foreach ($suratKeluar as $index => $surat) {
        $pdf->Cell(10, 6, $index + 1, 1, 0, 'C');
        $pdf->Cell(40, 6, $surat['no_surat'], 1, 0, 'L');
        $pdf->Cell(60, 6, $surat['penerima'], 1, 0, 'L');
        $pdf->Cell(35, 6, formatTanggalIndonesia($surat['tanggal']), 1, 0, 'C');
        $pdf->Cell(120, 6, substr($surat['perihal'], 0, 80), 1, 1, 'L');
    }
}

// Footer
$pdf->Ln(10);
$pdf->SetFont('helvetica', 'I', 8);
$pdf->Cell(0, 6, 'Dicetak pada: ' . date('d F Y H:i:s'), 0, 1, 'R');

// Output PDF
$filename = 'laporan-surat-' . date('Y-m-d') . '.pdf';
$pdf->Output($filename, 'D');
exit;

