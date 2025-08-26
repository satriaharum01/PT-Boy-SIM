<?php namespace App\Models;
 
use CodeIgniter\Model;
 
class Pembelian extends Model{
    protected $table = 'pembelian';
    protected $allowedFields = ['tanggal','jumlah','id_pangkalan','harga_jual','harga_beli', 'profit'];
}