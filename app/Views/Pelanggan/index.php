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
    <button type="button" class="btn btn-primary btn-add" style="float: right;" data-toggle="modal" data-target="#compose"><i class="fa fa-plus"></i> Tambah Data 
        </button>
        <h6 class="m-0 font-weight-bold text-primary" style="padding: 12px 6px;">Data Pelanggan</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="datawidth" width="100%" cellspacing="0">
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
<!-- ============ MODAL DATA JADWAL =============== -->

<div class="modal fade" id="compose" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
            <div class="modal-header">
                <center><b>
                <h4 class="modal-title" id="exampleModalLabel">Tambah Pelanggan</h4></b></center>    
            </div>
            <form action="<?=base_url('pelanggan/save');?>" method="post" id="compose-form">
            <div class="modal-body"> 
                <div class="form-group">
                    <label>Nama</label>
                    <input type="text" name="nama" class="form-control">
                </div>
                <div class="form-group">
                    <label>Alamat</label>
                    <input type="text" class="form-control" name="alamat" >
                </div>
                <div class="form-group">
                    <label>Kategori</label>
                    <select name="kategori" class="form-control">
                        <option value="Rumah Tangga">Rumah Tangga</option>
                        <option value="UMKM">UMKM</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Pangkalan</label>
                    <input type="text" class="form-control" name="pangkalan" hidden value="<?=$session->user_id?>">
                    <input type="text" class="form-control" name="user_name" disabled value="<?=$session->user_name?>">
                </div>
                <button type="reset" class="btn btn-danger" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary btn-simpan">Simpan</button>
                </form>
            </div>
            </div>
        </div>
        </div>
<!--- END MODAL DATA JADWAL--->

<!-- /.container-fluid -->
<?= $this->endSection() ?>
<?= $this->section('custom_script') ?>
<script>
    $(function() {
        $('#datawidth').DataTable({ 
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
                            return '<button type="button" class="btn btn-success btn-edit" data-id="'+data+'"><i class="fa fa-edit"></i> Edit</button> \
                            <a class="btn btn-danger btn-hapus" data-id="'+data+'" data-handler="pelanggan" href="<?=base_url('pelanggan/delete')?>/'+data+'">\
                            <i class="fa fa-trash"></i> Hapus</a> \
					        <form id="delete-form-'+data+'-pelanggan" action="<?=base_url('pelanggan/delete')?>/'+data+'" \
                            method="GET" style="display: none;"> \
                            </form>'
                            }
                        },
                    ],
            order: [[ 1, "asc" ]]
        });
    });

    //Button Trigger
    $("body").on("click",".btn-add",function(){
                kosongkan();
                jQuery("#compose-form").attr("action",'<?=base_url('Pelanggan');?>/save');
                jQuery("#compose .modal-title").html("Tambah Data <?=$title;?>");
                jQuery("#compose").modal("toggle");
                    
        });

        $("body").on("click",".btn-edit",function(){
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
                            jQuery("input[name=nama]").val(row.nama);
                            jQuery("input[name=alamat]").val(row.alamat);
                            jQuery("input[name=kategori]").val(row.kategori);
                            /*
                                alert(row.nama);
                                alert(row.alamat);
                                alert(row.kategori);
                            */
                        })
                    }
                });
                jQuery("#compose-form").attr("action",'<?=base_url('pelanggan');?>/update/'+id);
                jQuery("#compose .modal-title").html("Update Data <?=$title?>");
                jQuery("#compose").modal("toggle");
        });
        
        $("body").on("click",".btn-simpan",function(){
                Swal.fire(
                    'Data Disimpan!',
                    '',
                    'success'
                    )
        });

        function kosongkan()
        {
            jQuery("input[name=nama]").val("");
            jQuery("input[name=alamat]").val("");
            jQuery("input[name=kategori]").val("1");
        }
</script>
<?= $this->endSection() ?>