<?php namespace App\Models;
 
use CodeIgniter\Model;
 
class Gaji extends Model{
    protected $table = 'gaji';
    protected $allowedFields = ['potongan','bonus','gaji','id_pegawai','bulan'];
}