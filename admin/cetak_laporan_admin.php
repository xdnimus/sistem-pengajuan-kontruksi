<?php
// 1. Setup Environment
session_start();
require('fpdf/fpdf.php'); // Pastikan path fpdf benar
include '../connection.php';

// 2. Cek Akses Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    die("Akses Ditolak. Khusus Administrator.");
}

// 3. Class PDF Custom
class PDF extends FPDF
{
    function Header()
    {
        // Judul Laporan
        $this->SetFont('Arial','B',16);
        $this->Cell(0,10,'LAPORAN KEUANGAN & STATISTIK PROYEK',0,1,'C');
        
        // Sub-Header
        $this->SetFont('Arial','',10);
        $this->Cell(0,5,'CV. ALKASVA - Administrator Panel',0,1,'C');
        $this->Cell(0,5,'Dicetak pada: ' . date('d F Y, H:i'),0,1,'C');
        $this->Ln(10);
    }

    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial','I',8);
        $this->Cell(0,10,'Halaman '.$this->PageNo().'/{nb} | CV. Alkasva System',0,0,'C');
    }

    // Fungsi untuk membuat judul seksi
    function SectionTitle($label)
    {
        $this->SetFont('Arial','B',12);
        $this->SetFillColor(230,230,230);
        $this->Cell(0,10,"  $label",0,1,'L',true);
        $this->Ln(4);
    }
}

// 4. Ambil Data Statistik (Ringkasan)
// Total Pendapatan
$q_duit = mysqli_query($conn, "SELECT SUM(gross_amount) as total FROM transaksi WHERE status_transaksi='success'");
$d_duit = mysqli_fetch_assoc($q_duit);
$total_pendapatan = $d_duit['total'] ?? 0;

// Total Proyek
$q_proyek = mysqli_query($conn, "SELECT COUNT(*) as total FROM pengajuan");
$d_proyek = mysqli_fetch_assoc($q_proyek);
$total_proyek = $d_proyek['total'];

// Klien Aktif
$q_klien = mysqli_query($conn, "SELECT COUNT(*) as total FROM klien");
$d_klien = mysqli_fetch_assoc($q_klien);
$total_klien = $d_klien['total'];

// 5. Inisialisasi PDF
$pdf = new PDF('P','mm','A4'); // P = Portrait
$pdf->AliasNbPages();
$pdf->AddPage();

// --- BAGIAN 1: RINGKASAN EKSEKUTIF ---
$pdf->SectionTitle('RINGKASAN EKSEKUTIF');

$pdf->SetFont('Arial','',10);
// Kotak Statistik (Manual Layout)
$pdf->Cell(60, 10, 'Total Pendapatan', 1, 0, 'L');
$pdf->SetFont('Arial','B',10);
$pdf->Cell(130, 10, 'Rp ' . number_format($total_pendapatan, 0, ',', '.'), 1, 1, 'R');

$pdf->SetFont('Arial','',10);
$pdf->Cell(60, 10, 'Jumlah Proyek Masuk', 1, 0, 'L');
$pdf->SetFont('Arial','B',10);
$pdf->Cell(130, 10, $total_proyek . ' Proyek', 1, 1, 'R');

$pdf->SetFont('Arial','',10);
$pdf->Cell(60, 10, 'Jumlah Klien Terdaftar', 1, 0, 'L');
$pdf->SetFont('Arial','B',10);
$pdf->Cell(130, 10, $total_klien . ' Klien', 1, 1, 'R');

$pdf->Ln(10); // Spasi

// --- BAGIAN 2: TABEL RINCIAN TRANSAKSI ---
$pdf->SectionTitle('RINCIAN TRANSAKSI MASUK (SUCCESS)');

// Header Tabel
$pdf->SetFont('Arial','B',9);
$pdf->SetFillColor(26, 35, 126); // Warna Biru Alkasva
$pdf->SetTextColor(255); // Putih

$pdf->Cell(10, 10, 'No', 1, 0, 'C', true);
$pdf->Cell(35, 10, 'ID Transaksi', 1, 0, 'C', true);
$pdf->Cell(45, 10, 'Nama Klien', 1, 0, 'L', true); // Align Left biar rapi
$pdf->Cell(35, 10, 'Tipe Bayar', 1, 0, 'C', true);
$pdf->Cell(30, 10, 'Tanggal', 1, 0, 'C', true);
$pdf->Cell(35, 10, 'Nominal (Rp)', 1, 1, 'R', true); // Align Right untuk angka

// Reset Font untuk Body Tabel
$pdf->SetFont('Arial','',9);
$pdf->SetTextColor(0); // Hitam

// Query Transaksi
$query_transaksi = "SELECT t.*, k.nama_klien 
                    FROM transaksi t 
                    JOIN klien k ON t.klien_id = k.klien_id 
                    WHERE t.status_transaksi = 'success' 
                    ORDER BY t.waktu_transaksi DESC";
$result = mysqli_query($conn, $query_transaksi);
$no = 1;

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $pdf->Cell(10, 8, $no++, 1, 0, 'C');
        $pdf->Cell(35, 8, $row['order_id'], 1, 0, 'C');
        
        // Potong nama jika terlalu panjang
        $nama = substr($row['nama_klien'], 0, 22);
        $pdf->Cell(45, 8, $nama, 1, 0, 'L');
        
        $pdf->Cell(35, 8, ucwords(str_replace('_', ' ', $row['tipe_pembayaran'])), 1, 0, 'C');
        $pdf->Cell(30, 8, date('d/m/Y', strtotime($row['waktu_transaksi'])), 1, 0, 'C');
        $pdf->Cell(35, 8, number_format($row['gross_amount'], 0, ',', '.'), 1, 1, 'R');
    }

    // Total di bawah tabel
    $pdf->SetFont('Arial','B',9);
    $pdf->Cell(155, 10, 'TOTAL AKUMULASI PENDAPATAN', 1, 0, 'R');
    $pdf->SetFillColor(235, 255, 235); // Hijau muda tipis
    $pdf->Cell(35, 10, 'Rp ' . number_format($total_pendapatan, 0, ',', '.'), 1, 1, 'R', true);

} else {
    $pdf->Cell(190, 10, 'Belum ada data transaksi yang berhasil.', 1, 1, 'C');
}

// Output
$pdf->Output('I', 'Laporan_Admin_Alkasva.pdf');
?>