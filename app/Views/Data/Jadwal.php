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
        <button type="button" class="btn btn-success btn-atur" style="float: right;"><i class="fa fa-plus"></i> Atur Jadwal 
        </button>
        <button type="button" class="btn btn-danger btn-print" style="float: right; margin-right:2%;"><i class="fa fa-print"></i> Cetak Jadwal 
        </button>
        <h6 class="m-0 font-weight-bold text-primary" style="padding: 12px 6px;">Data Jadwal</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="data-extract" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th style="text-align:center; vertical-align: middle;">No</th>
                        <th style="text-align:center; vertical-align: middle;">Tanggal</th>
                        <th style="text-align:center; vertical-align: middle;">Jumlah</th>
                        <th style="text-align:center; vertical-align: middle;">Supir</th>
                    </tr>
                </thead>
                <tbody style="text-align:center; vertical-align: middle;">
                    
                </tbody>
            </table>
        </div>
    </div>
</div>

 <!-- DataTales Example -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary" style="padding: 12px 6px;">Data Detail Jadwal</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="datapangkalan" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th style="text-align:center; vertical-align: middle;">No</th>
                        <th style="text-align:center; vertical-align: middle;">Tanggal</th>
                        <th style="text-align:center; vertical-align: middle;">Pangkalan</th>
                        <th style="text-align:center; vertical-align: middle;">Jumlah</th>
                        <th style="text-align:center; vertical-align: middle;">Status</th>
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
<!-- ============ MODAL DATA JADWAL =============== -->

<div class="modal fade" id="compose" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
            <div class="modal-header">
                <center><b>
                <h4 class="modal-title" id="exampleModalLabel">Tambah Jadwal</h4></b></center>    
            </div>
            <form action="<?=base_url('jadwal/update');?>" method="post" id="compose-form">
            <div class="modal-body"> 
                <div class="form-group">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" class="form-control">
                </div>
                <div class="form-group">
                    <label>Jumlah</label>
                    <input type="number" class="form-control" name="jumlah" value="">
                </div>
                <div class="form-group">
                    <label>Pangkalan</label>
                    <select name="pangkalan" class="form-control">
                        <?=$pangkalan?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Supir</label>
                    <select name="supir" class="form-control">
                        <?=$supir?>
                    </select>
                </div>
                <button type="reset" class="btn btn-danger" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary btn-simpan">Simpan</button>
                </form>
            </div>
            </div>
        </div>
        </div>
<!--- END MODAL DATA JADWAL--->
<!-- ============ MODAL DATA JADWAL =============== -->

<div class="modal fade" id="pilihsupir" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
            <div class="modal-header">
                <center><b>
                <h4 class="modal-title" id="exampleModalLabel">Pilih Supir</h4></b></center>    
            </div>
            <div class="modal-body"> 
                <table class="table table-bordered" id="data-cetak" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th style="text-align:center; vertical-align: middle;">No</th>
                            <th style="text-align:center; vertical-align: middle;">Tanggal</th>
                            <th style="text-align:center; vertical-align: middle;">Jumlah</th>
                            <th style="text-align:center; vertical-align: middle;">Supir</th>
                            <td style="text-align:center; vertical-align: middle;">Aksi</td>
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
<?= $this->endSection() ?>
<?= $this->section('custom_script') ?>
<script>
    $(function() {
        var indicator;
        table = $('#datapangkalan').DataTable({
            processing: true,
            serverSide: true,
            order: [1,'desc'], //init datatable not ordering
            ajax: { url:"<?php echo site_url('jadwal/json')?>"},
            columns: [
                        {data: null,
                            render: function (data, type, full, meta) {
                                return  meta.row + 1;
                        },orderable: false, searchable: false},
                        {data: "tanggal"},
                        {data: "nama"},
                        {data: "stok"},
                        {data: "keterangan", 
                            render : function(data,type,row){
                            if(data === 'Sudah Diantar'){indicator = 'Disabled'}else{indicator = ''}
                            return data;
                            }
                        },
                        { data: 'id', orderable: false, searchable: false, 
                         render : function(data,type,row){
                            
                            return '<button type="button" class="btn btn-success btn-approve" '+indicator+' data-id="'+data+'"><i class="fa fa-check"></i> Approve</button> \
                            <form id="approve-form-'+data+'" action="<?=base_url('jadwal/approve')?>/'+data+'" \
                            method="GET" style="display: none;"> \
                            </form> \
                            <a class="btn btn-danger btn-hapus" data-id="'+data+'" data-handler="jadwal" \
                            <i class="fa fa-trash"></i> Hapus</a> \
					        <form id="delete-form-'+data+'-jadwal" action="<?=base_url('jadwal/delete')?>/'+data+'" \
                            method="GET" style="display: none;"> \
                            </form>'
                            }
                        },
                    ],
        });

        table = $('#data-extract').DataTable({ 
            processing: true,
            serverSide: true,
            order: [1,'desc'], //init datatable not ordering
            ajax: { url:"<?php echo site_url('jadwal/json_main')?>"},
            columns: [
                        {data: null,
                            render: function (data, type, full, meta) {
                                return  meta.row + 1;
                        },orderable: false, searchable: false},
                        {data: "tanggal"},
                        {data: "jumlah"},
                        {data: "nama"},
                    ],
        });
        table = $('#data-cetak').DataTable({ 
            processing: true,
            serverSide: true,
            searching: false,
            order: [1,'desc'], //init datatable not ordering
            ajax: { url:"<?php echo site_url('jadwal/json_main')?>"},
            columns: [
                        {data: null,
                            render: function (data, type, full, meta) {
                                return  meta.row + 1;
                        },orderable: false, searchable: false},
                        {data: "tanggal"},
                        {data: "jumlah"},
                        {data: "nama"},
                        { data: 'id', orderable: false, searchable: false, 
                         render : function(data,type,row){
                            
                            return '<button type="button" class="btn btn-success btn-cetak" data-id="'+data+'"><i class="fa fa-check"></i> Pilih</button>'
                            }
                        },
                    ],
        });
    });

    $("body").on("click",".btn-approve",function(){
        var id = jQuery(this).attr("data-id");
        event.preventDefault()
            Swal.fire({
                title: 'Setujui Sudah Diantar ?',
                text: "Data yang diupdate tidak dapat dikembalikan !",
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes',
                cancelButtonText: 'Tidak'
                }).then((result) => {
                if (result.value) {
                    Swal.fire(
                    'Data Diupdate!',
                    '',
                    'success'
                    );
                    document.getElementById('approve-form-'+id).submit();
                }              
                });
    })
    $("body").on("click",".btn-edit",function(){
            var id = jQuery(this).attr("data-id");
                    
            $.ajax({
                    url: "<?=base_url('jadwal');?>/getjson/"+id,
                    type: "GET",
                    cache: false,
                    dataType: 'json',
                    success: function (dataResult) { 
                        console.log(dataResult);
                        var resultData = dataResult.data;
                        $.each(resultData,function(index,row){
                            jQuery("input[name=tanggal]").val(row.tanggal);
                            jQuery("input[name=jumlah]").val(row.jumlah);
                            jQuery("select[name=pangkalan]").val(row.pangkalan);
                            jQuery("select[name=supir]").val(row.supir);
                            /*
                                alert(row.nama);
                                alert(row.alamat);
                                alert(row.jabatan);
                                alert(row.tanggal_lahir);
                            */
                        })
                    }
                });
                jQuery("#compose-form").attr("action",'<?=base_url('jadwal');?>/update/'+id);
                jQuery("input[name=tanggal]").attr("disabled",'disabled');
                jQuery("input[name=jumlah]").attr("disabled",'disabled');
                jQuery("#compose .modal-title").html("Update Data <?=$title?>");
                jQuery("#compose").modal("toggle");
    });
    $("body").on("click",".btn-atur",function(){
        kosongkan();
        jQuery("#compose-form").attr("action",'<?=base_url('jadwal/save');?>');
        jQuery("#compose .modal-title").html("Tambah Data <?=$title?>");
        jQuery("#compose").modal("toggle");
    });

    $("body").on("click",".btn-print",function(){
        jQuery("#pilihsupir").modal("toggle");
    });

    $("body").on("click",".btn-cetak", function(){
        var id = jQuery(this).attr("data-id"); 
        window.open('<?=base_url('jadwal/print')?>/'+id+'', 'Cetak Jadwal Supir');
    })

    function kosongkan()
    {
        jQuery("input[name=tanggal]").val("");
        jQuery("input[name=jumlah]").val("");
        jQuery("input[name=tanggal]").attr("disabled",false);
        jQuery("input[name=jumlah]").attr("disabled",false);
    }
</script>
<?= $this->endSection() ?>