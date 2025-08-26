<?php namespace App\Models;
 
use CodeIgniter\Model;
 
class PelangganModels extends Model{
    protected $table = 'tbl_pelanggan';
    protected $primaryKey = 'id_pelanggan';
    protected $allowedFields = ['nama', 'kategori', 'alamat', 'id_pangkalan'];
}