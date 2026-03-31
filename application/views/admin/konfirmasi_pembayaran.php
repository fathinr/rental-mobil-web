<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Konfirmasi Pembayaran</h1>
        </div>

        <div class="card" style="width: 55%">
            <div class="card-header">Konfirmasi Pembayaran</div>
            <div class="card-body">
                <form method="POST" action="<?= base_url('admin/transaksi/cek_pembayaran') ?>">
                    <?php foreach($pembayaran as $pmb) : ?>
                        <a class="btn btn-sm btn-primary mb-3" href="<?= base_url('admin/transaksi/download_pembayaran/'.$pmb->id_rental) ?>">
                            <i class="fas fa-download"></i> Download Bukti Pembayaran
                        </a>
                        
						<div class="form-group">
							<label>Status Pembayaran</label>
							<input type="hidden" name="id_rental" value="<?= $pmb->id_rental ?>">
							<select name="status_pembayaran" class="form-control">
								<option value="<?= $pmb->status_pembayaran ?>">
									<?php 
										if($pmb->status_pembayaran == "0"){ echo "Belum Lunas"; } 
										elseif($pmb->status_pembayaran == "1"){ echo "Menunggu Konfirmasi / Denda"; }
										else { echo "Lunas Total"; } 
									?>
								</option>
								
								<option value="0">Belum Lunas</option>
								<option value="2">Lunas Total (Selesai)</option> </select>
						</div>

                        <button type="submit" class="btn btn-sm btn-primary">Simpan</button>
                    <?php endforeach; ?>
                </form>
            </div>
        </div>
    </section>
</div>