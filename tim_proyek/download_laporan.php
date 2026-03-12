<?php
// Masukkan library FPDF
require('fpdf/fpdf.php');
include '../connection.php'; 

class PDF extends FPDF
{
    // ... (Header dan Footer Biarkan Sama) ...
    function Header()
    {
        $this->SetFont('Arial','B',16);
        $this->Cell(0,10,'LAPORAN REKAPITULASI PROYEK',0,1,'C');
        $this->SetFont('Arial','',10);
        $this->Cell(0,5,'CV. ALKASVA - Tim Teknis',0,1,'C');
        $this->Cell(0,5,'Dicetak pada: ' . date('d-m-Y H:i'),0,1,'C');
        $this->Ln(10);

        $this->SetFont('Arial','B',9);
        $this->SetFillColor(26, 35, 126); 
        $this->SetTextColor(255); 
        
        $this->Cell(10,10,'No',1,0,'C',true);
        $this->Cell(60,10,'Nama Proyek',1,0,'C',true);
        $this->Cell(35,10,'Klien',1,0,'C',true);
        $this->Cell(25,10,'Tgl Mulai',1,0,'C',true);
        $this->Cell(25,10,'Status',1,0,'C',true);
        $this->Cell(20,10,'Minggu',1,0,'C',true);
        $this->Cell(20,10,'Progress',1,0,'C',true);
        $this->Cell(80,10,'Kelengkapan Dokumen',1,1,'C',true);
    }

    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial','I',8);
        $this->Cell(0,10,'Halaman '.$this->PageNo().'/{nb}',0,0,'C');
    }
}

$pdf = new PDF('L','mm','A4');
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial','',9);
$pdf->SetTextColor(0);

// --- QUERY PERBAIKAN (Teknik JOIN MAX ID) ---
$query = "
    SELECT 
        p.id_pengajuan,
        p.tanggal_pengajuan,
        p.status_pengajuan,
        p.deskripsi_proyek,
        k.nama_klien,
        dok.file_desain,
        dok.file_rab,
        -- Ambil data dari tabel 'pp' (Progress Proyek) yang sudah difilter terbaru
        COALESCE(pp.persentase, 0) as persentase, -- Jika null anggap 0
        COALESCE(pp.minggu_ke, '-') as minggu_ke   -- Jika null anggap strip
    FROM pengajuan p
    JOIN klien k ON p.klien_id = k.klien_id
    LEFT JOIN dokumen_proyek dok ON p.id_pengajuan = dok.id_pengajuan
    
    -- [LOGIKA BARU]: Cari ID Progress Tertinggi (Terbaru) per Proyek
    LEFT JOIN (
        SELECT id_pengajuan, MAX(id_progress) as max_id
        FROM progress_proyek
        GROUP BY id_pengajuan
    ) latest_prog ON p.id_pengajuan = latest_prog.id_pengajuan
    
    -- Join ulang ke tabel progress_proyek berdasarkan ID Tertinggi tadi
    LEFT JOIN progress_proyek pp ON latest_prog.max_id = pp.id_progress
    
    ORDER BY p.tanggal_pengajuan DESC
";

$result = mysqli_query($conn, $query);
$no = 1;

if(mysqli_num_rows($result) > 0) {
    while($row = mysqli_fetch_assoc($result)) {
        
        // Status Dokumen
        $dokumen = [];
        if(!empty($row['file_desain'])) $dokumen[] = "Desain";
        if(!empty($row['file_rab'])) $dokumen[] = "RAB";
        $ket_dokumen = empty($dokumen) ? "Belum Lengkap" : implode(", ", $dokumen);

        // Progress & Minggu (Data sudah bersih dari query)
        $progress = $row['persentase'] . '%';
        $minggu = $row['minggu_ke'];

        // Tampilan Baris Tabel
        $pdf->Cell(10,8,$no++,1,0,'C');
        
        // Nama Proyek (Cut string agar tidak merusak layout)
        $nama_proyek = substr($row['deskripsi_proyek'], 0, 35); 
        $pdf->Cell(60,8,$nama_proyek,1,0,'L');
        
        $pdf->Cell(35,8,$row['nama_klien'],1,0,'L');
        $pdf->Cell(25,8,date('d-m-Y', strtotime($row['tanggal_pengajuan'])),1,0,'C');
        $pdf->Cell(25,8,ucfirst($row['status_pengajuan']),1,0,'C');
        
        // Data Minggu & Progress Terbaru
        $pdf->Cell(20,8,$minggu,1,0,'C');
        $pdf->Cell(20,8,$progress,1,0,'C');
        
        $pdf->Cell(80,8,$ket_dokumen,1,1,'L');
    }
} else {
    $pdf->Cell(275,10,'Tidak ada data ditemukan',1,1,'C');
}

$pdf->Output('I', 'Laporan_Proyek_Alkasva.pdf');
?>