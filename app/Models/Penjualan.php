<?php namespace App\Models;
 
use CodeIgniter\Model;
 
class Penjualan extends Model{
    protected $table = 'penjualan';
    protected $allowedFields = ['tanggal','qty','keterangan','id_pelanggan','id_pangkalan'];
}