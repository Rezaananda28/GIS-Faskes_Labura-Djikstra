<?php

namespace App\Controllers;

use App\Models\FaskesModel;

class Dashboard extends BaseController
{
    public function index()
    {
        if (!session()->get('login')) {
            return redirect()->to('/login');
        }

        $model = new FaskesModel();

        $faskes = $model->findAll();

        // ✅ TAMBAHAN HITUNG BPJS
        $bpjs_yes = $model->where('bpjs', 'Ya')->countAllResults();
        $bpjs_no  = $model->where('bpjs', 'Tidak')->countAllResults();

        $data = [
            'total' => $model->countAll(),
            'rs'    => $model->where('jenis_faskes', 'Rumah Sakit')->countAllResults(),
            'puskesmas' => $model->where('jenis_faskes', 'Puskesmas')->countAllResults(),
            'klinik' => $model->where('jenis_faskes', 'Klinik')->countAllResults(),
            'faskes' => $faskes,

            // ✅ KIRIM KE VIEW
            'bpjs_yes' => $bpjs_yes,
            'bpjs_no'  => $bpjs_no,
        ];

        return view('admin/dashboard', $data);
    }
}
