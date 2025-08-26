<?php namespace App\Controllers;
 
use CodeIgniter\Controller;
use App\Models\UserModel;
use App\Models\Pembelian;
use App\Models\JadwalModel;
use App\Models\Request;
use App\Models\HargaModel;
use Irsyadulibad\DataTables\DataTables;

class Owner extends Controller
{   
    function __construct(){
        //Start Controller Function
        $this->data['session'] = session();
        $this->user = new UserModel();
        $this->pembelian = new Pembelian();
        $this->jadwal = new JadwalModel();
        $this->reqin = new Request();
        $this->harga = new HargaModel();
    }

    public function index()
    {   
        $limit = 1000;
        $cal = $limit / 100;
        $date = Date('Y-m-d');
        $out = $this->pembelian->select('SUM(jumlah) AS SUM')->where('tanggal', $date)->first();
        $in = $this->pembelian->select('SUM(jumlah) AS SUM')->where('tanggal', $date)->first();
        $graph = $this->graph_area();
        //Function Wajib
     
        $this->data['title'] = "Dashboard";
        $this->data['pangkalan'] = $this->user->where('level', 'Pangkalan')->countAllResults();
        $this->data['reqin'] = $this->reqin->countAllResults();
        if(!empty($out['SUM'])){
            $this->data['out'] = $out['SUM'];
        }else{
            $this->data['out'] = '0';
        }
        if(!empty($in['SUM'])){
            $this->data['in'] = $in['SUM'];
        }else{
            $this->data['in'] = '0';
        }

        
        $this->data['graph_area'] = $graph;

        $pangkalanfinder = $this->user->where('level', 'Pangkalan')->find();
        $this->data['card_pangkalan'] = '';
        foreach($pangkalanfinder as $f){
            if( $f['stok'] < 250)
            { $stat = 'success';}
            else if ($f['stok'] < 500){$stat = 'info';}
            else if ($f['stok'] < 750){$stat = 'warning';}
            else{$stat = 'danger';};
            $this->data['card_pangkalan'] .= '<h4 class="small font-weight-bold">'.$f['user_name'].' <span
            class="float-right">'.$f['stok'] / $cal .'%</span></h4>
            <div class="progress mb-4">
            <div class="progress-bar bg-'.$stat.'" role="progressbar" style="width: '.$f['stok'] / $cal.'%"
            aria-valuenow="'.$f['stok'] / $cal.'" aria-valuemin="0" aria-valuemax="'.$limit.'">'.$f['stok'].' / '.$limit.'</div>
            </div>';
            
        };


        //End Function Wajib
        if(session('level') == 'Pangkalan'){
            return redirect()->to('pelanggan');
        }elseif(session('level') == 'Admin'){
            return redirect()->to('dashboard');
        }else{
            echo view('owner/dashboard', $this->data);
        }
    }

    public function get_jumlah($start = 0, $end = 0)
    {
        if(empty($start)){
        $start = Date('Y-m').'-00';
        $end = Date('Y-m').'-31';
        }
        $finder = $this->pembelian->where('tanggal >=', $start)->where('tanggal <=', $end)->findcolumn('jumlah');
        $data = '[';
        foreach ($finder as $f){
            $data .= $f.',';
        }
        $data .= ']';
        return $data;
    }

   public function graph_area()
   {
        $db = db_connect();
        $out = '';
        $date = date('Y-');
        for($i=1; $i <=12 ; $i++){
        if($i < 10){
            $finder = $date.'0'.$i;
        }else{$finder = $date.$i;}
        $builder = $db->table('pembelian')->selectSum('profit')->like('tanggal', $finder);
        $data = $builder->get()->getResultArray();
        if($data[0]['profit'] == NULL){$data[0]['profit'] =0;}
        $out .= $data[0]['profit'] . ',';
        }

        return $out;
   }

   public function harga()
   {
        $this->data['title'] = "Harga Jual / Beli";
        echo view('owner/harga_view', $this->data);
   }

   public function table_harga()
   {
        $data = DataTables::use('harga')
        ->make(TRUE);
        return print_r($data);
   }

   public function transaksi()
   {
     //Function Wajib    
     $model = new UserModel();
     $this->data['title'] = "Transaksi";
     //End Function Wajib
     helper(['form']);
     return view('owner/transaksi', $this->data);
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
        $db = db_connect();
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
        $data = $db->table('pembelian')
        ->where(['tanggal > ' => $oldlimit])
        ->where(['tanggal < ' => $newlimit])
        ->get()->getResult();

        $totaljual = 0;
        $totalbeli = 0;
        $totalprofit = 0;
        $result = array();
        foreach($data as $p)
        {
            $totaljual = $totaljual+ $p->harga_jual;
            $totalbeli = $totalbeli+ $p->harga_beli;
            $totalprofit = $totalprofit+ $p->profit;        
        }
        
        $result['jual'] = $totaljual;
        $result['beli'] = $totalbeli;
        $result['profit'] = $totalprofit;

        return json_encode($result);
    }

    public function get_harga($val)
    {
        $data = DataTables::use('harga')
        ->where(['id' => $val])
        ->make(TRUE);
        return print_r($data);
    }

    public function save()
    {
        $param = $this->harga->where('status', 'Aktif')->first();
        //include helper form
        helper(['form']);
        //set rules validation form
        $rules = [
            'harga_jual'       => 'required|min_length[3]|max_length[10]',
            'harga_beli'       => 'required|min_length[1]|max_length[10]'
        ];

            if($this->validate($rules)){
                $model = new HargaModel();
                if($this->request->getVar('id_request') >=1)
                {
                    $data = [
                        'harga_jual'     => $this->request->getVar('harga_jual'),
                        'harga_beli'     => $this->request->getVar('harga_beli'),
                        'id'             => $this->request->getVar('id_request'),
                    ];
                }else{
                    $data = [
                        'harga_jual'     => $this->request->getVar('harga_jual'),
                        'harga_beli'     => $this->request->getVar('harga_beli'),
                    ];
                }
                $model->save($data);
                return redirect()->to('/owner/harga');
            }else{
                $data['title'] = "Harga Jual / Beli";
                $data['session'] = session();
                $data['validation'] = $this->validator;
                echo view('/owner/harga', $data);
            }
        
    }

    public function harga_stat($val)
    {
        $param  = $this->harga->where('status', 'Aktif')->first();
        $data = [
            'status' => 'Tidak Aktif',
            'id'     => $param['id'],
        ];
        $this->harga->save($data);
        $param2 = $this->harga->where('id',$val)->first();
        $data = [
            'status' => 'Aktif',
            'id'     => $param2['id'],
        ];
        $this->harga->save($data);

        return redirect()->to('/owner/harga');;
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
        $this->data['title'] = 'Transaksi Bulan '.$bulan[$newbulan].' Tahun '.$tahun;
        //End Function Wajib
        helper(['form']);
        //return print_r($this->data['tanggal']);
        return view('owner/print', $this->data);      
    }
}