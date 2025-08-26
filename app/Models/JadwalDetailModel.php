<?php namespace App\Models;
 
use CodeIgniter\Model;
 
class JadwalDetailModel extends Model{
    protected $table = 'jadwal_detail';
    protected $allowedFields = ['id_pangkalan', 'stok', 'id_jadwal', 'keterangan' ];
}