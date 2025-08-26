<?php namespace App\Models;
 
use CodeIgniter\Model;
 
class PegawaiModel extends Model{
    protected $table = 'pegawai';
    protected $allowedFields = ['nama','alamat','jabatan','gaji','tanggal_lahir'];
}