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
    <button type="button" class="btn btn-primary btn-add" style="float: right; margin-left: 5px;" data-toggle="modal" data-target="#add_modal"><i class="fa fa-plus"></i> Tambah Data 
        </button>
    <button type="button" class="btn btn-success btn-atur" style="float: right;  margin-left: 5px;" data-toggle="modal" data-target="#jadwalnew"><i class="fa fa-plus"></i> Atur Jadwal 
        </button>
    <button type="button" class="btn btn-warning btn-ubah" style="float: right;" data-toggle="modal" data-target="#ubah_stok"><i class="fa fa-edit"></i> Ubah Stok 
        </button>
        <h6 class="m-0 font-weight-bold text-primary" style="padding: 12px 6px;">Data Pangkalan</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="datapangkalan" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th style="text-align:center; vertical-align: middle;">No</th>
                        <th style="text-align:center; vertical-align: middle;">Nama</th>
                        <th style="text-align:center; vertical-align: middle;">No Registrasi</th>
                        <th style="text-align:center; vertical-align: middle;">Alamat</th>
                        <th style="text-align:center; vertical-align: middle;">Email</th>
                        <th style="text-align:center; vertical-align: middle;">Stok</th>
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
                <h4 class="modal-title" id="exampleModalLabel">Tambah Data Pangkalan</h4></b></center>    
            </div>
            <form action="" method="post" id="pangkalan-form">
            <div class="modal-body"> 
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="nama" class="form-control" value="<?= set_value('user_name') ?>">
                </div>
                <div class="form-group">
                    <label>No Registrasi</label>
                    <input type="number" class="form-control" name="noreg" value="<?= set_value('no_reg') ?>">
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="<?= set_value('user_email') ?>">
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" class="form-control" name="password" value="">
                </div>
                <div class="form-group">
                    <label>Alamat</label>
                    <input type="text" class="form-control" name="alamat" value="<?= set_value('alamat') ?>">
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

<div class="modal fade" id="jadwalnew" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
            <div class="modal-header">
                <center><b>
                <h4 class="modal-title" id="exampleModalLabel">Tambah Jadwal</h4></b></center>    
            </div>
            <form action="<?=base_url('jadwal/save');?>" method="post" id="compose-form">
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
<!-- ============ MODAL DATA UBAH STOK =============== -->

<div class="modal fade" id="ubah_stok" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
            <div class="modal-header">
                <center><b>
                <h4 class="modal-title" id="exampleModalLabel">Ubah Stok Pangkalan</h4></b></center>    
            </div>
            <form action="" method="post" id="stok-form">
            <div class="modal-body"> 
                <div class="form-group">
                    <label>Pangkalan</label>
                    <select id="pangkalanstok" onchange="changepangkalan()" name="pangkalan" class="form-control">
                        <option value="0" disabled selected>--- Pilih Pangkalan ---</option>
                        <?=$pangkalan?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Stok</label>
                    <input disabled type="number" class="form-control" name="stok" value="">
                </div>
                <button type="reset" class="btn btn-danger" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary btn-simpan">Simpan</button>
                </form>
            </div>
            </div>
        </div>
        </div>
<!--- END MODAL DATA UBAH STOK--->

<?= $this->endSection() ?>
<?= $this->section('custom_script') ?>
<script>
    $(function() {
        table = $('#datapangkalan').DataTable({ 
            processing: true,
            serverSide: true,
            order: [1,'asc'], //init datatable not ordering
            ajax: { url:"<?php echo site_url('pangkalan/json')?>"},
            columns: [
                        {data: null,
                            render: function (data, type, full, meta) {
                                return  meta.row + 1;
                        },orderable: false, searchable: false},
                        {data: "user_name"},
                        {data: "no_reg"},
                        {data: "alamat"},
                        {data: "user_email"},
                        {data: "stok"},
                        { data: 'user_id', orderable: false, searchable: false, 
                         render : function(data,type,row){
                            return '<button type="button" class="btn btn-success btn-edit" data-id="'+data+'"><i class="fa fa-edit"></i> Edit</button> \
                            <a class="btn btn-danger btn-hapus" data-id="'+data+'" data-handler="pangkalan" \
                            <i class="fa fa-trash"></i> Hapus</a> \
					        <form id="delete-form-'+data+'-pangkalan" action="<?=base_url('pangkalan/delete')?>/'+data+'" \
                            method="GET" style="display: none;"> \
                            </form>'
                            }
                        },
                    ],
        });
    });

    
    function kosongkan()
    {
        jQuery("input[name=nama]").val("");
        jQuery("input[name=email]").val("");
        jQuery("input[name=alamat]").val("");
        jQuery("input[name=noreg]").val("");
        jQuery("input[name=password]").val("");
    }

    //Button Trigger
    $("body").on("click",".btn-add",function(){
                kosongkan();
                jQuery("#pangkalan-form").attr("action",'<?=base_url('Pangkalan');?>/save');
                jQuery("#compose .modal-title").html("Tambah Data <?=$title;?>");
                jQuery("#compose").modal("toggle");
                    
        });

        $("body").on("click",".btn-edit",function(){
            var id = jQuery(this).attr("data-id");
                    
            $.ajax({
                    url: "<?=base_url('Pangkalan');?>/getjson/"+id,
                    type: "GET",
                    cache: false,
                    dataType: 'json',
                    success: function (dataResult) { 
                        console.log(dataResult);
                        var resultData = dataResult.data;
                        $.each(resultData,function(index,row){
                            jQuery("input[name=nama]").val(row.user_name);
                            jQuery("input[name=alamat]").val(row.alamat);
                            jQuery("input[name=noreg]").val(row.no_reg);
                            jQuery("input[name=email]").val(row.user_email);
                            jQuery("input[name=password]").val(row.user_password);
                            /*
                                alert(row.nama);
                                alert(row.alamat);
                                alert(row.jabatan);
                                alert(row.tanggal_lahir);
                            */
                        })
                    }
                });
                jQuery("#pangkalan-form").attr("action",'<?=base_url('Pangkalan');?>/update/'+id);
                jQuery("#compose .modal-title").html("Update Data <?=$title?>");
                jQuery("#compose").modal("toggle");
        });
        <?=base_url('Pangkalan');?>/update/'+id
        $("body").on("click",".btn-simpan",function(){
                Swal.fire(
                    'Data Disimpan!',
                    '',
                    'success'
                    )
        });
        function changepangkalan() {
        var pangkalan = $("#pangkalanstok option:selected").val();
        
        $.ajax({
                url: "<?=base_url('pangkalan');?>/getjson/"+pangkalan,
                type: "GET",
                cache: false,
                dataType: 'json',
                    success: function (dataResult) { 
                        console.log(dataResult);
                        var resultData = dataResult.data;
                        
                        $.each(resultData,function(index,row){   
                        jQuery("input[name=stok]").prop("disabled", false);
                        jQuery("input[name=stok]").val(row.stok);
                        //alert(row.kategori);
                    })
                    }
                });
        jQuery("#stok-form").attr("action",'<?=base_url('Pangkalan');?>/stok_update/'+pangkalan);
    };
</script>
<?= $this->endSection() ?>