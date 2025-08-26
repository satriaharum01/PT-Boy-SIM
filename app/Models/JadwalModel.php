<?php namespace App\Models;
 
use CodeIgniter\Model;
 
class JadwalModel extends Model{
    protected $table = 'jadwal';
    protected $allowedFields = ['tanggal', 'id_supir' ];
}