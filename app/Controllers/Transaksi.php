<?php namespace App\Controllers;
 
use CodeIgniter\Controller;
use Irsyadulibad\DataTables\DataTables;
use \App\Models\Penjualan;
use \App\Models\Request;
use \App\Models\Pembelian;
use \App\Models\PelangganModels;
use \App\Models\UserModel;
use \App\Models\HargaModel;

class Transaksi extends Controller
{   
    function __construct(){
        //Start Controller Function
        $this->data['session'] = session();
        $this->pelanggan = new PelangganModels;
        $this->harga = new HargaModel();
        $this->penjualan = new Penjualan();
        $this->user = new UserModel();
    }
    
    //Tester Function
    public function test()
    {
        $model = $this->pelanggan;
        $data = $model->where('id_pangkalan', session('user_id'))->find();
        return print_r($data);
    }

    public function getcategory($id)
    {
        $data = DataTables::use('tbl_pelanggan')
        ->where(['id_pelanggan' => $id])
        ->make(TRUE);
        return print_r($data);
    }

    public function index()
    {   
        //Function Wajib
        $model = new PelangganModels();
        $data = $model->where('id_pangkalan', session('user_id'))->orderBy('nama', 'ASC')->find();
        $this->data['title'] = "Penjualan";
        $a = '';
        foreach($data as $p){
        $a .= '<option value="'.$p['id_pelanggan'].'">'.$p['nama'].'</option>' ;
        }

        $this->data['pelanggan'] = $a;
        //End Function Wajib
        helper(['form']);
        return view('transaksi/penjualan', $this->data);
    }

    public function index2()
    {
        //Function Wajib    
        $model = new UserModel();
        $data = $model->where('level', 'Pangkalan')->orderBy('user_name', 'ASC')->find();
        $a = '';
        foreach($data as $p){
        $a .= '<option value="'.$p['user_id'].'">'.$p['user_name'].'</option>' ;
        }
        $this->data['pangkalan'] = $a;
        $this->data['title'] = "Pembelian";
        //End Function Wajib
        helper(['form']);
        return view('transaksi/pembelian', $this->data);
    }

    public function json($tanggal)
    {   
        $cekstr = strlen($tanggal);
        if($cekstr == 6){        
            $a = (int)substr($tanggal, -2);
            $b = (int)substr($tanggal, 0, 4);
            $a -= ($a*2);
            $tanggal = $b . "-0" . $a;
        }
        $oldlimit = $tanggal . "-01";
        $newbulan = (int)substr($tanggal, -2);
        $newtahun = (int)substr($tanggal, 0, 4);
        $newlimit = $tanggal . "-31";
        $data = DataTables::use('penjualan')
        ->select('id, keterangan, qty, tanggal, penjualan.id_pangkalan, id_pelanggan, tbl_pelanggan.nama as customer, tbl_pelanggan.kategori as category')
        ->join('tbl_pelanggan','id_pelanggan', 'left')
        ->where(['penjualan.id_pangkalan' => session('user_id')])
        ->where(['penjualan.tanggal > ' => $oldlimit])
        ->where(['penjualan.tanggal < ' => $newlimit])
        ->make(TRUE);
        return print_r($data);
    }

    public function json2($tanggal)
    {
        $cekstr = strlen($tanggal);
        if($cekstr == 6){        
            $a = (int)substr($tanggal, -2);
            $b = (int)substr($tanggal, 0, 4);
            $a -= ($a*2);
            $tanggal = $b . "-0" . $a;
        }
        $oldlimit = $tanggal . "-01";
        $newbulan = (int)substr($tanggal, -2);
        $newtahun = (int)substr($tanggal, 0, 4);
        $newlimit = $tanggal . "-31";
        $data = DataTables::use('pembelian')
        ->select('id, tanggal, jumlah, id_pangkalan, users.user_name as customer, users.alamat as alamat, harga_beli, harga_jual, profit')
        ->join('users','users.user_id = pembelian.id_pangkalan', 'left')
        ->where(['pembelian.tanggal > ' => $oldlimit])
        ->where(['pembelian.tanggal < ' => $newlimit])
        ->make(TRUE);
        return print_r($data);
    }

    public function json3($tanggal)
    {
        $cekstr = strlen($tanggal);
        if($cekstr == 6){        
            $a = (int)substr($tanggal, -2);
            $b = (int)substr($tanggal, 0, 4);
            $a -= ($a*2);
            $tanggal = $b . "-0" . $a;
        }
        $oldlimit = $tanggal . "-01";
        $newbulan = (int)substr($tanggal, -2);
        $newtahun = (int)substr($tanggal, 0, 4);
        $newlimit = $tanggal . "-31";
        $data = DataTables::use('request')
        ->select('id, tanggal, jumlah, id_pangkalan, users.user_name as customer, users.alamat as alamat')
        ->join('users','users.user_id = request.id_pangkalan', 'left')
        ->where(['request.tanggal > ' => $oldlimit])
        ->where(['request.tanggal < ' => $newlimit])
        ->make(TRUE);
        return print_r($data);
    }

    public function json4($tanggal)
    {   
        $cekstr = strlen($tanggal);
        if($cekstr == 6){        
            $a = (int)substr($tanggal, -2);
            $b = (int)substr($tanggal, 0, 4);
            $a -= ($a*2);
            $tanggal = $b . "-0" . $a;
        }
        $oldlimit = $tanggal . "-01";
        $newbulan = (int)substr($tanggal, -2);
        $newtahun = (int)substr($tanggal, 0, 4);
        $newlimit = $tanggal . "-31";
        $data = DataTables::use('request')
        ->select('id, tanggal, jumlah, id_pangkalan, users.user_name as customer, users.alamat as alamat')
        ->join('users','users.user_id = request.id_pangkalan', 'left')
        ->where(['request.id_pangkalan' => session('user_id')])
        ->where(['request.tanggal > ' => $oldlimit])
        ->where(['request.tanggal < ' => $newlimit])
        ->make(TRUE);
        return print_r($data);
    }

    public function json5($tanggal)
    {
        $cekstr = strlen($tanggal);
        if($cekstr == 6){        
            $a = (int)substr($tanggal, -2);
            $b = (int)substr($tanggal, 0, 4);
            $a -= ($a*2);
            $tanggal = $b . "-0" . $a;
        }
        $oldlimit = $tanggal . "-01";
        $newbulan = (int)substr($tanggal, -2);
        $newtahun = (int)substr($tanggal, 0, 4);
        $newlimit = $tanggal . "-31";
        $data = DataTables::use('pembelian')
        ->select('id, tanggal, jumlah, id_pangkalan')
        ->join('users','users.user_id = pembelian.id_pangkalan', 'left')
        ->where(['pembelian.id_pangkalan' => session('user_id')])
        ->where(['pembelian.tanggal > ' => $oldlimit])
        ->where(['pembelian.tanggal < ' => $newlimit])
        ->make(TRUE);
        return print_r($data);
    }

    public function getJSON($tanggal)
    {
        $data = DataTables::use('penjualan')
        ->select('id, keterangan, qty, tanggal, penjualan.id_pangkalan, id_pelanggan, tbl_pelanggan.nama as customer, tbl_pelanggan.kategori as category')
        ->join('tbl_pelanggan','id_pelanggan', 'left')
        ->where(['penjualan.id_pangkalan' => session('user_id')])
        ->where(['penjualan.tanggal >' => $tanggal])
        ->make(TRUE);
        return $data;
    }

    public function getjson_admin($id)
    {
        $data = DataTables::use('pembelian')
        ->select('pembelian.id, jumlah, tanggal, id_pangkalan, users.user_name as nama, users.user_id')
        ->join('users','user_id = id_pangkalan', 'left')
        ->where(['pembelian.id' => $id])
        ->make(TRUE);
        return $data;
    }

    public function getjson_pangkalan($id)
    {
        $data = DataTables::use('penjualan')
        ->select('id, keterangan, qty, tanggal, penjualan.id_pangkalan, id_pelanggan, tbl_pelanggan.nama as customer, tbl_pelanggan.kategori as category')
        ->join('tbl_pelanggan','id_pelanggan', 'left')
        ->where(['penjualan.id_pangkalan' => session('user_id')])
        ->where(['penjualan.id' => $id])
        ->make(TRUE);
        return $data;
    }

    public function getData($id)
    {
        $data = DataTables::use('request')
        ->where(['id' => $id])
        ->make(TRUE);
        return print_r($data);
    }

    public function delete($id){
        $data = new Penjualan();
        $data->delete($id);
        return redirect('penjualan');
    }

    public function hapus($id){
        $data = new Request();
        $data->delete($id);
        return redirect('pembelian');
    }
    
    public function destroy($id){
        $data = new Pembelian();
        $data->delete($id);
        return redirect('pembelian');
    }

    public function tambah()
    {
        //include helper form
        helper(['form']);
        //set rules validation form
        $rules = [
            'tanggal'       => 'required|min_length[3]|max_length[30]',
            'jumlah'        => 'required|min_length[1]|max_length[4]'
        ];
        if($this->validate($rules)){
            $model = new Pembelian();
            $data = [
                'tanggal'        => $this->request->getVar('tanggal'),
                'jumlah'         => $this->request->getVar('jumlah'),
                'id_pangkalan'   => $this->request->getVar('pangkalan'),
            ];
            $model->save($data);
            return redirect()->to('/pembelian');
        }else{
            $data['title'] = "Pembelian";
            $data['session'] = session();
            $data['validation'] = $this->validator;
            echo view('transaksi/pembelian', $data);
        }
    }

    public function save()
    {
        $param = $this->harga->where('status', 'Aktif')->first();
        //include helper form
        helper(['form']);
        //set rules validation form
        $rules = [
            'tanggal'       => 'required|min_length[3]|max_length[30]',
            'jumlah'        => 'required|min_length[1]|max_length[4]'
        ];
        if(session('level') == 'Pangkalan'){
            if($this->validate($rules)){
                $model = new Request();
                $a = $this->request->getVar('jumlah')*$param['harga_jual'];
                $b = $this->request->getVar('jumlah')*$param['harga_beli'];
                $c = $a-$b;
                $data = [
                    'tanggal'        => $this->request->getVar('tanggal'),
                    'jumlah'         => $this->request->getVar('jumlah'),
                    'harga_jual'     => $a,
                    'harga_beli'     => $b,
                    'profit'         => $c,
                    'id_pangkalan'   => session('user_id')

                ];
                $model->save($data);
                return redirect()->to('/pembelian');
            }else{
                $data['title'] = "Pembelian";
                $data['session'] = session();
                $data['validation'] = $this->validator;
                echo view('transaksi/pembelian', $data);
            }
        }else{
            if($this->validate($rules)){
                $model = new Pembelian();
                $c = $this->request->getVar('jumlah')*$param['harga_jual'];
                $d = $this->request->getVar('jumlah')*$param['harga_beli'];
                $e = $c-$d;
                $data = [
                    'tanggal'        => $this->request->getVar('tanggal'),
                    'jumlah'         => $this->request->getVar('jumlah'),
                    'harga_jual'     => $c,
                    'harga_beli'     => $d,
                    'profit'         => $e,
                    'id_pangkalan'   => $this->request->getVar('id_pangkalan'),
                ];
                $id = $this->request->getVar('id_request');
                $model->save($data);
                $a = new Request();
                $a->delete($id);
                return redirect()->to('/pembelian');
            }else{
                $data['title'] = "Pembelian";
                $data['session'] = session();
                $data['validation'] = $this->validator;
                echo view('transaksi/pembelian', $data);
            }
        }
    }

    public function savejual($id=0)
    {
            //include helper form
            helper(['form']);
            //set rules validation form
            $rules = [
                'tanggal'       => 'required|min_length[3]|max_length[30]',
                'jumlah'        => 'required|min_length[1]|max_length[4]',
                'keterangan'        => 'required|max_length[20]'
            ];
            
            if($this->validate($rules)){
                $model = new Penjualan();
                $data = [
                    'tanggal'        => $this->request->getVar('tanggal'),
                    'qty'            => $this->request->getVar('jumlah'),
                    'id_pelanggan'   => $this->request->getVar('pelangganid'),
                    'keterangan'     => $this->request->getVar('keterangan'),
                    'id_pangkalan'   => session('user_id')
                ];
                if($id!=0){ 
                    $data['id'] = $id;
                }
                $model->save($data);
                $default = $this->user->find(session('user_id'));
                $newstok = $default['stok'] - $this->request->getVar('jumlah');

                $data = [
                    'stok'              => $newstok,
                    'user_id'           => session('user_id'),
                ];
                $this->user->save($data);
                return redirect()->to('/penjualan');
            }else{
                $data['title'] = "Penjualan";
                $data['session'] = session();
                $data['validation'] = $this->validator;
                echo view('transaksi/penjualan', $data);
            }
    }

    public function update($val)
    {
        $param = $this->harga->where('status', 'Aktif')->first();
        //include helper form
        helper(['form']);
        //set rules validation form
        $rules = [
            'tanggal'       => 'required|min_length[3]|max_length[30]',
            'jumlah'        => 'required|min_length[1]|max_length[4]'
        ];
        if($this->validate($rules)){
            $model = new Pembelian();
            $a = $this->request->getVar('jumlah')*$param['harga_jual'];
            $b = $this->request->getVar('jumlah')*$param['harga_beli'];
            $c = $a-$b;
            $data = [
                'tanggal'        => $this->request->getVar('tanggal'),
                'jumlah'         => $this->request->getVar('jumlah'),
                'id_pangkalan'   => $this->request->getVar('pangkalan'),
                'harga_jual'     => $a,
                'harga_beli'     => $b,
                'profit'         => $c,
                'id'             => $val,
            ];
            $model->save($data);
            return redirect()->to('/pembelian');
        }else{
            $data['title'] = "Pembelian";
            $data['session'] = session();
            $data['validation'] = $this->validator;
            echo view('transaksi/pembelian', $data);
        }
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
        $this->data['title'] = 'Pembelian Customer Bulan '.$bulan[$newbulan].' Tahun '.$tahun;
        //End Function Wajib
        helper(['form']);
        //return print_r($this->data['tanggal']);
        return view('transaksi/print', $this->data);       
    }

    public function json_keterangan($tanggal)
    {   
        $cekstr = strlen($tanggal);
        if($cekstr = 7){        
            $a = (int)substr($tanggal, -2);
            $b = (int)substr($tanggal, 0, 4);
            $a -= ($a*2);
            $tanggal = $b . "-0" . $a;
        }
        $oldlimit = $tanggal . "-01";
        $newbulan = (int)substr($tanggal, -2);
        $newtahun = (int)substr($tanggal, 0, 4);
        $newlimit = $newtahun . "-" . ($newbulan) . '-31';
        $data = DataTables::use('penjualan')
        ->select('id, keterangan, qty, tanggal, penjualan.id_pangkalan, id_pelanggan, tbl_pelanggan.nama as customer, tbl_pelanggan.kategori as category')
        ->join('tbl_pelanggan','id_pelanggan', 'left')
        ->where(['penjualan.id_pangkalan' => session('user_id')])
        ->where(['penjualan.tanggal > ' => $oldlimit])
        ->where(['penjualan.tanggal < ' => $newlimit])
        ->make(TRUE);
        $masak = $this->penjualan->select('SUM(qty) AS SUM')->where('tanggal >', $oldlimit)->where('tanggal <', $newlimit)->where('keterangan', "Masak")->first();
        $toko = $this->penjualan->select('SUM(qty) AS SUM')->where('tanggal >', $oldlimit)->where('tanggal <', $newlimit)->where('keterangan', "Toko")->first();
        $ukm = $this->penjualan->select('SUM(qty) AS SUM')->where('tanggal >', $oldlimit)->where('tanggal <', $newlimit)->where('keterangan', "UKM")->first();
        if(empty($masak['SUM']))
        {
            $masak['SUM'] = 0;
        }
        if(empty($toko['SUM']))
        {
            $toko['SUM'] = 0;
        }
        if(empty($ukm['SUM']))
        {
            $ukm['SUM'] = 0;
        }
        $total = $masak['SUM'] + $toko['SUM'] +$ukm['SUM'];
        $valueable = array(
            'masak' => $masak['SUM'],
            'toko'  => $toko['SUM'],
            'ukm'   => $ukm['SUM'],
            'total' => $total
        );
        return '{ "data": [ '.json_encode($valueable).' ] }';
    }
}