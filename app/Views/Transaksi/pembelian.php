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
<?php if(session('level') == 'Admin'){ ?>
<div class="card shadow mb-4">
    <div class="card-header py-3">
    <button type="button" class="btn btn-primary btn-add-admin" style="float: right;"><i class="fa fa-plus"></i> Tambah Data 
        </button>
    <button type="button" class="btn btn-danger btn-print-admin" style="float: right; margin-right:2%;"><i class="fa fa-print"></i> Buat Laporan 
        </button>
        <h6 class="m-0 font-weight-bold text-primary" style="padding: 12px 6px;">Data Pembelian</h6>
    </div>
    <div class="card-body">
        <p>Pilih Bulan :  
            <select onchange="changetanggal()" name="" id="bulan">
                <option value="1">Januari</option>
                <option value="2">Febuari</option>
                <option value="3">Maret</option>
                <option value="4">April</option>
                <option value="5">Mei</option>
                <option value="6">Juni</option>
                <option value="7">Juli</option>
                <option value="8">Agustus</option>
                <option value="9">September</option>
                <option value="10">Oktober</option>
                <option value="11">November</option>
                <option value="12">Desember</option>
            </select>
            Pilih Tahun : 
            <select onchange="changetanggal()" name="" id="tahun">
                <option value="2019">2019</option>
                <option value="2020">2020</option>
                <option value="2021">2021</option>
                <option value="2022">2022</option>
            </select>
        </p>
        <div class="table-responsive">
            <table class="table table-bordered" id="datawidth" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th style="text-align:center; vertical-align: middle;">No</th>
                        <th style="text-align:center; vertical-align: middle;">Tanggal</th>
                        <th style="text-align:center; vertical-align: middle;">Pangkalan</th>
                        <th style="text-align:center; vertical-align: middle;">Alamat</th>
                        <th style="text-align:center; vertical-align: middle;">Jumlah</th>
                        <th style="text-align:center; vertical-align: middle;" width="25%">Aksi</th>
                    </tr>
                </thead>
                <tbody style="text-align:center; vertical-align: middle;">
                    
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary" style="padding: 12px 6px;">Permintaaan Pembelian</h6>
    </div>
    <div class="card-body">
        <p>Pilih Bulan :  
            <select onchange="changetanggal2()" name="" id="bulanrequest">
                <option value="1">Januari</option>
                <option value="2">Febuari</option>
                <option value="3">Maret</option>
                <option value="4">April</option>
                <option value="5">Mei</option>
                <option value="6">Juni</option>
                <option value="7">Juli</option>
                <option value="8">Agustus</option>
                <option value="9">September</option>
                <option value="10">Oktober</option>
                <option value="11">November</option>
                <option value="12">Desember</option>
            </select>
            Pilih Tahun : 
            <select onchange="changetanggal2()" name="" id="tahunrequest">
                <option value="2019">2019</option>
                <option value="2020">2020</option>
                <option value="2021">2021</option>
                <option value="2022">2022</option>
            </select>
        </p>
        <div class="table-responsive">
            <table class="table table-bordered" id="datarequest" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th style="text-align:center; vertical-align: middle;">No</th>
                        <th style="text-align:center; vertical-align: middle;">Tanggal</th>
                        <th style="text-align:center; vertical-align: middle;">Pangkalan</th>
                        <th style="text-align:center; vertical-align: middle;">Alamat</th>
                        <th style="text-align:center; vertical-align: middle;">Jumlah</th>
                        <th style="text-align:center; vertical-align: middle;" width="25%">Aksi</th>
                    </tr>
                </thead>
                <tbody style="text-align:center; vertical-align: middle;">
                    
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ============ MODAL DATA TAMBAH ADMIN =============== -->

<div class="modal fade" id="add_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
            <div class="modal-header">
                <center><b>
                <h4 class="modal-title" id="exampleModalLabel">Tambah Data Pembelian</h4></b></center>    
            </div>
            <form action="<?=base_url('Transaksi');?>/save" method="post" id="compose-form-admin">
            <div class="modal-body"> 
                <div class="form-group">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" class="form-control">
                </div>
                <div class="form-group">
                    <label>Jumlah</label>
                    <span id="max_stok" style="position: absolute;right: 0;margin-right: 10%;margin-top: 8%;color:red">Maks : </span>
                    <input type="number" class="form-control" name="jumlah"> 
                </div>
                <div class="form-group">
                    <label>Pangkalan</label>
                    <select name="pangkalan" class="form-control">
                        <?=$pangkalan?>
                    </select>
                </div>
                <button type="reset" class="btn btn-danger" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary btn-simpan">Simpan</button>
                </form>
            </div>
            </div>
        </div>
        </div>
<!--- END MODAL DATA TAMBAH ADMIN --->

<?php }else{?>
<!-- Pangkalan View -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
    <button type="button" class="btn btn-primary btn-add" style="float: right;" data-toggle="modal" data-target="#add_request"><i class="fa fa-plus"></i> Tambah Data 
        </button>
        <h6 class="m-0 font-weight-bold text-primary" style="padding: 12px 6px;">Permintaaan Pembelian</h6>
    </div>
    <div class="card-body">
        <p>Pilih Bulan :  
            <select onchange="changetanggal3()" name="" id="bulanpangkalan">
                <option value="1">Januari</option>
                <option value="2">Febuari</option>
                <option value="3">Maret</option>
                <option value="4">April</option>
                <option value="5">Mei</option>
                <option value="6">Juni</option>
                <option value="7">Juli</option>
                <option value="8">Agustus</option>
                <option value="9">September</option>
                <option value="10">Oktober</option>
                <option value="11">November</option>
                <option value="12">Desember</option>
            </select>
            Pilih Tahun : 
            <select onchange="changetanggal3()" name="" id="tahunpangkalan">
                <option value="2019">2019</option>
                <option value="2020">2020</option>
                <option value="2021">2021</option>
                <option value="2022">2022</option>
            </select>
        </p>
        <div class="table-responsive">
            <table class="table table-bordered" id="datapangkalan" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th style="text-align:center; vertical-align: middle;">No</th>
                        <th style="text-align:center; vertical-align: middle;">Tanggal</th>
                        <th style="text-align:center; vertical-align: middle;">Jumlah</th>
                        <th style="text-align:center; vertical-align: middle;" width="25%">Aksi</th>
                    </tr>
                </thead>
                <tbody style="text-align:center; vertical-align: middle;">
                    
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary" style="padding: 12px 6px;">History Pembelian</h6>
    </div>
    <div class="card-body">
        <p>Pilih Bulan :  
            <select onchange="changetanggal4()" name="" id="bulanbeli">
                <option value="1">Januari</option>
                <option value="2">Febuari</option>
                <option value="3">Maret</option>
                <option value="4">April</option>
                <option value="5">Mei</option>
                <option value="6">Juni</option>
                <option value="7">Juli</option>
                <option value="8">Agustus</option>
                <option value="9">September</option>
                <option value="10">Oktober</option>
                <option value="11">November</option>
                <option value="12">Desember</option>
            </select>
            Pilih Tahun : 
            <select onchange="changetanggal4()" name="" id="tahunbeli">
                <option value="2019">2019</option>
                <option value="2020">2020</option>
                <option value="2021">2021</option>
                <option value="2022">2022</option>
            </select>
        </p>
        <div class="table-responsive">
            <table class="table table-bordered" id="databeli" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th style="text-align:center; vertical-align: middle;">No</th>
                        <th style="text-align:center; vertical-align: middle;">Tanggal</th>
                        <th style="text-align:center; vertical-align: middle;">Jumlah</th>
                    </tr>
                </thead>
                <tbody style="text-align:center; vertical-align: middle;">
                    
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>
<?php } ?>
</div>

<!-- /.container-fluid -->
<!-- ============ MODAL DATA REQUEST PANGKALAN =============== -->

<div class="modal fade" id="add_request" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
            <div class="modal-header">
                <center><b>
                <h4 class="modal-title" id="exampleModalLabel">Tambah Data Pembelian</h4></b></center>    
            </div>
            <form action="<?=base_url('Transaksi');?>/save" method="post" id="compose-form">
            <div class="modal-body"> 
                <div class="form-group">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" class="form-control">
                </div>
                <div class="form-group">
                    <label>Jumlah</label>
                    <input type="number" class="form-control" name="jumlah">
                    <input type="number" class="form-control" name="id_pangkalan" style="display:none;">
                    <input type="number" class="form-control" name="id_request" style="display:none;">
                </div>
                <button type="reset" class="btn btn-danger" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary btn-simpan">Simpan</button>
                </form>
            </div>
            </div>
        </div>
        </div>
<!--- END MODAL DATA REQUEST PANGKALAN --->
<?= $this->endSection() ?>
<?= $this->section('custom_script') ?>
<script>
    $(function() {
        const d = new Date();
        var c = d.getMonth() +1 ;
        //alert(c);
        var tanggal = d.getFullYear()+'-'+c;
        var tahun = document.getElementById('tahun');
        var tahun2 = document.getElementById('tahunrequest');
        var tahun3 = document.getElementById('tahunpangkalan');
        var tahun4 = document.getElementById('tahunbeli');
        var bulan = document.getElementById('bulan');
        var bulan2 = document.getElementById('bulanrequest');
        var bulan3 = document.getElementById('bulanpangkalan');
        var bulan4 = document.getElementById('bulanbeli');
        $(tahun).val(d.getFullYear());
        $(tahun2).val(d.getFullYear());
        $(tahun3).val(d.getFullYear());
        $(tahun4).val(d.getFullYear());
        $(bulan).val(c);
        $(bulan2).val(c);
        $(bulan3).val(c);
        $(bulan4).val(c);
        table = $('#datawidth').DataTable({ 
            processing: true,
            serverSide: true,
            order: [1,'asc'], //init datatable not ordering
            ajax: { url:"<?php echo site_url('transaksi/json2')?>/"+tanggal},
            columns: [
                        {data: null,
                            render: function (data, type, full, meta) {
                                return  meta.row + 1;
                        },orderable: false, searchable: false},
                        {data: "tanggal"},
                        {data: "customer"},
                        {data: "alamat"},
                        {data: "jumlah"},
                        { data: 'id', orderable: false, searchable: false, 
                         render : function(data,type,row){
                            return '<button type="button" class="btn btn-success btn-edit-admin" data-id="'+data+'"><i class="fa fa-edit"></i> Edit</button> \
                            <a class="btn btn-danger btn-hapus" data-id="'+data+'" data-handler="beli" \
                            <i class="fa fa-trash"></i> Hapus</a> \
					        <form id="delete-form-'+data+'-beli" action="<?=base_url('transaksi/destroy')?>/'+data+'" \
                            method="GET" style="display: none;"> \
                            </form>'
                            }
                        },
                    ],
        });

        var maxstok;
        var stoktriger;
        $.ajax({
            url: '<?php echo base_url('dashboard/get_stok');?>',
            type: 'GET',
            dataType: 'json',
            success: function (data) {
               // alert(data);
                maxstok = data;
            } 
        });    
        table2 = $('#datarequest').DataTable({ 
            processing: true,
            serverSide: true,
            order: [1,'asc'], //init datatable not ordering
            ajax: { url:"<?php echo site_url('transaksi/json3')?>/"+tanggal },
            columns: [
                        {data: null,
                            render: function (data, type, full, meta) {
                                return  meta.row + 1;
                        },orderable: false, searchable: false},
                        {data: "tanggal"},
                        {data: "customer"},
                        {data: "alamat"},
                        {data: "jumlah",
                            render : function(data,type,row){
                                if(data > maxstok)
                                { 
                                    stoktriger = "disabled";
                                }else{
                                    stoktriger = "";
                                }
                                return data;
                            }
                        },
                        { data: 'id', orderable: false, searchable: false, 
                         render : function(data,type,row){
                            return '<button type="button" class="btn btn-success btn-setuju" '+stoktriger+' data-id="'+data+'"><i class="fa fa-check"></i> Confirm</button> \
                            <a class="btn btn-danger btn-hapus" data-id="'+data+'" data-handler="request" \
                            <i class="fa fa-trash"></i> Hapus</a> \
					        <form id="delete-form-'+data+'-request"  action="<?=base_url('transaksi/hapus')?>/'+data+'" \
                            method="GET" style="display: none;"> \
                            </form>'
                            }
                        },
                    ],
        });
        table3 = $('#datapangkalan').DataTable({
            processing: true,
            serverSide: true,
            order: [1,'asc'], //init datatable not ordering
            ajax: { url:"<?php echo site_url('transaksi/json4')?>/"+tanggal },
            columns: [
                        {data: null,
                            render: function (data, type, full, meta) {
                                return  meta.row + 1;
                        },orderable: false, searchable: false},
                        {data: "tanggal"},
                        {data: "jumlah"},
                        { data: 'id', orderable: false, searchable: false, 
                         render : function(data,type,row){
                            return '<a class="btn btn-danger btn-hapus" data-id="'+data+'" data-handler="request" \
                            <i class="fa fa-trash"></i> Hapus</a> \
					        <form id="delete-form-'+data+'-request" action="<?=base_url('transaksi/hapus')?>/'+data+'" \
                            method="GET" style="display: none;"> \
                            </form>'
                            }
                        },
                    ],
        });
        
        table4 = $('#databeli').DataTable({
            processing: true,
            serverSide: true,
            order: [1,'asc'], //init datatable not ordering
            ajax: { url:"<?php echo site_url('transaksi/json5')?>/"+tanggal },
            columns: [
                        {data: null,
                            render: function (data, type, full, meta) {
                                return  meta.row + 1;
                        },orderable: false, searchable: false},
                        {data: "tanggal"},
                        {data: "jumlah"},
                    ],
        });
        $.ajax({
            url: '<?php echo base_url('dashboard/get_stok');?>',
            type: 'GET',
            dataType: 'json',
            success: function (data) {
        //        alert(data);
                $('#max_stok').append(data);
            } 
        });    
    });

    function changetanggal() {
        var tahun = $("#tahun option:selected").val();
        var bulan = $("#bulan option:selected").val();
        var tanggal = tahun+"-"+bulan;
     //   alert('Bulan : ' +bulan);
     //   alert('Tahun : ' +tahun);
     //   alert('Tanggal : ' +tanggal);
        table.ajax.url('<?php echo site_url('transaksi/json2')?>/' +tanggal).load();
    };

    function changetanggal2() {
        var tahun = $("#tahunrequest option:selected").val();
        var bulan = $("#bulanrequest option:selected").val();
        var tanggal = tahun+"-"+bulan;
     //   alert('Bulan : ' +bulan);
     //   alert('Tahun : ' +tahun);
     //   alert('Tanggal : ' +tanggal);
        table2.ajax.url('<?php echo site_url('transaksi/json3')?>/' +tanggal).load();
    };
    function changetanggal3() {
        var tahun = $("#tahunpangkalan option:selected").val();
        var bulan = $("#bulanpangkalan option:selected").val();
        var tanggal = tahun+"-"+bulan;
     //   alert('Bulan : ' +bulan);
     //   alert('Tahun : ' +tahun);
     //   alert('Tanggal : ' +tanggal);
        table3.ajax.url('<?php echo site_url('transaksi/json4')?>/' +tanggal).load();
    };
    function changetanggal4() {
        var tahun = $("#tahunbeli option:selected").val();
        var bulan = $("#bulanbeli option:selected").val();
        var tanggal = tahun+"-"+bulan;
     //   alert('Bulan : ' +bulan);
     //   alert('Tahun : ' +tahun);
     //   alert('Tanggal : ' +tanggal);
        table4.ajax.url('<?php echo site_url('transaksi/json5')?>/' +tanggal).load();
    };
    /*
    dataSrc: function ( receivedData ) {
                        console.log(receivedData); // Here you can know that the data has been received
                        return receivedData;
                        },
    */
    $("body").on("click",".btn-setuju",function(){
            var id = jQuery(this).attr("data-id");
                    
            $.ajax({
                url: "<?=base_url('Transaksi');?>/getData/"+id,
                type: "GET",
                cache: false,
                dataType: 'json',
                success: function (dataResult) { 
                console.log(dataResult);
                var resultData = dataResult.data;
                $.each(resultData,function(index,row){
                    jQuery("input[name=tanggal]").val(row.tanggal);
                    jQuery("input[name=jumlah]").val(row.jumlah);
                    jQuery("input[name=id_pangkalan]").val(row.id_pangkalan);
                    jQuery("input[name=id_request]").val(row.id);
                    })
                }
            });
            Swal.fire({
                title: 'Simpan Data ?',
                // text: "Data yang dihapus tidak dapat dikembalikan !",
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes',
                cancelButtonText: 'Tidak'
                }).then((result) => {
                if (result.value) {
                    Swal.fire(
                    'Data Disimpan!',
                    '',
                    'success'
                    ).then(function(){document.getElementById('compose-form').submit();});            
                }              
                });

        });

        function kosongkan()
        {
            jQuery("input[name=tanggal]").val("");
            jQuery("input[name=jumlah]").val("");
        }

        $("body").on("click",".btn-add-admin",function(){
                kosongkan();
                jQuery("#compose-form-admin").attr("action",'<?=base_url('transaksi');?>/tambah');
                jQuery("#add_modal .modal-title").html("Tambah Data <?=$title;?>");
                jQuery("#add_modal").modal("toggle");
                    
        });

        $("body").on("click",".btn-edit-admin",function(){
            var id = jQuery(this).attr("data-id");
                    
            $.ajax({
                    url: "<?=base_url('transaksi');?>/getjson_admin/"+id,
                    type: "GET",
                    cache: false,
                    dataType: 'json',
                    success: function (dataResult) { 
                        console.log(dataResult);
                        var resultData = dataResult.data;
                        $.each(resultData,function(index,row){
                            jQuery("input[name=tanggal]").val(row.tanggal);
                            jQuery("input[name=jumlah]").val(row.jumlah);
                            jQuery("select[name=pangkalan]").val(row.user_id);
                            /*
                                alert(row.nama);
                                alert(row.alamat);
                                alert(row.jabatan);
                                alert(row.tanggal_lahir);
                            */
                        })
                    }
                });
                jQuery("#compose-form-admin").attr("action",'<?=base_url('transaksi');?>/update/'+id);
                jQuery("#add_modal .modal-title").html("Update Data <?=$title?>");
                jQuery("#add_modal").modal("toggle");
        });

        $("body").on("click",".btn-print-admin", function(){
            var tahun = $("#tahun option:selected").val();
            var bulan = $("#bulan option:selected").val();
            var tanggal = tahun+"-"+bulan;
            window.location.href = "<?=base_url('transaksi/print/')?>/"+tanggal;
        })

        $("#compose-form-admin input[name=jumlah]").keyup(function(evt){
            $.ajax({
            url: '<?php echo base_url('dashboard/get_stok');?>',
            type: 'GET',
            dataType: 'json',
            success: function (data) {
               // alert(data);
              if($("#compose-form-admin input[name=jumlah]").val() > data)
              {
                $("#compose-form-admin .btn-simpan").prop("disabled", true)
              }else{
                
                $("#compose-form-admin .btn-simpan").prop("disabled", false)
              }
            } 
            });    
        })

</script>
<?= $this->endSection() ?>