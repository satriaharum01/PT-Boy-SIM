<?= $this->extend('theme/header'); ?>
<?= $this->section('content') ?>

<!-- Begin Page Content -->
<div class="container-fluid">

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div class="row col-md-12">
            <div class="col-md-4 mb-4">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                        <button type="button" class="btn btn-primary btn-add" style="float: right;" ><i class="fa fa-plus"></i> Tambah Data 
                            </button>
                            <h6 class="m-0 font-weight-bold text-primary" style="padding: 12px 6px;">Input Harga</h6>
                        </div>
                        <div class="card-body">
                        <form action="<?=base_url('owner');?>/save" method="post" id="harga-form" style="">
                            <div class="modal-body"> 
                                <div class="form-group">
                                    <label>Harga Jual</label>
                                    <input  type="number" class="form-control" name="harga_jual">
                                    <input type="number" class="form-control" name="id_request" style="display:none;">
                                </div>
                                <div class="form-group">
                                    <label>Harga Beli</label>
                                    <input type="number" class="form-control" name="harga_beli">
                                </div>
                            </div>
                            <button hidden type="submit" class="btn btn-success btn-simpan">Simpan</button>
                        </form>
                        </div>
                    </div>      
                </div>
            <div class="col-md-8 mb-4">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary" style="padding: 12px 6px;">Data Harga</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered" id="datawidth" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th style="text-align:center; vertical-align: middle;">No</th>
                                        <th style="text-align:center; vertical-align: middle;">Harga Jual</th>
                                        <th style="text-align:center; vertical-align: middle;">Harga Beli</th>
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
        </div>
    </div>
</div>

<!-- /.container-fluid -->
<?= $this->endSection() ?>
<?= $this->section('custom_script') ?>
<script>
    $(function() {
        $('#datawidth').DataTable({ 
            processing: true,
            serverSide: true,
            order: [], //init datatable not ordering
            ajax: "<?php echo site_url('owner/table_harga')?>",
            columns: [
                        {data: null,
                            render: function (data, type, full, meta) {
                                return  meta.row + 1;
                        },orderable: false, searchable: false},
                        {data: 'harga_jual'},
                        {data: 'harga_beli'},
                        {data: 'status'},
                        { data: 'id', orderable: false, searchable: false, 
                         render : function(data,type,row){
                            return '<button type="button" class="btn btn-success btn-edit" data-id="'+data+'"><i class="fa fa-edit"></i> Edit</button> \
                            <button class="btn btn-primary btn-stat" data-id="'+data+'" data-handler="status">\
                            <i class="fa fa-circle"></i> Aktifkan</a> \
                            <form id="delete-form-'+data+'-status" action="<?=base_url('owner/harga_stat')?>/'+data+'" \
                            method="GET" style="display: none;"> \
                            </form>'
                            }
                        },
                    ],
            order: [[ 1, "asc" ]]
        });
    })
    $("body").on("click",".btn-add",function(){
        jQuery("#harga-form").attr("action",'<?=base_url('owner');?>/save');
        jQuery("#harga-form input[name=harga_jual]").val('');
        jQuery("#harga-form input[name=harga_beli]").val('');
        jQuery("#harga-form input[name=id_request]").val(0);     
        $('.btn-simpan').prop("hidden", false);
    });

    
    $("body").on("click",".btn-edit",function(){
        var id = jQuery(this).attr("data-id");
                    
                    $.ajax({
                            url: "<?=base_url('owner');?>/get_harga/"+id,
                            type: "GET",
                            cache: false,
                            dataType: 'json',
                            success: function (dataResult) { 
                                console.log(dataResult);
                                var resultData = dataResult.data;
                                $.each(resultData,function(index,row){
                                    jQuery("#harga-form input[name=harga_jual]").val(row.harga_jual);
                                    jQuery("#harga-form input[name=harga_beli]").val(row.harga_beli);  
                                    jQuery("#harga-form input[name=id_request]").val(row.id);     
                                    $('.btn-simpan').prop("hidden", false);
                                    /*
                                        alert(row.nama);
                                        alert(row.alamat);
                                        alert(row.kategori);
                                    */
                                })
                            }
                        });
        jQuery("#harga-form").attr("action",'<?=base_url('owner');?>/save');
        
    });
    $("#harga-form input[name=harga_jual]").keyup(function(){

        var a = parseFloat(jQuery("#harga-form input[name=harga_jual]").val());
        var b = parseFloat(jQuery("#harga-form input[name=harga_beli]").val());
        $('.btn-simpan').prop("hidden", false);
        if(a<=b)
        {
            $('.btn-simpan').prop("disabled", true);
        }else{
            $('.btn-simpan').prop("disabled", false);
        }
    })
    $("#harga-form input[name=harga_beli]").keyup(function(){
        var a = parseFloat(jQuery("#harga-form input[name=harga_jual]").val());
        var b = parseFloat(jQuery("#harga-form input[name=harga_beli]").val());
        $('.btn-simpan').prop("hidden", false);
        if(a<=b)
        {
            $('.btn-simpan').prop("disabled", true);
        }else{
            $('.btn-simpan').prop("disabled", false);
        }
    })
    $("body").on("click",".btn-stat",function(){
        var x = jQuery(this).attr("data-id");
        var y = jQuery(this).attr("data-handler");
        var xy = x+'-'+y;
        event.preventDefault()
            Swal.fire({
                title: 'Ubah Data ?',
                text: "Data yang diubah tidak dapat dikembalikan !",
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes',
                cancelButtonText: 'Tidak'
                }).then((result) => {
                if (result.value) {
                    Swal.fire(
                    'Data Diubah!',
                    '',
                    'success'
                    );
                    document.getElementById('delete-form-'+xy).submit();
                }              
                });
                                
        })
</script>
<?= $this->endSection() ?>