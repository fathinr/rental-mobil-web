<div class="main-content">
  <section class="section">
    <div class="section-header">
      <h1>Hasil Pencarian: "<span style="color: #ffd000;"><?= $keyword ?></span>"</h1>
    </div>

    <div class="section-body">
      
      <div class="row">
        <div class="col-12">
          <div class="card card-primary" style="background: #1a1a1a; border: 1px solid #333;">
            <div class="card-header"><h4 style="color: #ffd000;">Data Mobil</h4></div>
            <div class="card-body">
              <table class="table table-striped table-dark">
                  <div class="table-responsive">
                  <thead>
                    <tr>
                      <th>Merk</th>
                      <th>No. Plat</th>
                      <th>Tahun</th>
                      <th>Harga</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php if($mobil): foreach($mobil as $m): ?>
                    <tr>
                      <td><?= $m->merk ?></td>
                      <td><span class="badge badge-info"><?= $m->no_plat ?></span></td>
                      <td><?= $m->tahun ?></td>
                      <td>Rp <?= number_format($m->harga, 0, ',', '.') ?></td>
                    </tr>
                    <?php endforeach; else: ?>
                    <tr><td colspan="4" class="text-center">Data mobil tidak ditemukan.</td></tr>
                    <?php endif; ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-12">
          <div class="card card-primary" style="background: #1a1a1a; border: 1px solid #333;">
            <div class="card-header"><h4 style="color: #ffd000;">Data Customer</h4></div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-striped table-dark">
                  <thead>
                    <tr>
                      <th>Nama</th>
                      <th>Alamat</th>
                      <th>No. Telepon</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php if($customer): foreach($customer as $c): ?>
                    <tr>
                      <td><?= $c->nama ?></td>
                      <td><?= $c->alamat ?></td>
                      <td><?= $c->no_telepon ?></td>
                    </tr>
                    <?php endforeach; else: ?>
                    <tr><td colspan="3" class="text-center">Data customer tidak ditemukan.</td></tr>
                    <?php endif; ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>
</div>