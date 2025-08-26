<?php

namespace App\Controllers;
use CodeIgniter\Controller;
use Irsyadulibad\DataTables\DataTables;
use App\Models\PegawaiModel;
use App\Models\Gaji;

class Pegawai extends BaseController{

    function __construct(){
        //Start Controller Function
        $this->pegawai = new PegawaiModel();
        $this->gaji = new Gaji();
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
        $this->data['title'] = "Pegawai";
        //End Function Wajib
        helper(['form']);
        return view('Data/pegawai.php', $this->data);
    }

    public function json()
    {
        $data = DataTables::use('pegawai')
        ->make(TRUE);
        return print_r($data);
    }

    public function getjson($id)
    {
        $data = DataTables::use('pegawai')
        ->where(['id' => $id])
        ->make(TRUE);
        return print_r($data);
    }

    public function delete($id)
    {
        $this->pegawai->delete($id);

        return redirect()->to('/pegawai');;
    }

    public function update($id)
    {
        //include helper form
        helper(['form']);
        //set rules validation form
        $rules = [
            'nama'          => 'required|min_length[3]|max_length[30]',
            'alamat'        => 'required|min_length[6]|max_length[250]',
            'jabatan'       => 'required|min_length[3]|max_length[25]',
            'tgllahir'      => 'required'
        ];
         
        if($this->validate($rules)){
            
            $this->pegawai->update($id, [
                'nama' => $this->request->getPost('nama'),
                'alamat' => $this->request->getPost('alamat'),
                'jabatan' => $this->request->getPost('jabatan'),
                'tanggal_lahir' => $this->request->getPost('tgllahir'),
            ]);

            return redirect()->to('/pegawai');;
        
        }else{
            $model = new PegawaiModel();
            $triger = $model->orderBy('nama', 'ASC')->find();
            $a = '';
            foreach($triger as $p){
                $a .= '<option value="'.$p['id'].'">'.ucwords($p['nama']).'</option>' ;
            }
            $data['pegawai'] = $a;
            $data['title'] = "Pegawai";
            $data['session'] = session();
            $data['validation'] = $this->validator;
            echo view('Data/pegawai.php', $data);
        }
    }

    public function save()
    {
        //include helper form
        helper(['form']);
        //set rules validation form
        $rules = [
            'nama'          => 'required|min_length[3]|max_length[30]',
            'alamat'        => 'required|min_length[6]|max_length[250]',
            'jabatan'       => 'required|min_length[3]|max_length[25]',
            'tgllahir'      => 'required'
        ];
         
        if($this->validate($rules)){
            $model = new PegawaiModel();
            $data = [
                'nama'           => $this->request->getVar('nama'),
                'alamat'         => $this->request->getVar('alamat'),
                'jabatan'        => $this->request->getVar('jabatan'),
                'tanggal_lahir'  => $this->request->getVar('tgllahir')

            ];
            $model->save($data);
            return redirect()->to('/pegawai');
        }else{
            $model = new PegawaiModel();
            $triger = $model->orderBy('nama', 'ASC')->find();
            $a = '';
            foreach($triger as $p){
                $a .= '<option value="'.$p['id'].'">'.ucwords($p['nama']).'</option>' ;
            }
            $data['pegawai'] = $a;
            $data['title'] = "Pegawai";
            $data['session'] = session();
            $data['validation'] = $this->validator;
            echo view('Data/pegawai.php', $data);
        }
         
    }

    public function print()
    {
        $this->data['title'] = "Data Pegawai PT BOY";
        //return print_r($nama);
        return view('data/pegawai_print', $this->data);
    }

    public function cetak_gaji($id)
    {
        $this->data['pegawai'] = $this->pegawai->where('id',$id)->first();
        $this->data['gaji'] = $this->gaji->orderby('id', 'DESC')->where('bulan',date('m'))->first();
        $this->data['title'] = "SLIP GAJI";
        //return print_r($this->data['gaji']);
        return view('data/slip', $this->data);
    }

    public function gaji($id)
    {
        //include helper form
        helper(['form']);
        //set rules validation form
        $rules = [
            'total' => 'required',
        ];
        
        if($this->validate($rules)){
            
            $this->pegawai->update($id, [
                'gaji' => $this->request->getPost('total')
            ]);
            $bulan = date('m');
            $data =[
                'gaji'       => $this->request->getVar('gaji_f'),
                'potongan'   => $this->request->getVar('potongan_f'),
                'bonus'      => $this->request->getVar('bonus_f'),
                'id_pegawai' => $this->request->getVar('pegawai'),
                'bulan'      => $bulan
            ];
            $this->gaji->save($data);
            return redirect()->to('/pegawai');;

        }else{
            $model = new PegawaiModel();
            $triger = $model->orderBy('nama', 'ASC')->find();
            $a = '';
            foreach($triger as $p){
                $a .= '<option value="'.$p['id'].'">'.ucwords($p['nama']).'</option>' ;
            }
            $data['pegawai'] = $a;
            $data['title'] = "Pegawai";
            $data['session'] = session();
            $data['validation'] = $this->validator;
            echo view('Data/pegawai.php', $data);
        }
    }
}
