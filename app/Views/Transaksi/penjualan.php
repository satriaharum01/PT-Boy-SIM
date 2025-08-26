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
    <button type="button" class="btn btn-primary btn-add" style="float: right;"><i class="fa fa-plus"></i> Tambah Data 
        </button>
    <button type="button" class="btn btn-danger btn-print-pangkalan" style="float: right; margin-right:2%;"><i class="fa fa-print"></i> Buat Laporan 
        </button>
        <h6 class="m-0 font-weight-bold text-primary" style="padding: 12px 6px;">Data Penjualan</h6>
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
                        <th style="text-align:left; vertical-align: middle; border:none;" colspan="2">Rumah Tangga  
                            <br>Pengecer 
                            <br>UKM </th>
                        <th style=" border:none;">: <span id="masak">300</span> Tbg<br> : <span id="toko">&ensp;30</span> Tbg <br> : <span id="ukm">&ensp;&ensp;3</span> Tbg</th>
                        <th style="text-align:center; vertical-align: middle; border:none;"></th>
                        <th style="text-align:center; vertical-align: middle; border:none;"></th>
                        <th style="text-align:center; vertical-align: middle; border:none;"></th>
                        <th style="text-align:left; vertical-align: top;" width="25%">Total Tabung : &emsp; <span id="total">300</span> Tbg
                        </th>
                    </tr>
                    <tr>
                        <th style="text-align:center; vertical-align: middle;">No</th>
                        <th style="text-align:center; vertical-align: middle;" >Pelanggan</th>
                        <th style="text-align:center; vertical-align: middle;" >Kategori</th>
                        <th style="text-align:center; vertical-align: middle;">Keterangan</th>
                        <th style="text-align:center; vertical-align: middle;">Tanggal</th>
                        <th style="text-align:center; vertical-align: middle;">Qty</th>
                        <th style="text-align:center; vertical-align: middle;" width="25%">Aksi</th>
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
                <h4 class="modal-title" id="exampleModalLabel">Tambah Data Penjualan</h4></b></center>    
            </div>
            <form action="<?=base_url('Transaksi');?>/savejual" method="post" id="compose-form">
            <div class="modal-body"> 
                <div class="form-group">
                    <label>Pelanggan <span id="notice" style="color:red; display:none;">Invalid</span></label>
                    <div style="display:flex;flex-direction:row;">
                    <input type="text" name="pelangganid" hidden>
                    <input style="flex-grow:2;" name="pelanggan" type="text" class="form-control input1">
                    <button type="button" style="position:absolute; right:0; margin-right:3%;" class="btn btn-primary btn-cari"><i class="fa fa-search"></i> Cari </button>
                    </div>
                </div>
                <div class="form-group">
                    <label>Category</label>
                    <input type="text" class="form-control" name="category" disabled>
                </div>
                <div class="form-group">
                    <label>Keterangan</label>
                    <select name="keterangan" class="form-control" id="">
                        <option value="0" selected disabled>--- Pilih Keterangan ---</option>
                        <option value="Masak">Masak</option>
                        <option value="Toko">Toko</option>
                        <option value="UKM">UKM</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Tanggal</label>
                    <input type="date" class="form-control" name="tanggal">
                </div>
                <div class="form-group">
                    <label>Qty</label>
                    <span id="max_stok" style="position: absolute;right: 0;margin-right: 10%;margin-top: 8%;color:red">Stok : </span>
                    <input type="number" class="form-control" name="jumlah">
                </div>
                <button type="reset" class="btn btn-danger" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary btn-simpan">Simpan</button>
                </form>
            </div>
            </div>
        </div>
        </div>
<!--- END MODAL DATA --->

<!-- ============ MODAL PELANGGAN =============== -->

    <div class="modal fade" id="pelanggan" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div style="max-width: 700px;" class="modal-dialog" role="document">
            <div class="modal-content">
            <div class="modal-header">
                <center><b>
                <h4 class="modal-title" id="exampleModalLabel">Data Pelanggan</h4></b></center>    
            </div>
            <div class="modal-body">
            <table class="table table-bordered" id="data-pelanggan" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th style="text-align:center; vertical-align: middle;">No</th>
                        <th style="text-align:center; vertical-align: middle;">Nama</th>
                        <th style="text-align:center; vertical-align: middle;">Kategori</th>
                        <th style="text-align:center; vertical-align: middle;">Alamat</th>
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
<!--- END MODAL DATA --->
<?= $this->endSection() ?>
<?= $this->section('custom_script') ?>
<script>
    $(function() {
        const d = new Date();
        var c = d.getMonth() +1 ;
        //alert(c);
        var tanggal = d.getFullYear()+'-'+c;
        var tahun = document.getElementById('tahun');
        var bulan = document.getElementById('bulan');
        $(tahun).val(d.getFullYear());
        $(bulan).val(c);
        table = $('#datawidth').DataTable({ 
            processing: true,
            serverSide: true,
            order: [4,'asc'], //init datatable not ordering
            ajax: { url:"<?php echo site_url('transaksi/json')?>/"+tanggal },
            columns: [
                        {data: null,
                            render: function (data, type, full, meta) {
                                return  meta.row + 1;
                        },orderable: false, searchable: false},
                        {data: "customer"},
                        {data: "category"},
                        {data: "keterangan"},
                        {data: "tanggal"},
                        {data: "qty"},
                        { data: 'id', orderable: false, searchable: false, 
                         render : function(data,type,row){
                            return '<button type="button" class="btn btn-success btn-edit" data-id="'+data+'"><i class="fa fa-edit"></i> Edit</button> \
                            <a class="btn btn-danger" data-id="'+data+'" data-handler="penjualan" href="<?=base_url('transaksi/delete')?>/'+data+'" \
                            onclick="Confirmation('+data+')"> \
                            <i class="fa fa-trash"></i> Hapus</a> \
					        <form id="delete-form-'+data+'-penjualan" action="<?=base_url('transaksi/delete')?>/'+data+'" \
                            method="GET" style="display: none;"> \
                            </form>'
                            }
                        },
                    ],
        });
        $('#data-pelanggan').DataTable({ 
            processing: true,
            serverSide: true,
            order: [], //init datatable not ordering
            ajax: "<?php echo site_url('pelanggan/ajaxDatatables')?>",
            columns: [
                        {data: null,
                            render: function (data, type, full, meta) {
                                return  meta.row + 1;
                        },orderable: false, searchable: false},
                        {data: 'nama'},
                        {data: 'kategori'},
                        {data: 'alamat'},
                        { data: 'id_pelanggan', orderable: false, searchable: false, 
                         render : function(data,type,row){
                            return '<button type="button" class="btn btn-primary btn-pilih" data-id="'+data+'"><i class="fa fa-check"></i> Pilih</button>'
                            }
                        },
                    ],
            order: [[ 1, "asc" ]]
        });
        $.ajax({
                url: "<?=base_url('Transaksi');?>/json_keterangan/"+tanggal,
                type: "GET",
                cache: false,
                dataType: 'json',
                    success: function (dataResult) { 
                        console.log(dataResult);
                        var resultData = dataResult.data;
                        
                        $.each(resultData,function(index,row){
                        $("#ukm").html(row.ukm);
                        $("#masak").html(row.masak);
                        $("#toko").html(row.toko);
                        $("#total").html(row.total);
                        //alert(row.kategori);
                    })
                    }
                });
        var id = <?=$session->user_id?>;
        $.ajax({
            url: '<?php echo base_url('pangkalan/get_stok');?>/'+id,
            type: 'GET',
            dataType: 'json',
            success: function (data) {
        //        alert(data);
                $('#max_stok').append(data);
            } 
        });    
    });

    function changepelanggan(){
        var cat = $("#pelanggan option:selected").val();
                    $.ajax({
                        url: "<?=base_url('Transaksi');?>/getcategory/"+cat,
                        type: "GET",
                        cache: false,
                        dataType: 'json',
                        success: function (dataResult) { 
                            console.log(dataResult);
                            var resultData = dataResult.data;
                            $.each(resultData,function(index,row){
                                jQuery("input[name=category]").val(row.kategori);
                                //alert(row.kategori);
                            })
                        }
                    });
    };

    $("body").on("click",".btn-print-pangkalan", function(){
        
        const d = new Date();
        var c = d.getMonth() +1 ;
        //alert(c);
        var tanggal = d.getFullYear()+'-'+c;
        var tahun = document.getElementById('tahun');
        var bulan = document.getElementById('bulan');
        $(tahun).val(d.getFullYear());
        $(bulan).val(c);

        window.location.href = "<?=base_url('pangkalan/print/')?>/"+tanggal;
    })

    $('body').on('click','.btn-cari', function(){
        jQuery("#pelanggan").modal("toggle");
    })
    function changetanggal() {
        var tahun = $("#tahun option:selected").val();
        var bulan = $("#bulan option:selected").val();
        var tanggal = tahun+"-"+bulan;
     //   alert('Bulan : ' +bulan);
     //   alert('Tahun : ' +tahun);
     //   alert('Tanggal : ' +tanggal);
        table.ajax.url('<?php echo site_url('transaksi/json')?>/' +tanggal).load();
       
        $.ajax({
                url: "<?=base_url('Transaksi');?>/json_keterangan/"+tanggal,
                type: "GET",
                cache: false,
                dataType: 'json',
                    success: function (dataResult) { 
                        console.log(dataResult);
                        var resultData = dataResult.data;
                        
                        $.each(resultData,function(index,row){
                        $("#ukm").html(row.ukm);
                        $("#masak").html(row.masak);
                        $("#toko").html(row.toko);
                        $("#total").html(row.total);
                        //alert(row.kategori);
                    })
                    }
                });
    };
    /*
    dataSrc: function ( receivedData ) {
                        console.log(receivedData); // Here you can know that the data has been received
                        return receivedData;
                        },
    */

    $("body").on("click",".btn-edit",function(){
            var id = jQuery(this).attr("data-id");
                    
            $.ajax({
                    url: "<?=base_url('transaksi');?>/getjson/"+id,
                    type: "GET",
                    cache: false,
                    dataType: 'json',
                    success: function (dataResult) { 
                        console.log(dataResult);
                        var resultData = dataResult.data;
                        $.each(resultData,function(index,row){
                            jQuery("input[name=pelanggan]").val(row.customer);
                            jQuery("input[name=pelangganid]").val(row.id_pelanggan);
                            jQuery("select[name=keterangan]").val(row.keterangan);
                            jQuery("input[name=category]").val(row.category);
                            jQuery("input[name=jumlah]").val(row.qty);
                            jQuery("input[name=tanggal]").val(row.tanggal);
                            /*
                                alert(row.nama);
                                alert(row.alamat);
                                alert(row.kategori);
                            */
                        })
                    }
                });
                jQuery("#compose-form").attr("action",'<?=base_url('Transaksi');?>/savejual/'+id);
                jQuery("#compose .modal-title").html("Update Data <?=$title?>");
                jQuery("#compose").modal("toggle");
        });
        
        $("body").on("click",".btn-add",function(){
                jQuery("input[name=pelanggan]").val("");
                jQuery("select[name=keterangan]").val("0");
                jQuery("input[name=category]").val("");
                jQuery("input[name=jumlah]").val("");
                jQuery("input[name=tanggal]").val("");
                jQuery("#compose-form").attr("action",'<?=base_url('Transaksi');?>/savejual');
                jQuery("#compose .modal-title").html("Tambah Data <?=$title?>");
                jQuery("#compose").modal("toggle");
        });

    $("body").on("click",".btn-pilih",function(){
            var id = jQuery(this).attr("data-id");
                    
            $.ajax({
                    url: "<?=base_url('pelanggan');?>/getjson/"+id,
                    type: "GET",
                    cache: false,
                    dataType: 'json',
                    success: function (dataResult) { 
                        console.log(dataResult);
                        var resultData = dataResult.data;
                        $.each(resultData,function(index,row){
                            jQuery("input[name=pelangganid]").val(row.id_pelanggan);
                            jQuery("input[name=pelanggan]").val(row.nama);
                            jQuery("input[name=category]").val(row.kategori);
                        })
                    }
                });
                $("#notice").hide();
                $('.btn-simpan').prop("disabled", false);
                jQuery("#pelanggan").modal("hide");
    });
    $("input[name=pelanggan]").keyup(function(evt){
        var identity = $('.input1').val();
        $.ajax({
          url: '<?php echo base_url('pelanggan/cek'); ?>/'+identity,
          type: 'GET',
          dataType: 'json',
          success: function ( data) {
            //alert('Disabled Feature');
            if ( data == "0")
            {
                jQuery("input[name=pelangganid]").val("");
                jQuery("input[name=category]").val("");
                $("#notice").show();
                $('.btn-simpan').prop("disabled", true);
            }else{
                $.ajax({
                    url: "<?=base_url('pelanggan');?>/getjson/"+data,
                    type: "GET",
                    cache: false,
                    dataType: 'json',
                    success: function (dataResult) { 
                        console.log(dataResult);
                        var resultData = dataResult.data;
                        $.each(resultData,function(index,row){
                            jQuery("input[name=pelangganid]").val(row.id_pelanggan);
                            jQuery("input[name=category]").val(row.kategori);
                        })
                    }
                });
                $("#notice").hide();
                $('.btn-simpan').prop("disabled", false);
            }
               console.log(data.AcceptedServices); //view the returned json in the console
          }
        });    
    })
    $("#compose-form input[name=jumlah]").keyup(function(evt){
        var id = <?=$session->user_id?>;
            $.ajax({
            url: '<?php echo base_url('pangkalan/get_stok');?>/'+id,
            type: 'GET',
            dataType: 'json',
            success: function (data) {
               // alert(data);
              if($("#compose-form input[name=jumlah]").val() > data)
              {
                $("#compose-form .btn-simpan").prop("disabled", true)
              }else{
                
                $("#compose-form .btn-simpan").prop("disabled", false)
              }
            } 
            });    
        })
</script>
<?= $this->endSection() ?>