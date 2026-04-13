<?php

namespace App\Controllers;

use App\Models\FaskesModel;

class User extends BaseController
{
    public function index()
    {
        $model = new FaskesModel();

        $faskes = $model->findAll();

        // Hitung BPJS
        $bpjs_yes = $model->where('bpjs', 'Ya')->countAllResults();
        $bpjs_no  = $model->where('bpjs', 'Tidak')->countAllResults();

        $data = [
            'total' => $model->countAll(),
            'rs'    => $model->where('jenis_faskes', 'Rumah Sakit')->countAllResults(),
            'puskesmas' => $model->where('jenis_faskes', 'Puskesmas')->countAllResults(),
            'klinik' => $model->where('jenis_faskes', 'Klinik')->countAllResults(),
            'faskes' => $faskes,

            'bpjs_yes' => $bpjs_yes,
            'bpjs_no'  => $bpjs_no,
        ];

        return view('user/index', $data);
    }

    public function peta()
    {
        $model = new \App\Models\FaskesModel();

        $faskes = $model->findAll();

        $data = [
            'faskes' => $faskes,
            'bpjs_yes' => $model->where('bpjs', 'Ya')->countAllResults(),
            'bpjs_no'  => $model->where('bpjs', 'Tidak')->countAllResults(),
        ];

        return view('user/peta_wilayah', $data);
    }

    public function searchFaskes()
    {
        $q = $this->request->getGet('q') ?? '';

        $model = new FaskesModel();
        $faskes = $model->like('nama_faskes', $q)->findAll();

        return $this->response->setJSON($faskes);
    }

    public function faskesTerdekat()
    {
        return view('user/faskes_terdekat');
    }
}
