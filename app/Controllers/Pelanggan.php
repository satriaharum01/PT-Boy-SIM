<?php namespace App\Controllers;
 
use CodeIgniter\Controller;
use Irsyadulibad\DataTables\DataTables;

use App\Models\PelangganModels;

class Pelanggan extends Controller
{   
    
    function __construct(){
        //Start Controller Function
        $this->data['session'] = session();
        $this->pelanggan = new PelangganModels;
        
    }

    public function index()
    {   
        //Function Wajib
        $this->data['title'] = "Pelanggan";
        //End Function Wajib
        helper('url');
        return view('pelanggan/index', $this->data);
    }

    public function save()
    {
        //include helper form
        helper(['form']);
        //set rules validation form
        $rules = [
            'nama'        => 'required|min_length[3]|max_length[30]',
            'alamat'      => 'required|min_length[3]|max_length[50]',
            'kategori'    => 'required|min_length[3]|max_length[25]'
        ];
         
        if($this->validate($rules)){
            $model = new PelangganModels();
            $data = [
                'nama'         => $this->request->getPost('nama'),
                'kategori'     => $this->request->getPost('kategori'),
                'alamat'       => $this->request->getPost('alamat'),
                'id_pangkalan' => $this->request->getPost('pangkalan'),

            ];
            $model->save($data);

            return redirect()->to('/pelanggan');
        }else{
            $data['title'] = "Pelanggan";
            $data['session'] = session();
            $data['validation'] = $this->validator;
            return redirect()->to('/pelanggan');
        }
    }

    public function ajaxDataTables()
    {   $db = db_connect();
        $no = 1;
        //$builder = $db->table('tbl_pelanggan')->select('nama,kategori');
        //$builder = $db->table()->select('nama');
        //->where('id_pangkalan', session('user_id'));
        //return print_r($builder);
        $data =  DataTables::use('tbl_pelanggan')
			->where(['id_pangkalan' => session('user_id')])
			//->hideColumns(['password'])
			->addColumn('action', function($data) {
                return '<a href="/edit/'.$data->id_pangkalan.'">edit</a>';
            })
			->make(true);
        return $data;
            /*
        return DataTable::of($builder)
               ->addNumbering() //it will return data output with numbering on first column
               ->toJson();
        */
    }

    public function update($id)
    {
        //include helper form
        helper(['form']);
        //set rules validation form
        $rules = [
            'nama'        => 'required',
            'alamat'      => 'required',
            'kategori'    => 'required'
        ];
         
        if($this->validate($rules)){
            $model = new PelangganModels();
            $data = [
                'nama'         => $this->request->getVar('nama'),
                'kategori'     => $this->request->getVar('kategori'),
                'alamat'       => $this->request->getVar('alamat'),
                'id_pangkalan' => $this->request->getVar('pangkalan'),
                'id_pelanggan' => $id,
            ];
            
            $model->save($data);

            return redirect()->to('/pelanggan');
        }else{
            $data['title'] = "Pelanggan";
            $data['session'] = session();
            $data['validation'] = $this->validator;
            return redirect()->to('/pelanggan');
        }
    }

    public function getjson($val)
    {
        $data = DataTables::use('tbl_pelanggan')
        ->where(['id_pelanggan' => $val])
        ->make(TRUE);
        return print_r($data);
    }

    public function delete($id)
    {
        $this->pelanggan->delete($id);

        return redirect()->to('/pelanggan');;
    }

    public function cek($val = 'default')
    {
        $finder = $this->pelanggan->where('nama', $val)->where('id_pangkalan', session('user_id'))->first();
        if(!empty($finder)){
            $result = $finder['id_pelanggan'];
        }else{
            $result = 0;
        }
        return print_r($result);
    }
}