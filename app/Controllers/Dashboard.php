<?php namespace App\Controllers;
 
use CodeIgniter\Controller;
use App\Models\UserModel;
use App\Models\Pembelian;
use App\Models\JadwalModel;
use App\Models\Request;
use Irsyadulibad\DataTables\DataTables;

class Dashboard extends Controller
{   
    function __construct(){
        //Start Controller Function
        $this->data['session'] = session();
        $this->user = new UserModel();
        $this->pembelian = new Pembelian();
        $this->jadwal = new JadwalModel();
        $this->reqin = new Request();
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
        $this->data['jadwal'] = $this->tester();
        $this->data['title'] = "Dashboard";
        $this->data['pangkalan'] = $this->user->where('level', 'Pangkalan')->countAllResults();
        $this->data['reqin'] = $this->reqin->countAllResults();
        if(!empty($out['SUM'])){
            $this->data['out'] = $out['SUM'];
        }else{
            $this->data['out'] = '0';
        }
        if(!empty($in['SUM'])){
            $this->data['in'] = 1680 - $in['SUM'];
        }else{
            $this->data['in'] = 1680;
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
            //echo view('dashboard/index', $this->data);
        }elseif(session('level') == 'Admin'){
           //return print_r($this->data['card_pangkalan']);
            echo view('dashboard/dashboard_view', $this->data);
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
        $builder = $db->table('pembelian')->selectSum('jumlah')->like('tanggal', $finder);
        $data = $builder->get()->getResultArray();
        if($data[0]['jumlah'] == NULL){$data[0]['jumlah'] =0;}
        $out .= $data[0]['jumlah'] . ',';
        }

        return $out;
   }

   public function get_supir($val = 0)
   {
    $date = date('Y-m-d');
    $data = DataTables::use('jadwal_detail')
    ->select('jadwal.tanggal as tanggal, jadwal_detail.stok, jadwal_detail.id_pangkalan, jadwal.id_supir, pegawai.nama as supir, users.user_name as nama, users.alamat as alamat')
    ->join('jadwal','jadwal.id = jadwal_detail.id_jadwal', 'left')
    ->join('pegawai','pegawai.id = jadwal.id_supir', 'left')
    ->join('users','users.user_id = jadwal_detail.id_pangkalan', 'left')
    ->where(['tanggal' => $date])
    ->where(['jadwal.id_supir' => $val])
    ->make(TRUE);
    return print_r($data);
   }

   public function tester()
   {
    $date = date('Y-m-d');
    $datajadwal = $this->jadwal->where('tanggal', $date)->find();
    $i = 1;
    $this->data['jadwal'] = '';
    
    if(empty($datajadwal)){
        $this->data['jadwal'] = '<button class="btn btn-primary" style="width:100%;margin-top:2%;">Tidak Ada Jadwal</button>';
    }else{
    foreach($datajadwal as $p){
        if($i==1){
            $type = 'primary';
        }elseif($i==2)
        {
            $type = 'success';
        }else{
            $type = 'info';
        }
        $this->data['jadwal'] .= '<button class="btn btn-'.$type.' btn-jadwal" data-id="'.$p['id_supir'].'" style="width:100%;margin-top:2%;">Jadwal '.$i.'</button>';     
        $i++;
    }   
    }
    return $this->data['jadwal'];
   }

   public function get_diantar()
   {
        $date = date('Y-m-d');
        $data = DataTables::use('jadwal_detail')
        ->select('jadwal.tanggal as tanggal, jadwal_detail.stok, jadwal_detail.keterangan, jadwal_detail.id_pangkalan, jadwal.id_supir, pegawai.nama as supir, users.user_name as nama, users.alamat as alamat')
        ->join('jadwal','jadwal.id = jadwal_detail.id_jadwal', 'left')
        ->join('pegawai','pegawai.id = jadwal.id_supir', 'left')
        ->join('users','users.user_id = jadwal_detail.id_pangkalan', 'left')
        ->where(['tanggal' => $date])
        ->where(['keterangan' => 'Sudah Diantar'])
        ->make(TRUE);
        return print_r($data); 
   }

   public function get_stok()
   {
        $date = Date('Y-m-d');
        $in = $this->pembelian->select('SUM(jumlah) AS SUM')->where('tanggal', $date)->first();
        $stok = 1680 - $in['SUM'];
        return print_r($stok);
   }
}