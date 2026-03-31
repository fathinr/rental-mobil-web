<style>

#choose-car{
    padding-top:150px;
    background:#f9f9f9;
}

.home2-car-filter{
    background:#fff;
    padding:20px;
    border-radius:10px;
    box-shadow:0 2px 10px rgba(0,0,0,0.05);
}

.home2-car-filter a{
    display:block;
    padding:12px;
    color:#000;
    font-weight:700;
    border-bottom:1px solid #eee;
    text-decoration:none;
    transition:.3s;
}

.home2-car-filter a:hover{
    color:#ffd000;
}

.home2-car-filter a.active{
    color:#ffd000;
    border-left:4px solid #ffd000;
}


/* CARD MOBIL */

.single-popular-car{
    background:#fff;
    border:2px solid #ffd000;
    border-radius:20px;
    overflow:hidden;
    margin-bottom:30px;
    transition:all .4s ease;
}

.single-popular-car:hover{
    transform:translateY(-10px);
}

.p-car-thumbnails{
    background:#f1f1f1;
    height:220px;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:20px;
    position:relative;
}

.p-car-thumbnails img{
    max-width:100%;
    max-height:100%;
    object-fit:contain;
}


/* BADGE */

.status-badge{
    position:absolute;
    top:15px;
    right:15px;
    padding:6px 12px;
    border-radius:8px;
    font-size:11px;
    font-weight:800;
    color:#fff;
    z-index:5;
}

.bg-tersedia{background:#28a745;}
.bg-kosong{background:#dc3545;}


.p-car-content{
    padding:25px;
}

.price-tag{
    color:#ffd000;
    font-size:22px;
    font-weight:800;
    margin-bottom:20px;
    display:block;
}


.car-info-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:12px;
    margin:20px 0;
    padding-top:20px;
    border-top:1px solid #eee;
}

.info-box{
    border:1px solid #ddd;
    padding:8px;
    text-align:center;
    font-size:14px;
    font-weight:600;
    border-radius:5px;
    display:flex;
    align-items:center;
    justify-content:center;
    gap:8px;
}

.info-box i{color:#ffd000;}


.btn-group-row{
    display:flex;
    gap:15px;
}

.btn-action{
    flex:1;
    padding:15px;
    border-radius:10px;
    font-weight:800;
    text-align:center;
    text-decoration:none;
}

.btn-rental{
    background:#ffd000;
    color:#000;
}

.btn-detail{
    background:#f1f1f1;
    color:#555;
}

.btn-kosong{
    background:#eee !important;
    color:#aaa !important;
    cursor:not-allowed;
}

</style>


<section id="choose-car">

<div class="container">

<div class="row">

<!-- SIDEBAR KATEGORI -->

<div class="col-lg-3">

<div class="home2-car-filter">

<h6 style="font-weight:800;margin-bottom:15px;color:#333;">
KATEGORI
</h6>

<a href="#" data-filter="*" class="active">Semua Mobil</a>

<?php foreach ($type as $tp) : ?>

<a href="#" data-filter=".<?php echo $tp->kode_type ?>">
<?php echo $tp->nama_type ?>
</a>

<?php endforeach; ?>

</div>

</div>


<!-- LIST MOBIL -->

<div class="col-lg-9">

<div class="row">

<?php foreach ($mobil as $mb) : ?>

<div class="col-lg-6 col-md-6 car-item <?php echo $mb->kode_type ?>">

<div class="single-popular-car">

<div class="p-car-thumbnails">

<?php if($mb->status == "1"): ?>

<span class="status-badge bg-tersedia">
Tersedia
</span>

<?php else: ?>

<span class="status-badge bg-kosong">
Tidak Tersedia
</span>

<?php endif; ?>

<img src="<?php echo base_url('assets/upload/'.$mb->gambar) ?>">

</div>


<div class="p-car-content">

<h3><?php echo $mb->merk ?></h3>

<span class="price-tag">
Rp <?php echo number_format($mb->harga,0,',','.') ?>
<small>/ Hari</small>
</span>


<div class="car-info-grid">

<div class="info-box">
<i class="fa <?= $mb->ac == '1' ? 'fa-check-circle' : 'fa-times-circle' ?>"></i>
AC
</div>

<div class="info-box">
<i class="fa <?= $mb->supir == '1' ? 'fa-check-circle' : 'fa-times-circle' ?>"></i>
Supir
</div>

<div class="info-box">
<i class="fa <?= $mb->mp3_player == '1' ? 'fa-check-circle' : 'fa-times-circle' ?>"></i>
Audio
</div>

<div class="info-box">
<i class="fa <?= $mb->central_lock == '1' ? 'fa-check-circle' : 'fa-times-circle' ?>"></i>
Lock
</div>

</div>


<div class="btn-group-row">

<?php if($mb->status == "1"): ?>

<a href="<?= base_url('customer/rental/tambah_rental/'.$mb->id_mobil) ?>" class="btn-action btn-rental">
RENTAL
</a>

<?php else: ?>

<button class="btn-action btn-kosong" disabled>
KOSONG
</button>

<?php endif; ?>

<a href="<?= base_url('customer/data_mobil/detail_mobil/'.$mb->id_mobil) ?>" class="btn-action btn-detail">
DETAIL
</a>

</div>

</div>

</div>

</div>

<?php endforeach; ?>

</div>

</div>

</div>

</div>

</section>


<!-- JQUERY -->

<script>

$(document).ready(function(){

$('.home2-car-filter a').click(function(e){

e.preventDefault();

$('.home2-car-filter a').removeClass('active');
$(this).addClass('active');

var filter=$(this).data('filter');

if(filter=="*"){

$('.car-item').fadeIn(300);

}else{

$('.car-item').hide();
$(filter).fadeIn(300);

}

});

});

</script>