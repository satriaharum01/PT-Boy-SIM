<?= $this->extend('theme/header'); ?>
<?= $this->section('content') ?>
<!-- Begin Page Content -->
<div class="container-fluid">

<!-- Page Heading
<h1 class="h3 mb-2 text-gray-800">Tables</h1>
<p class="mb-4">DataTables is a third party plugin that is used to generate the demo table below.
    For more information about DataTables, please visit the <a target="_blank"
        href="https://datatables.net">official DataTables documentation</a>.</p>
 -->
<!-- DataTales Example -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
    <?php if($session->level == "Admin") {?>
        <button type="button" class="btn btn-primary btn-add" style="float: right;" data-toggle="modal" data-target="#add_modal"><i class="fa fa-plus"></i> Tambah Data 
        </button>
        <button type="button" class="btn btn-danger btn-print" style="float: right; margin-right:2%;"><i class="fa fa-print"></i> Cetak Data
        </button>
        <button type="button" class="btn btn-warning btn-slip" style="float: right; margin-right:2%;"><i class="fa fa-print"></i> Cetak Slip
        </button>
        <button type="button" class="btn btn-success btn-atur" style="float: right; margin-right:2%;"><i class="fa fa-edit"></i> Atur Gaji
        </button>
        <?php }?>
        <h6 class="m-0 font-weight-bold text-primary" style="padding: 12px 6px;">Data Pegawai</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="datapegawai" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th style="text-align:center; vertical-align: middle;">No</th>
                        <th style="text-align:center; vertical-align: middle;">Nama</th>
                        <th style="text-align:center; vertical-align: middle;">Alamat</th>
                        <th style="text-align:center; vertical-align: middle;">Tanggal Lahir</th>
                        <th style="text-align:center; vertical-align: middle;">Gaji</th>
                        <th style="text-align:center; vertical-align: middle;">Jabatan</th>
                        <th style="text-align:center; vertical-align: middle;">Aksi</th>
                    </tr>
                </thead>
                <tbody style="text-align:center; vertical-align: middle;">
                    
                </tbody>
            </table>
        </div>
    </div>
</div>

</div>

<!-- /.container-fluid -->
<!-- ============ MODAL DATA =============== -->

    <div class="modal fade" id="compose" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
            <div class="modal-header">
                <center><b>
                
                <h4 class="modal-title" id="exampleModalLabel">Tambah Data Pegawai</h4></b>
              
                </center>    
            </div>
            <form action="" method="post" id="compose-form">
            <div class="modal-body"> 
                <div class="form-group">
                    <label>Nama</label>
                    <input type="text" name="nama" class="form-control" value="<?= set_value('nama') ?>">
                </div>
                <div class="form-group">
                    <label>Alamat</label>
                    <input type="text" name="alamat" class="form-control" value="<?= set_value('alamat') ?>">
                </div>
                <div class="form-group">
                    <label>Gaji</label>
                    <input disabled type="text" name="gaji" class="form-control" value="<?= set_value('gaji') ?>">
                </div>
                <div class="form-group">
                    <label>Jabatan</label>
                    <input type="text" class="form-control" name="jabatan" value="<?= set_value('jabatan') ?>">
                </div>
                <div class="form-group">
                    <label>Tanggal Lahir</label>
                    <input type="date" class="form-control" name="tgllahir" value="<?= set_value('tanggal_lahir') ?>">
                </div>
                <button type="reset" class="btn btn-danger" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary btn-simpan">Simpan</button>
                </form>
            </div>
            </div>
        </div>
    </div>
<!--- END MODAL DATA --->
<!-- ============ MODAL DATA JADWAL =============== -->

<div class="modal fade" id="pilihpegawai" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document" style="max-width:80%;">
            <div class="modal-content">
            <div class="modal-header">
                <center><b>
                <h4 class="modal-title" id="exampleModalLabel">Pilih Pegawai</h4></b></center>    
            </div>
            <div class="modal-body"> 
                <table class="table table-bordered" id="data-cetak" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th style="text-align:center; vertical-align: middle;">No</th>
                            <th style="text-align:center; vertical-align: middle;">Nama</th>
                            <th style="text-align:center; vertical-align: middle;">Alamat</th>
                            <th style="text-align:center; vertical-align: middle;">Tanggal Lahir</th>
                            <th style="text-align:center; vertical-align: middle;">Gaji</th>
                            <th style="text-align:center; vertical-align: middle;">Jabatan</th>
                            <th style="text-align:center; vertical-align: middle;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody style="text-align:center; vertical-align: middle;">
                        
                    </tbody>
                </table>
            </div>
            </div>
        </div>
</div>
<!--- END MODAL DATA JADWAL--->
<!-- ============ MODAL DATA =============== -->

    <div class="modal fade" id="gaji" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document" style="max-width:80%;">
            <div class="modal-content">
            <div class="modal-header">
                <center><b>
                
                <h4 class="modal-title" id="exampleModalLabel">Atur Gaji Pegawai</h4></b>
              
                </center>    
            </div>
            <form action="" method="post" id="gaji-form" style="display:flex;">
            <div class="modal-body"> 
                <div class="form-group">
                    <label>Nama Pegawai <span id="notification" style="color:red" hidden>Absensi Kosong</span></label>
                    <select name="pegawai" id="pegawai" class="form-control" onchange="changepegawai()">
                        <option value="0" disabled>---- Pilih Pegawai -----</option>
                        <?=$pegawai?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Jabatan</label>
                    <input disabled type="text" class="form-control" name="jabatan" value="<?= set_value('jabatan') ?>">
                </div>
                <div class="form-group">
                    <label>Gaji Pokok</label>
                    <input type="number" class="form-control" name="gajipokok">
                </div>
                <div class="form-group">
                    <label>Uang Makan</label>
                    <input type="number" class="form-control" name="uangmakan">
                </div>
                <div class="form-group">
                    <label>Tunggakan</label>
                    <input type="number" class="form-control" name="tunggakan">
                </div>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Gaji</label>
                    <input hidden type="number" name="gaji_f" class="form-control" value="0">
                    <input disabled type="text" name="gaji" class="form-control" value="0">
                </div>
                <div class="form-group">
                    <label>Bonus</label>
                    <input hidden type="number" name="bonus_f" class="form-control" value="0">
                    <input disabled type="text" name="bonus" class="form-control" value="0">
                </div>
                <div class="form-group">
                    <label>Potongan</label>
                    <input hidden type="number" name="potongan_f" class="form-control" value="0">
                    <input disabled type="text" name="potongan" class="form-control" value="0">
                </div>
                <div class="form-group">
                    <label>Total Gaji</label>
                    <input disabled type="text" name="total" class="form-control">
                </div>
                <button type="reset" class="btn btn-danger" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary btn-simpan-gaji">Simpan</button>
            </div>
            </form>
            </div>
            </div>
        </div>
    </div>
<!--- END MODAL DATA --->

<?= $this->endSection() ?>
<?= $this->section('custom_script') ?>
<script>
    $(function() {
        table = $('#datapegawai').DataTable({ 
            processing: true,
            serverSide: true,
            order: [1,'asc'], //init datatable not ordering
            ajax: { url:"<?php echo site_url('pegawai/json')?>"},
            columns: [
                        {data: null,
                            render: function (data, type, full, meta) {
                                return  meta.row + 1;
                        },orderable: false, searchable: false},
                        {data: "nama"},
                        {data: "alamat"},
                        {data: "tanggal_lahir"},
                        {data: "gaji"},
                        {data: "jabatan"},
                        { data: 'id', orderable: false, searchable: false, 
                         render : function(data,type,row){
                            return '<button type="button" class="btn btn-success btn-edit" data-id="'+data+'"><i class="fa fa-edit"></i> Edit</button> \
                            <a class="btn btn-danger btn-hapus" data-id="'+data+'" data-handler="pegawai"> \
                            <i class="fa fa-trash"></i> Hapus</a> \
					        <form id="delete-form-'+data+'-pegawai" action="<?=base_url('pegawai/delete')?>/'+data+'" \
                            method="GET" style="display: none;"> \
                            </form>'
                            }
                        },
                    ],
        });
        table1 = $('#data-cetak').DataTable({ 
            processing: true,
            serverSide: true,
            order: [1,'asc'], //init datatable not ordering
            ajax: { url:"<?php echo site_url('pegawai/json')?>"},
            columns: [
                        {data: null,
                            render: function (data, type, full, meta) {
                                return  meta.row + 1;
                        },orderable: false, searchable: false},
                        {data: "nama"},
                        {data: "alamat"},
                        {data: "tanggal_lahir"},
                        {data: "gaji"},
                        {data: "jabatan"},
                        { data: 'id', orderable: false, searchable: false, 
                         render : function(data,type,row){
                            return '<button type="button" class="btn btn-danger btn-cetak-slip" data-id="'+data+'"><i class="fa fa-print"></i> Cetak</button>'}
                        },
                    ],
        });
    });
    
    function kosongkan()
    {
        jQuery("input[name=nama]").val("");
        jQuery("input[name=alamat]").val("");
        jQuery("input[name=gaji]").val("");
        jQuery("input[name=jabatan]").val("");
        jQuery("input[name=tgllahir]").val("");
    }

    //Button Trigger
    $("body").on("click",".btn-add",function(){
                kosongkan();
                jQuery("#compose-form").attr("action",'<?=base_url('Pegawai');?>/save');
                jQuery("#compose .modal-title").html("Tambah Data <?=$title;?>");
                jQuery("#compose").modal("toggle");
    });

        $("body").on("click",".btn-edit",function(){
                    var id = jQuery(this).attr("data-id");
                    
                    $.ajax({
                        url: "<?=base_url('Pegawai');?>/getjson/"+id,
                        type: "GET",
                        cache: false,
                        dataType: 'json',
                        success: function (dataResult) { 
                            console.log(dataResult);
                            var resultData = dataResult.data;
                            $.each(resultData,function(index,row){
                                jQuery("input[name=nama]").val(row.nama);
                                jQuery("input[name=alamat]").val(row.alamat);
                                jQuery("input[name=jabatan]").val(row.jabatan);
                                jQuery("input[name=gaji]").val(row.gaji);
                                jQuery("input[name=tgllahir]").val(row.tanggal_lahir);
                                /*
                                alert(row.nama);
                                alert(row.alamat);
                                alert(row.jabatan);
                                alert(row.tanggal_lahir);
                                */
                            })
                        }
                    });
                    jQuery("#compose-form").attr("action",'<?=base_url('Pegawai');?>/update/'+id);
                    jQuery("#compose .modal-title").html("Update Data <?=$title?>");
                    jQuery("#compose").modal("toggle");
        });
    
        $("body").on("click",".btn-simpan",function(){
            var n1 = jQuery("input[name=nama]").val();
            var n2 = jQuery("input[name=alamat]").val();
            var n3 = jQuery("input[name=jabatan]").val();
            var n4 = jQuery("input[name=tgllahir]").val();
            if( (n1.length < 3) || (n2.length < 6) || (n3.length < 3)  || (n4.length < 2) ){
                Swal.fire(
                    'Data Tidak Tersimpan!',
                    '',
                    'error'
                    )
            }else{
                Swal.fire(
                    'Data Disimpan!',
                    '',
                    'success'
                    )
            }
        });
        $("body").on("click",".btn-simpan-gaji",function(){
            var n1 = jQuery("input[name=total]").val();
            jQuery("#gaji-form input[name=total]").prop("disabled", false);
            if( (n1.length < 3)){
                Swal.fire(
                    'Data Tidak Tersimpan!',
                    'Perhitungan Gaji Tidak Boleh < 100',
                    'error'
                    )
            }else{
                Swal.fire(
                    'Data Disimpan!',
                    '',
                    'success'
                    )
            }
        });
        $("body").on("click",".btn-cetak-slip", function(){
            var id = jQuery(this).attr("data-id");
            window.open('<?=base_url('pegawai/cetak_gaji')?>/'+id, 'Cetak Slip Gaji');
        })
        $("body").on("click",".btn-print", function(){
             window.open('<?=base_url('pegawai/print')?>', 'Cetak Data Pegawai');
        })
        $("body").on("click",".btn-slip", function(){
            jQuery("#pilihpegawai").modal("toggle");
        })
        $("body").on("click",".btn-atur",function(){        
            jQuery("#gaji-form select[name=pegawai]").val("0");
            jQuery("#gaji-form input[name=gajipokok]").val("0"); 
            jQuery("#gaji-form input[name=tunggakan]").val("0"); 
            jQuery("#gaji-form input[name=uangmakan]").val("0"); 
            jQuery("#gaji-form input[name=gaji]").val("0");
            jQuery("#gaji-form input[name=bonus]").val("0");
            jQuery("#gaji-form input[name=total]").val("0");
            jQuery("#gaji-form input[name=potongan]").val("0");
            jQuery("#gaji-form input[name=total]").prop("disabled", true);
            jQuery("#gaji-form input[name=gajipokok]").prop("disabled", true);
            jQuery("#gaji-form input[name=uangmakan]").prop("disabled", true);
            jQuery("#gaji-form input[name=tunggakan]").prop("disabled", true);
            jQuery("#gaji").modal("toggle");
        });
    function changepegawai()
    {
        var val = $("#pegawai option:selected").val();
        jQuery("#gaji-form input[name=gajipokok]").prop("disabled", false);
        jQuery("#gaji-form input[name=uangmakan]").prop("disabled", false);
        jQuery("#gaji-form input[name=tunggakan]").prop("disabled", false);
        jQuery("#gaji-form").attr("action",'<?=base_url('Pegawai');?>/gaji/');
        jQuery("#gaji-form").attr("action",'<?=base_url('Pegawai');?>/gaji/'+val);
        $.ajax({
                url: "<?=base_url('pegawai');?>/getjson/"+val,
                type: "GET",
                cache: false,
                dataType: 'json',
                success: function (dataResult) { 
                    console.log(dataResult);
                    var resultData = dataResult.data;
                    $.each(resultData,function(index,row){
                        jQuery("#gaji-form input[name=jabatan]").val(row.jabatan);
                        //alert(row.kategori);
                    })
                }
            });
            $.ajax({
                url: "<?=base_url('absensi');?>/getjson/"+val,
                type: "GET",
                cache: false,
                dataType: 'json',
                success: function (dataResult) { 
                    console.log(dataResult);
                    var resultData = dataResult.data;
                    if(resultData < 1){
                        jQuery("#notification").prop("hidden", false);
                        jQuery("#gaji-form input[name=gajipokok]").prop("disabled", true);
                        jQuery("#gaji-form input[name=uangmakan]").prop("disabled", true);
                        jQuery("#gaji-form input[name=tunggakan]").prop("disabled", true);
                        //alert(row.kategori);
                    }else{
                        jQuery("#notification").prop("hidden", true);
                        jQuery("#gaji-form input[name=gajipokok]").prop("disabled", false);
                        jQuery("#gaji-form input[name=uangmakan]").prop("disabled", false);
                        jQuery("#gaji-form input[name=tunggakan]").prop("disabled", false);
                    }
                }
            });
    }

    $("#gaji-form input[name=gajipokok]").keyup(function(evt){
        var absen = 0;
        var hitungan;
        var val = $("#pegawai option:selected").val();
        var bonus = parseInt(jQuery("#gaji-form input[name=bonus_f]").val());
        var potongan = parseInt(jQuery("#gaji-form input[name=potongan_f]").val());
        var gaji = $("#gaji-form input[name=gajipokok]").val();
        $.ajax({
                url: "<?=base_url('absensi');?>/getjson/"+val,
                type: "GET",
                cache: false,
                dataType: 'json',
                success: function (dataResult) { 
                    console.log(dataResult);
                    var resultData = dataResult.data;
                    $.each(resultData,function(index,row){
                        absen++;
                        hitungan = gaji*absen;
                        var total = (hitungan+bonus)-potongan;
                        var out = parseInt(hitungan).toLocaleString();
                        var hasil = parseInt(total).toLocaleString();
                        jQuery("#gaji-form input[name=gaji]").val(out);
                        jQuery("#gaji-form input[name=gaji_f]").val(hitungan);
                        jQuery("#gaji-form input[name=total]").val(hasil);  
                    })
                }
        });
        
    
    })
    $("#gaji-form input[name=uangmakan]").keyup(function(evt){
        var absen = 0;
        var hitungan;
        var bonus = jQuery("#gaji-form input[name=uangmakan]").val();
        var potongan = parseInt(jQuery("#gaji-form input[name=potongan_f]").val());
        var val = $("#pegawai option:selected").val();
        var gaji = parseInt($("#gaji-form input[name=gaji_f]").val());
        $.ajax({
                url: "<?=base_url('absensi');?>/getjson/"+val,
                type: "GET",
                cache: false,
                dataType: 'json',
                success: function (dataResult) { 
                    console.log(dataResult);
                    var resultData = dataResult.data;
                    $.each(resultData,function(index,row){
                        absen++;
                        hitungan = bonus*absen; 
                        var total = (hitungan+gaji)-potongan;
                        var out = parseInt(hitungan).toLocaleString();
                        var hasil = parseInt(total).toLocaleString();
                        jQuery("#gaji-form input[name=bonus]").val(out);
                        jQuery("#gaji-form input[name=bonus_f]").val(hitungan);
                        jQuery("#gaji-form input[name=total]").val(hasil); 
                    })
                }
            });
    })
    $("#gaji-form input[name=tunggakan]").keyup(function(evt){
        var absen = 0;
        var hitungan;
        var bonus = parseInt(jQuery("#gaji-form input[name=bonus_f]").val());
        var potongan = jQuery("#gaji-form input[name=tunggakan]").val();
        var val = $("#pegawai option:selected").val();
        var gaji = parseInt($("#gaji-form input[name=gaji_f]").val());
        
        hitungan = potongan;
        var total = (gaji+bonus)-hitungan;
        var out = parseInt(hitungan).toLocaleString();
        var hasil = parseInt(total).toLocaleString();
        jQuery("#gaji-form input[name=potongan]").val(out);
        jQuery("#gaji-form input[name=potongan_f]").val(hitungan);
        jQuery("#gaji-form input[name=total]").val(hasil); 
    })
</script>
<?= $this->endSection() ?>