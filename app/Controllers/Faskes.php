<?php

namespace App\Controllers;

use App\Models\FaskesModel;

class Faskes extends BaseController
{
    // ================= TAMPIL DATA =================
    public function index()
    {
        $model = new FaskesModel();

        $data = [
            'faskes' => $model->paginate(10),
            'pager'  => $model->pager
        ];

        return view('admin/faskes', $data);
    }


    // ================= TAMBAH DATA =================
    public function simpan()
    {
        $model = new FaskesModel();

        $model->insert([
            'nama_faskes' => $this->request->getPost('nama'),
            'jenis_faskes' => $this->request->getPost('jenis'),
            'bpjs'        => $this->request->getPost('bpjs'),
            'alamat'      => $this->request->getPost('alamat'),
            'latitude'    => $this->request->getPost('lat'),
            'longitude'   => $this->request->getPost('lng'),
            'created_at'  => date('Y-m-d H:i:s')
        ]);

        return redirect()->to('/faskes');
    }


    // ================= UPDATE DATA (EDIT) =================
    public function update($id)
    {
        $model = new FaskesModel();

        $model->update($id, [
            'nama_faskes' => $this->request->getPost('nama'),
            'jenis_faskes' => $this->request->getPost('jenis'),
            'bpjs'        => $this->request->getPost('bpjs'),
            'alamat'      => $this->request->getPost('alamat'),
            'latitude'    => $this->request->getPost('lat'),
            'longitude'   => $this->request->getPost('lng'),
        ]);

        return redirect()->to('/faskes');
    }


    // ================= HAPUS =================
    public function delete($id)
    {
        $model = new FaskesModel();
        $model->delete($id);

        return redirect()->to('/faskes');
    }
}
