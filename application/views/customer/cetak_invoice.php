<div style="width: 500px; font-family: Arial, sans-serif;">
    <h3 style="text-align: center;">Invoice Pembayaran Anda</h3>
    <hr>

    <table style="width: 100%">
        <?php foreach ($transaksi as $tr) : ?>

        <?php
        // ======================================
        // 1. HITUNG LAMA SEWA (KONTRAK)
        // ======================================
        $tgl_rental        = strtotime($tr->tanggal_rental);
        $tgl_kembali_janji = strtotime($tr->tanggal_kembali);

        $jmlHariSewa = ($tgl_kembali_janji - $tgl_rental) / (60 * 60 * 24);
        $jmlHariSewa = ($jmlHariSewa <= 0) ? 1 : ceil($jmlHariSewa);

        // ======================================
        // 2. HITUNG DENDA (SINKRON ADMIN)
        // ======================================
        if ($tr->tanggal_pengembalian != "0000-00-00" && !empty($tr->tanggal_pengembalian)) {

            // Sudah dikembalikan → pakai denda DB
            $total_denda  = $tr->total_denda;
            $jmlHariTelat = ($total_denda > 0)
                            ? ceil($total_denda / $tr->denda)
                            : 0;

        } else {

            // Belum dikembalikan → simulasi hari ini
            $tgl_sekarang  = strtotime(date('Y-m-d'));
            $selisih_telat = ($tgl_sekarang - $tgl_kembali_janji) / (60 * 60 * 24);

            if ($selisih_telat > 0) {
                $jmlHariTelat = ceil($selisih_telat);
                $total_denda  = $jmlHariTelat * $tr->denda;
            } else {
                $jmlHariTelat = 0;
                $total_denda  = 0;
            }
        }

        // ======================================
        // 3. TOTAL PEMBAYARAN
        // ======================================
        $biaya_sewa  = $tr->harga * $jmlHariSewa;
        $total_bayar = $biaya_sewa + $total_denda;
        ?>

        <tr>
            <td width="40%">Nama Customer</td>
            <td>:</td>
            <td><?php echo isset($tr->nama) ? $tr->nama : '-' ?></td>
        </tr>

        <tr>
            <td>Merk Mobil</td>
            <td>:</td>
            <td><?php echo $tr->merk ?></td>
        </tr>

        <tr>
            <td>Tanggal Rental</td>
            <td>:</td>
            <td><?php echo date('d/m/Y', strtotime($tr->tanggal_rental)) ?></td>
        </tr>

        <tr>
            <td>Batas Pengembalian</td>
            <td>:</td>
            <td><?php echo date('d/m/Y', strtotime($tr->tanggal_kembali)) ?></td>
        </tr>

        <tr>
            <td>Biaya Sewa (<?php echo $jmlHariSewa ?> Hari)</td>
            <td>:</td>
            <td>Rp <?php echo number_format($biaya_sewa, 0, ',', '.') ?></td>
        </tr>

        <?php if ($jmlHariTelat > 0) : ?>
        <tr style="color:red;">
            <td>Denda Keterlambatan (<?php echo $jmlHariTelat ?> Hari)</td>
            <td>:</td>
            <td>Rp <?php echo number_format($total_denda, 0, ',', '.') ?></td>
        </tr>
        <?php endif; ?>

        <tr>
            <td>Status Pembayaran</td>
            <td>:</td>
            <td><?php echo ($tr->status_pembayaran == '2') ? 'Lunas' : 'Belum Lunas' ?></td>
        </tr>

        <tr style="font-weight:bold; color:green;">
            <td>TOTAL PEMBAYARAN</td>
            <td>:</td>
            <td>Rp <?php echo number_format($total_bayar, 0, ',', '.') ?></td>
        </tr>

        <?php endforeach; ?>
    </table>

    <hr>

    <strong>Informasi Rental</strong>
    <table style="width:100%; margin-top:10px;">
        <tr>
            <td width="40%">Nama Rental</td>
            <td>:</td>
            <td><?php echo isset($rental->nama_rental) ? $rental->nama_rental : 'Rental Mobil' ?></td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td>:</td>
            <td><?php echo isset($rental->alamat) ? $rental->alamat : '-' ?></td>
        </tr>
    </table>

    <p style="margin-top:15px; font-weight:bold;">Metode Pembayaran:</p>
    <ul>
        <?php if (!empty($payment)) : ?>
            <?php foreach ($payment as $pm) : ?>
                <li>
                    <?php echo $pm->nama_payment ?> -
                    <?php echo $pm->key_payment ?> (a/n <?php echo $pm->atas_nama ?>)
                </li>
            <?php endforeach; ?>
        <?php else : ?>
            <li>Hubungi Admin</li>
        <?php endif; ?>
    </ul>
</div>

<script>
    window.print();
</script>
