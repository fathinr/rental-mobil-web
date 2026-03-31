<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi — Rental Mobil Neon</title>
    <style>
        /* RESET & PRINT STYLE */
        * { box-sizing: border-box; -webkit-print-color-adjust: exact; }
        body {
            background-color: #fff !important;
            color: #000 !important;
            font-family: 'Segoe UI', Arial, sans-serif;
            margin: 0; padding: 10px;
        }
        .report-wrapper { max-width: 1200px; margin: 0 auto; padding: 20px; }

        /* KOP SURAT */
        .kop-header {
            display: flex;
            align-items: center;
            border-bottom: 4px double #000;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }
        .logo-box { width: 90px; height: 90px; }
        .logo-box img { width: 100%; height: auto; }
        .identitas-perusahaan { text-align: center; flex-grow: 1; }
        .identitas-perusahaan h1 { margin: 0; font-size: 24px; text-transform: uppercase; }
        .identitas-perusahaan p { margin: 2px 0; font-size: 12px; }

        /* TABEL STYLE (RATA TENGAH) */
        .table-report { width: 100%; border-collapse: collapse; font-size: 10.5px; }
        .table-report thead th {
            background-color: #f2f2f2 !important;
            border: 1px solid #000;
            padding: 12px 5px;
            text-align: center; /* Judul Kolom Tengah */
            vertical-align: middle;
            text-transform: uppercase;
        }
        .table-report tbody td { 
            border: 1px solid #000; 
            padding: 10px 5px; 
            text-align: center; /* Isi Kolom Tengah */
            vertical-align: middle; 
        }
        
        /* Khusus kolom nominal uang tetap rata kanan agar rapi */
        .text-right { text-align: right !important; padding-right: 8px !important; }
        .font-bold { font-weight: bold; }

        .badge {
            padding: 2px 5px;
            border: 1px solid #000;
            font-weight: bold;
            font-size: 9px;
            display: inline-block;
        }

        .signature-wrapper { margin-top: 40px; display: flex; justify-content: flex-end; }
        .signature-box { width: 220px; text-align: center; }

        @media print { 
            .no-print { display: none !important; }
            .report-wrapper { padding: 0; }
        }
    </style>
</head>
<body>

    <div class="report-wrapper">
        <div class="kop-header">
            <div class="logo-box">
                <img src="https://via.placeholder.com/100?text=LOGO+1" alt="Logo">
            </div>
            <div class="identitas-perusahaan">
                <h1>NEON RENTAL MOBIL</h1>
                <p>Jl. Utama No. 123, Kawasan Bisnis Tegal, Jawa Tengah</p>
                <p>Telp: (0283) 456789 | Email: contact@neonrental.com</p>
            </div>
            <div class="logo-box" style="text-align: right;">
                <img src="https://via.placeholder.com/100?text=LOGO+2" alt="Logo">
            </div>
        </div>

        <h3 style="text-align: center; text-decoration: underline;">LAPORAN TRANSAKSI PENYEWAAN</h3>

        <table class="table-report">
            <thead>
                <tr>
                    <th width="30">No</th>
                    <th>Customer</th>
                    <th>Mobil</th>
                    <th>Tgl. Sewa</th>
                    <th>Batas Kembali</th>
                    <th>Tgl. Balik (Asli)</th>
                    <th>Harga/Hari</th>
                    <th>Denda</th>
                    <th>Status</th>
                    <th>Total Bayar</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1; 
                $grand_total = 0;
                $dari = $_GET['dari'];
                $sampai = $_GET['sampai'];
                
                $query = $this->db->query("SELECT * FROM transaksi tr
                                          JOIN mobil mb ON tr.id_mobil = mb.id_mobil
                                          JOIN customer cs ON tr.id_customer = cs.id_customer
                                          WHERE DATE(tr.tanggal_rental) >= '$dari' 
                                          AND DATE(tr.tanggal_rental) <= '$sampai'")->result();
                
                foreach($query as $tr): 
                    $harga = (float)($tr->harga ?? 0);
                    $denda = (float)($tr->total_denda ?? $tr->denda ?? 0);
                    $batas_kembali = $tr->tgl_kembali ?? $tr->tanggal_kembali ?? '';
                    $tgl_balik_asli = $tr->tgl_pengembalian ?? $tr->tanggal_pengembalian ?? '';

                    // Perhitungan Total Otomatis
                    $total_item = (float)($tr->total_bayar ?? 0);
                    if($total_item <= 0) {
                        $tgl1 = new DateTime($tr->tanggal_rental);
                        $tgl2 = new DateTime($batas_kembali);
                        $durasi = $tgl1->diff($tgl2)->days;
                        if($durasi <= 0) $durasi = 1;
                        $total_item = ($harga * $durasi) + $denda;
                    }
                    $grand_total += $total_item;
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td style="text-align: left; padding-left: 10px;"><strong><?= $tr->nama ?? $tr->nama_customer ?></strong></td>
                    <td><?= $tr->merk ?? $tr->merk_mobil ?></td>
                    <td><?= date('d/m/y', strtotime($tr->tanggal_rental)) ?></td>
                    <td><?= !empty($batas_kembali) ? date('d/m/y', strtotime($batas_kembali)) : '-' ?></td>
                    <td>
                        <?php if(empty($tgl_balik_asli) || $tgl_balik_asli == "0000-00-00") : ?>
                            <span style="color:red; font-weight:bold;">BELUM</span>
                        <?php else : ?>
                            <?= date('d/m/y', strtotime($tgl_balik_asli)) ?>
                        <?php endif; ?>
                    </td>
                    <td class="text-right">Rp <?= number_format($harga, 0,',','.') ?></td>
                    <td class="text-right">Rp <?= number_format($denda, 0,',','.') ?></td>
                    <td>
                        <span class="badge">
                            <?= strtoupper($tr->status_rental ?? 'PROSES') ?>
                        </span>
                    </td>
                    <td class="text-right font-bold">Rp <?= number_format($total_item, 0,',','.') ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr style="background-color: #eee !important; font-weight: bold;">
                    <td colspan="9" class="text-right" style="padding: 12px; border: 1px solid #000;">GRAND TOTAL PENDAPATAN :</td>
                    <td class="text-right" style="border: 1px solid #000;">Rp <?= number_format($grand_total, 0,',','.') ?></td>
                </tr>
            </tfoot>
        </table>

        <div class="signature-wrapper">
            <div class="signature-box">
                <p>Tegal, <?= date('d F Y') ?></p>
                <p>Manager Operasional,</p>
                <div style="margin-top: 60px;"></div>
                <p><strong>( ________________ )</strong></p>
                <p style="font-size: 9px; margin: 0;">NIP: 20260330001</p>
            </div>
        </div>
    </div>

    <script type="text/javascript">
        window.onload = function() { window.print(); }
    </script>
</body>
</html>