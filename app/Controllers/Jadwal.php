<?php

namespace App\Controllers;
use Irsyadulibad\DataTables\DataTables;
use App\Models\JadwalModel;
use App\Models\UserModel;
use App\Models\PegawaiModel;
use App\Models\JadwalDetailModel;


class Jadwal extends BaseController
{
    function __construct(){
        //Start Controller Function
        $this->jadwal = new JadwalModel();
        $this->detail = new JadwalDetailModel();
        $this->pegawai = new PegawaiModel();
        $this->user = new UserModel;
        $this->data['session'] = session();
        
    }

    public function index()
    {
        if(session('level') == "Pangkalan"){
            return redirect()->to('jadwal/pangkalan');
        }
       //Function Wajib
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
       
       $this->data['title'] = "Jadwal";
       //End Function Wajib       
       helper('url');
       return view('data/jadwal', $this->data);
    }

    public function pangkalan()
    {
       //Function Wajib
       $this->data['title'] = "Jadwal";
       //End Function Wajib       
       helper('url');
       return view('data/jadwalpangkalan', $this->data);

    }

    public function json()
    {
        if( session('level') == 'Admin')
        {
            $data = DataTables::use('jadwal_detail')
            ->select('jadwal_detail.id as id , jadwal.tanggal as tanggal, jadwal_detail.keterangan, jadwal_detail.stok, jadwal_detail.id_pangkalan, jadwal.id_supir, users.user_name as nama, users.alamat as alamat')
            ->join('jadwal','jadwal.id = jadwal_detail.id_jadwal', 'left')
            ->join('users','users.user_id = jadwal_detail.id_pangkalan', 'left')
            ->make(TRUE);
            return print_r($data);
        }else{
            $data = DataTables::use('jadwal')
            ->select('jadwal.tanggal as tanggal, jadwal_detail.keterangan, jadwal_detail.stok, jadwal_detail.id_pangkalan, jadwal.id_supir, users.user_name as nama, users.alamat as alamat')
            ->join('jadwal','jadwal.id = jadwal_detail.id_jadwal', 'left')
            ->join('users','users.user_id = jadwal_detail.id_pangkalan', 'left')
            ->where(['jadwal_detail.id_pangkalan' => session('user_id')])
            ->make(TRUE);
            return print_r($data);
        }
    }

    
    public function tester()
    {
        //Function Wajib
       $this->data['title'] = "Jadwal";
       //End Function Wajib       
       helper('url');
       return view('data/jadwal', $this->data);   
    }

    public function get_supir()
    {
        $data = DataTables::use('pegawai')
        ->where(['jabatan' => 'Supir'])
        ->make(TRUE);
        return print_r($data);
    }

    public function json_main()
    {
        $date = date('Y-m-d');
        $data = DataTables::use('jadwal')
        ->select('jadwal.id, id_supir, pegawai.nama as nama, tanggal')
        ->join('pegawai','pegawai.id = jadwal.id_supir', 'left')
        ->where(['tanggal' => $date])
        ->addColumn('jumlah', function($data) {
            $date = date('Y-m-d');
            $db      = \Config\Database::connect();
            $builder = $db->table('jadwal_detail');
            $builder->selectSum('stok', 'max');
            $builder->where('id_jadwal', $data->id);
            return $builder->get()->getRow('max');
        })
        ->make(TRUE);
        return print_r($data);                
    }

    public function json_history()
    {
        $identity = session('user_id');
        $data = DataTables::use('jadwal')
        ->select('jadwal.id, id_supir, jadwal.tanggal as tanggal, jadwal_detail.stok as stok, jadwal_detail.keterangan as keterangan')
        ->join('jadwal_detail','jadwal_detail.id_jadwal = jadwal.id', 'left')
        ->where(['jadwal_detail.id_pangkalan' => $identity])
        ->where(['jadwal_detail.keterangan' => "Sudah Diantar"])
        ->make(TRUE);
        return print_r($data);           
    }

    public function json_pangkalan()
    {
        $identity = session('user_id');
        $data = DataTables::use('jadwal')
        ->select('jadwal_detail.id, jadwal.id, jadwal.id_supir, , jadwal_detail.stok as stok, pegawai.nama as nama, tanggal')
        ->join('pegawai','pegawai.id = jadwal.id_supir', 'left')
        ->join('jadwal_detail','jadwal_detail.id_jadwal = jadwal.id', 'left')
        ->where(['jadwal_detail.keterangan' => "Belum Diantar"])
        ->where(['jadwal_detail.id_pangkalan' => $identity])
        ->make(TRUE);
        return print_r($data);                
            
    }

    public function save()
    {
            //include helper form
            helper(['form']);
           //set rules validation form
            $rules = [
               'tanggal'       => 'required|min_length[3]|max_length[30]',
               'jumlah'       => 'required',
               'pangkalan'    => 'required',
               'supir'      => 'required'
              ];
            
            $model = new JadwalModel();
            
            $var1 = $this->request->getPost('tanggal');
            $var2 = $this->request->getPost('supir');
            $run = $model->where(['id_supir' => $var2, 'tanggal' => $var1])->findColumn('id');
            if (!empty($run)){
                $idjadwal = $run[0];
                $data = [
                        'stok'         => $this->request->getPost('jumlah'),
                        'id_pangkalan' => $this->request->getPost('pangkalan'),
                        'id_jadwal'    => $idjadwal,
                        ];
            
                $this->detail->save($data);
                
                //echo '<script>alert('.print_r($run).')</script>';
                return redirect()->to('/jadwal');
                
            }else{
                
                $data = [
                    'tanggal'  => $this->request->getPost('tanggal'),
                    'id_supir' => $this->request->getPost('supir'),
                    ];
                
                $model->save($data);
                $get = $model->where(['id_supir' => $var2, 'tanggal' => $var1])->findColumn('id');
                $idjadwal = $get[0];
                
                $data = [
                        'stok'         => $this->request->getPost('jumlah'),
                        'id_pangkalan' => $this->request->getPost('pangkalan'),
                        'id_jadwal'    => $idjadwal,
                        ];
                
                $this->detail->save($data);
                //'<script>alert('.print_r($data).')</script>';
                return redirect()->to('/jadwal');
            
            }        
    }

    public function update($id)
    {
        $rules = [
            'tanggal'       => 'required|min_length[3]|max_length[30]',
            'jumlah'       => 'required',
            'pangkalan'    => 'required',
            'supir'      => 'required'
           ];

        $data = [
            'stok'         => $this->request->getPost('jumlah'),
            'id_pangkalan' => $this->request->getPost('pangkalan'),
            'id_jadwal'    => $idjadwal,
            'id'           => $id,
        ];
    
        $this->detail->save($data);
        //'<script>alert('.print_r($data).')</script>';
        return redirect()->to('/jadwal');

    }

    public function getjson($id)
    {
        $data = DataTables::use('jadwal_detail')
        ->select(' jadwal.id, jadwal_detail.id_jadwal, jadwal.tanggal as tanggal, jadwal_detail.id_pangkalan as pangkalan, jadwal_detail.stok as jumlah, jadwal.id_supir as supir')
        ->join('jadwal', 'jadwal.id = jadwal_detail.id_jadwal', 'left')
        ->where(['jadwal_detail.id' => $id])
        ->make(TRUE);
        return print_r($data);
    }

    public function delete($id)
    {
        $finder = $this->detail->where('id', $id)->findcolumn('id_jadwal');
        $counter = $this->detail->where('id_jadwal', $finder)->countAllResults();
        
        if($counter==1){
            $this->detail->delete($id);
            $this->jadwal->delete($finder);
        }else{
            $this->detail->delete($id);
        }
        
        //return print_r($counter);
        return redirect()->to('/jadwal');
    }

    public function print($id)
    {
        if($id){
        $supir = $this->jadwal->where('id', $id)->findColumn('id_supir');
        $tanggal = $this->jadwal->where('id', $id)->findColumn('tanggal');
        $this->data['tanggal'] = $tanggal[0];
        $this->data['supir'] = $supir[0];
        $nama = $this->pegawai->where('id', $supir[0])->findColumn('nama');
        $this->data['namasupir'] = $nama[0];
        $this->data['title'] = "Cetak Jadwal Pengantaran ".$nama[0];
        //return print_r($nama);
         return view('data/jadwal_print', $this->data);
        }else{
            return redirect()->to('/jadwal');
        }
    }

    public function approve($val)
    {
        $data = [
            'keterangan'   => 'Sudah Diantar',
            'id'           => $val,
        ];
    
        $this->detail->save($data);
        $triger = $this->detail->find($val);
        $default = $this->user->find($triger['id_pangkalan']);
        $newstok = $default['stok'] + $triger['stok'];

        $data = [
            'stok'   => $newstok,
            'user_id'           => $triger['id_pangkalan'],
        ];
        $this->user->save($data);
        //return print_r($default);
        return redirect()->to('/jadwal');
    }

    public function json_print($id)
    {
        $date = date('Y-m-d');
        $data = DataTables::use('jadwal_detail')
            ->select('jadwal_detail.id as id , jadwal.tanggal as tanggal, jadwal_detail.keterangan, jadwal_detail.stok, jadwal_detail.id_pangkalan, jadwal.id_supir, users.user_name as nama, users.alamat as alamat')
            ->join('jadwal','jadwal.id = jadwal_detail.id_jadwal', 'left')
            ->join('users','users.user_id = jadwal_detail.id_pangkalan', 'left')
            ->where(['tanggal' => $date])
            ->where(['id_supir' => $id])
            ->make(TRUE);
            return print_r($data);
    }

    
}
