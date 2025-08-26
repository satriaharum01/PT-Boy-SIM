<?php namespace App\Models;
 
use CodeIgniter\Model;
 
class Request extends Model{
    protected $table = 'request';
    protected $allowedFields = ['tanggal','jumlah','id_pangkalan'];
}