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
        <?php }?>
        <h6 class="m-0 font-weight-bold text-primary" style="padding: 12px 6px;">Data Absensi</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataabsensi" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th style="text-align:center; vertical-align: middle;">No</th>
                        <th style="text-align:center; vertical-align: middle;">Tanggal</th>
                        <th style="text-align:center; vertical-align: middle;">Nama</th>
                        <th style="text-align:center; vertical-align: middle;">Alamat</th>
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
                
                <h4 class="modal-title" id="exampleModalLabel">Tambah Data Absensi</h4></b>
              
                </center>    
            </div>
            <form action="" method="post" id="compose-form">
            <div class="modal-body">
                
                <div class="form-group">
                    <label>Tanggal</label>
                    <input type="date" class="form-control" name="tanggal" value="<?= set_value('tanggal') ?>">
                </div> 
                <div class="form-group">
                    <label>Nama Pegawai</label>
                    <select name="pegawai" class="form-control">
                        <?=$pegawai?>
                    </select>
                </div>
                <button type="reset" class="btn btn-danger" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary btn-simpan">Simpan</button>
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
        table = $('#dataabsensi').DataTable({ 
            processing: true,
            serverSide: true,
            order: [1,'asc'], //init datatable not ordering
            ajax: { url:"<?php echo site_url('absensi/json')?>"},
            columns: [
                        {data: null,
                            render: function (data, type, full, meta) {
                                return  meta.row + 1;
                        },orderable: false, searchable: false},
                        {data: "tanggal"},
                        {data: "nama"},
                        {data: "alamat"},
                        {data: "jabatan"},
                        { data: 'id', orderable: false, searchable: false, 
                         render : function(data,type,row){
                            return '<a class="btn btn-danger btn-hapus" data-id="'+data+'" data-handler="absensi" \
                            <i class="fa fa-trash"></i> Hapus</a> \
					        <form id="delete-form-'+data+'-absensi" action="<?=base_url('absensi/delete')?>/'+data+'" \
                            method="GET" style="display: none;"> \
                            </form>'
                            }
                        },
                    ],
        });
    });
    
    function kosongkan()
    {
        jQuery("input[name=tanggal]").val("");
    }

    //Button Trigger
    $("body").on("click",".btn-add",function(){
                kosongkan();
                jQuery("#compose-form").attr("action",'<?=base_url('absensi');?>/save');
                jQuery("#compose .modal-title").html("Tambah Data <?=$title;?>");
                jQuery("#compose").modal("toggle");
    });

        $("body").on("click",".btn-edit",function(){
                    var id = jQuery(this).attr("data-id");
                    
                    $.ajax({
                        url: "<?=base_url('absensi');?>/getjson/"+id,
                        type: "GET",
                        cache: false,
                        dataType: 'json',
                        success: function (dataResult) { 
                            console.log(dataResult);
                            var resultData = dataResult.data;
                            $.each(resultData,function(index,row){
                                jQuery("input[name=tanggal]").val(row.tanggal);
                                jQuery("input[name=pegawai]").val(row.id_pegawai);
                                /*
                                alert(row.nama);
                                alert(row.alamat);
                                alert(row.jabatan);
                                alert(row.tanggal_lahir);
                                */
                            })
                        }
                    });
                    jQuery("#compose-form").attr("action",'<?=base_url('absensi');?>/update/'+id);
                    jQuery("#compose .modal-title").html("Update Data <?=$title?>");
                    jQuery("#compose").modal("toggle");
        });
    
        $("body").on("click",".btn-simpan",function(){
            var n1 = jQuery("input[name=tanggal]").val();
            if( (n1.length < 3)){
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
        $("body").on("click",".btn-print", function(){
             window.open('<?=base_url('absensi/print')?>', 'Cetak Data Absensi');
        })
</script>
<?= $this->endSection() ?>