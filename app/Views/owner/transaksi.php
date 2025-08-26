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
    <button type="button" class="btn btn-danger btn-print-owner" style="float: right;"><i class="fa fa-print"></i> Buat Laporan 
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
                        <th style="text-align:center; vertical-align: middle;">Jumlah</th>
                        <th style="text-align:center; vertical-align: middle;">Harga Jual</th>
                        <th style="text-align:center; vertical-align: middle;">Harga Beli</th>
                        <th style="text-align:center; vertical-align: middle;" width="25%">Profit</th>
                    </tr>
                </thead>
                <tbody style="text-align:center; vertical-align: middle;">
                    
                </tbody>
                <tfoot>
                        <th  style="text-align:center; vertical-align: middle;" colspan="4">Total</th>
                        <th id="a1" style="text-align:center; vertical-align: middle;">Harga Jual</th>
                        <th id="a2" style="text-align:center; vertical-align: middle;">Harga Beli</th>
                        <th id="a3" style="text-align:center; vertical-align: middle;" width="25%">Profit</th>
                </tfoot>
            </table>
            
        </div>
    </div>
</div>
</div>

<?= $this->endSection() ?>
<?= $this->section('custom_script') ?>
<script src="<?php echo base_url('assets/js/dashboard-chart-area.js');?>"></script>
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
            serverSide: false,
            paging:false,
            searching: false,
            ordering: false,
            info: false,
            order: [1,'asc'], //init datatable not ordering
            ajax: { url:"<?php echo site_url('owner/json2')?>/"+tanggal},
            columns: [
                        {data: null,
                            render: function (data, type, full, meta) {
                                return  meta.row + 1;
                        },orderable: false, searchable: false},
                        {data: "tanggal"},
                        {data: "customer"},
                        {data: "jumlah"},
                        {data: "harga_jual", render: function(data, type, full, meta){
                            return '<div style="display: flex;flex-wrap: nowrap;align-content: center;justify-content: space-between;">\
                                        <span>Rp. </span>\
                                        <span>'+number_format(data)+'</span>\
                                    </div>';
                        }},
                        {data: "harga_beli", render: function(data, type, full, meta){
                            return '<div style="display: flex;flex-wrap: nowrap;align-content: center;justify-content: space-between;">\
                                        <span>Rp. </span>\
                                        <span>'+number_format(data)+'</span>\
                                    </div>';
                        }},
                        {data: "profit", render: function(data, type, full, meta){
                            return '<div style="display: flex;flex-wrap: nowrap;align-content: center;justify-content: space-between;">\
                                        <span>Rp. </span>\
                                        <span>'+number_format(data)+'</span>\
                                    </div>';
                        }},
                    ],
        });
        $.ajax({
                    url: "<?=base_url('owner');?>/json3/"+tanggal,
                    type: "GET",
                    cache: false,
                    dataType: 'json',
                    success: function (dataResult) { 
                        console.log(dataResult);
                        var resultData = dataResult.data;
                        jQuery("#a1").html('<div style="display: flex;flex-wrap: nowrap;align-content: center;justify-content: space-between;">\
                                        <span>Rp. </span>\
                                        <span>'+number_format(dataResult.jual)+'</span>\
                                    </div>');
                        jQuery("#a2").html(dataResult.beli);
                        jQuery("#a3").html(dataResult.profit);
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
        $.ajax({
                    url: "<?=base_url('owner');?>/json3/"+tanggal,
                    type: "GET",
                    cache: false,
                    dataType: 'json',
                    success: function (dataResult) { 
                        console.log(dataResult);
                        var resultData = dataResult.data;
                        jQuery("#a1").html('<div style="display: flex;flex-wrap: nowrap;align-content: center;justify-content: space-between;">\
                                        <span>Rp. </span>\
                                        <span>'+number_format(dataResult.jual)+'</span>\
                                    </div>');
                        jQuery("#a2").html('<div style="display: flex;flex-wrap: nowrap;align-content: center;justify-content: space-between;">\
                                        <span>Rp. </span>\
                                        <span>'+number_format(dataResult.beli)+'</span>\
                                    </div>');
                        jQuery("#a3").html('<div style="display: flex;flex-wrap: nowrap;align-content: center;justify-content: space-between;">\
                                        <span>Rp. </span>\
                                        <span>'+number_format(dataResult.profit)+'</span>\
                                    </div>');
                    }
            });
        table.ajax.url('<?php echo site_url('owner/json2')?>/' +tanggal).load();
    };

    
    /*
    dataSrc: function ( receivedData ) {
                        console.log(receivedData); // Here you can know that the data has been received
                        return receivedData;
                        },
    */
    $("body").on("click",".btn-print-owner", function(){
        var tahun = $("#tahun option:selected").val();
        var bulan = $("#bulan option:selected").val();
        var tanggal = tahun+"-"+bulan;
        window.location.href = "<?=base_url('owner/print/')?>/"+tanggal;
    })
</script>
<?= $this->endSection() ?>