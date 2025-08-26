<?php namespace App\Models;
 
use CodeIgniter\Model;
 
class HargaModel extends Model{
    protected $table = 'harga';
    protected $allowedFields = ['harga_beli','harga_jual', 'status'];
}