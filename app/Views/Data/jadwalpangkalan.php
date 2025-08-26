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
        <h6 class="m-0 font-weight-bold text-primary" style="padding: 12px 6px;">Data Jadwal</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="data-pangkalan" width="100%" cellspacing="0">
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
        <h6 class="m-0 font-weight-bold text-primary" style="padding: 12px 6px;">Histori Jadwal</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="datahistory" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th style="text-align:center; vertical-align: middle;">No</th>
                        <th style="text-align:center; vertical-align: middle;">Tanggal</th>
                        <th style="text-align:center; vertical-align: middle;">Jumlah</th>
                        <th style="text-align:center; vertical-align: middle;">Status</th>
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

<?= $this->endSection() ?>
<?= $this->section('custom_script') ?>
<script>
    $(function() {
        table = $('#datahistory').DataTable({ 
            processing: true,
            serverSide: true,
            order: [1,'desc'], //init datatable not ordering
            ajax: { url:"<?php echo site_url('jadwal/json_history')?>"},
            columns: [
                        {data: null,
                            render: function (data, type, full, meta) {
                                return  meta.row + 1;
                        },orderable: false, searchable: false},
                        {data: "tanggal"},
                        {data: "stok"},
                        {data: "keterangan"},
                    ],
        });

        table = $('#data-pangkalan').DataTable({ 
            processing: true,
            serverSide: true,
            order: [1,'desc'], //init datatable not ordering
            ajax: { url:"<?php echo site_url('jadwal/json_pangkalan')?>"},
            columns: [
                        {data: null,
                            render: function (data, type, full, meta) {
                                return  meta.row + 1;
                        },orderable: false, searchable: false},
                        {data: "tanggal"},
                        {data: "stok"},
                        {data: "nama"},
                    ],
        });
    });

    
</script>
<?= $this->endSection() ?>