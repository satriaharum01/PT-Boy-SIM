<?php

namespace App\Controllers;
use CodeIgniter\Controller;
use Irsyadulibad\DataTables\DataTables;
use App\Models\UserModel;
use App\Models\PegawaiModel;
use App\Models\JadwalModel;

class Pangkalan extends BaseController{

    function __construct(){
        //Start Controller Function
        $this->pangkalan = new UserModel();
        $this->pegawai = new PegawaiModel();
        $this->jadwal = new JadwalModel();
        $this->data['session'] = session();
        
    }

    public function index()
    {
        //Function Wajib
        $this->data['title'] = "Pangkalan";
        //End Function Wajib
        
       $model = new UserModel();
       $data = $model->where('level', 'Pangkalan')->orderBy('user_name', 'ASC')->find();
       $a = '';
       foreach($data as $p){
       $a .= '<option value="'.$p['user_id'].'">'.$p['user_name'].'</option>' ;
       }
       $this->data['pangkalan'] = $a;

       $data = $this->pegawai->where('jabatan', 'supir')->orderBy('id', 'ASC')->find();
       $a = '';
       foreach($data as $p){
       $a .= '<option value="'.$p['id'].'">'.$p['nama'].'</option>' ;
       }
       $this->data['supir'] = $a;
        helper(['form']);
        return view('Data/pangkalan.php', $this->data);
    }

    public function json()
    {
        $data = DataTables::use('users')
        ->where(['level' => 'Pangkalan'])
        ->make(TRUE);
        return print_r($data);
    }

    public function getjson($id)
    {
        $data = DataTables::use('users')
        ->where(['user_id' => $id])
        ->make(TRUE);
        return print_r($data);
    }

    public function delete($id)
    {
        $this->pangkalan->delete($id);

        return redirect()->to('/pangkalan');;
    }

    public function update($id)
    {
        //include helper form
        helper(['form']);
        //set rules validation form
        $rules = [
            'nama'        => 'required|min_length[3]|max_length[30]',
            'email'       => 'required|min_length[6]|max_length[50]|valid_email',
            'password'    => 'required|min_length[6]|max_length[25]',
            'alamat'      => 'required|min_length[3]',
            'noreg'       => 'required|min_length[10]|max_length[25]'
        ];
         
        if($this->validate($rules)){
            
            $this->pangkalan->update($id, [
                'user_name'     => $this->request->getVar('nama'),
                'user_email'    => $this->request->getVar('email'),
                'user_password' => password_hash($this->request->getVar('password'), PASSWORD_DEFAULT),
                'alamat'        => $this->request->getVar('alamat'),
                'no_reg'        => $this->request->getVar('noreg'),
            ]);

            return redirect()->to('/pangkalan');
        
        }else{
            $data['title'] = "Pangkalan";
            $data['session'] = session();
            $data['validation'] = $this->validator;
            return redirect()->to('/pangkalan');
        }
    }

    public function save()
    {
        //include helper form
        helper(['form']);
        //set rules validation form
        $rules = [
            'nama'        => 'required|min_length[3]|max_length[30]',
            'email'       => 'required|min_length[6]|max_length[50]|valid_email|is_unique[users.user_email]',
            'password'    => 'required|min_length[6]|max_length[25]',
            'alamat'      => 'required|min_length[3]',
            'noreg'       => 'required|min_length[3]|max_length[25]'
        ];
         
        if($this->validate($rules)){
            $model = new UserModel();
            $data = [
                'user_name' => $this->request->getPost('nama'),
                'user_email' => $this->request->getPost('email'),
                'user_password' 
                => password_hash($this->request->getVar('password'), PASSWORD_DEFAULT),
                'alamat' => $this->request->getPost('alamat'),
                'no_reg' => $this->request->getPost('noreg'),
                'level' => 'Pangkalan',

            ];
            
            $model->save($data);
            //echo "<script>alert('True')</script>";
            return redirect()->to('/pangkalan');
        }else{
            $data['title'] = "Pangkalan";
            $data['session'] = session();
            $data['validation'] = $this->validator;
            
            //echo "<script>alert('False')</script>";
            return redirect()->to('/pangkalan');
        }
         
    }

    public function tester()
    {
        $run = $this->jadwal->where('id_supir', '3');
        $data = $run->first();
        if (! empty($run->find())){
            return '<script>alert('. print_r($data['id']) . ')</script>';
        }else{
            return '<script>alert("False")</script>';
        }
    }

    public function stok_update($id)
    {
        //include helper form
        helper(['form']);
        //set rules validation form
        $rules = [
            'stok'        => 'required|max_length[30]'
        ];
         
        if($this->validate($rules)){
            
            $this->pangkalan->update($id, [
                'stok'  => $this->request->getVar('stok'),
            ]);

            return redirect()->to('/pangkalan');
        
        }else{
            $data['title'] = "Pangkalan";
            $data['session'] = session();
            $data['validation'] = $this->validator;
            return redirect()->to('/pangkalan');
        }
    }

    public function get_stok($id)
    {
        $in = $this->pangkalan->find($id);
        $stok = $in['stok'];
        return print_r($stok);
    }

    public function print($tanggal)
    {
        $cekstr = strlen($tanggal);
        if($cekstr = 7){        
            $a = (int)substr($tanggal, -2);
            $b = (int)substr($tanggal, 0, 4);
            $a -= ($a*2);
            $tanggal = $b . "-0" . $a;
        }
        $newbulan = (int)substr($tanggal, -2);
        $tahun = (int)substr($tanggal, 0, 4);
        $bulan = array(
            '1' => 'Januari',
            '2' => 'Februari',
            '3' => 'Maret',
            '4' => 'April',
            '5' => 'Mei',
            '6' => 'Juni',
            '7' => 'Juli',
            '8' => 'Agustus',
            '9' => 'September',
            '10' => 'Oktober',
            '11' => 'November',
            '12' => 'Desember',
        );
        $this->data['judulkiri'] = 'Cetak Transaksi';
        $this->data['tanggal'] = $tahun .'-'. $newbulan;
        $this->data['tagtitle'] = $bulan[$newbulan].' '.$tahun;
        $this->data['title'] = 'Penjualan Pangkalann Bulan '.$bulan[$newbulan].' Tahun '.$tahun;
        //End Function Wajib
        helper(['form']);
        //return print_r($this->data['tanggal']);
        return view('transaksi/pangkalan_print', $this->data);       
    }
}
