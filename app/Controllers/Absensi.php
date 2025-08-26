<?php

namespace App\Controllers;
use CodeIgniter\Controller;
use Irsyadulibad\DataTables\DataTables;
use App\Models\PegawaiModel;
use App\Models\AbsensiModel;

class Absensi extends BaseController{

    function __construct(){
        //Start Controller Function
        $this->pegawai = new PegawaiModel();
        $this->absensi = new AbsensiModel();
        $this->data['session'] = session();
        
    }

    public function index()
    {
        //Function Wajib
        $model = new PegawaiModel();
        $data = $model->orderBy('nama', 'ASC')->find();
        $a = '';
        foreach($data as $p){
        $a .= '<option value="'.$p['id'].'">'.ucwords($p['nama']).'</option>' ;
        }
        $this->data['pegawai'] = $a;
        $this->data['title'] = "Absensi";
        //End Function Wajib
        helper(['form']);
        return view('Data/absensi.php', $this->data);
    }

    public function json()
    {
        $data = DataTables::use('absensi')
        ->select('absensi.id as id, tanggal, id_pegawai, pegawai.nama as nama, pegawai.alamat as alamat, pegawai.jabatan as jabatan')
        ->join('pegawai',' pegawai.id = absensi.id_pegawai', 'left')
        ->make(TRUE);
        return print_r($data);
    }

    public function getjson($id)
    {
        $tanggal = date("Y-m");
        $oldlimit = $tanggal . "-01";
        $newlimit = $tanggal . '-31';

        $data = DataTables::use('absensi')
        ->where(['id_pegawai' => $id])
        ->where(['tanggal > ' => $oldlimit])
        ->where(['tanggal < ' => $newlimit])
        ->make(TRUE);
        return print_r($data);
    }

    public function delete($id)
    {
        $this->absensi->delete($id);

        return redirect()->to('/absensi');;
    }

    public function update($id)
    {
        //include helper form
        helper(['form']);
        //set rules validation form
        $rules = [
            'tanggal'       => 'required'
        ];
         
        if($this->validate($rules)){
            
            $this->absensi->update($id, [
                'tanggal' => $this->request->getPost('tanggal'),
                'id_pegawai' => $this->request->getPost('pegawai'),
            ]);
            
            return redirect()->to('/absensi');;
        
        }else{
            $model = new PegawaiModel();
            $triger = $model->orderBy('nama', 'ASC')->find();
            $a = '';
            foreach($triger as $p){
                $a .= '<option value="'.$p['id'].'">'.ucwords($p['nama']).'</option>' ;
            }
            $data['pegawai'] = $a;
            $data['title'] = "Absensi";
            $data['session'] = session();
            $data['validation'] = $this->validator;
            echo view('Data/absensi.php', $data);
        }
    }

    public function save()
    {
        //include helper form
        helper(['form']);
        //set rules validation form
        $rules = [
            'tanggal'       => 'required'
        ];
         
        if($this->validate($rules)){
            $model = new AbsensiModel();
            $data = [
                'tanggal' => $this->request->getPost('tanggal'),
                'id_pegawai' => $this->request->getPost('pegawai'),

            ];
            $model->save($data);
            return redirect()->to('/absensi');
        }else{
            $model = new PegawaiModel();
            $triger = $model->orderBy('nama', 'ASC')->find();
            $a = '';
            foreach($triger as $p){
                $a .= '<option value="'.$p['id'].'">'.ucwords($p['nama']).'</option>' ;
            }
            $data['pegawai'] = $a;
            $data['title'] = "Absensi";
            $data['session'] = session();
            $data['validation'] = $this->validator;
            echo view('Data/absensi.php', $data);
        }
         
    }

    public function print()
    {
        $this->data['title'] = "Data Absensi PT BOY";
        //return print_r($nama);
        return view('data/absensi_print', $this->data);
    }
}
