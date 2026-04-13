<?php

namespace App\Controllers;

use App\Models\AdminModel;

class Admin extends BaseController
{
    public function index()
    {
        $model = new AdminModel();

        $data['admins'] = $model->findAll();

        return view('admin/admin', $data);
    }

    public function simpan()
    {
        $model = new AdminModel();

        $model->save([
            'username' => $this->request->getPost('username'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT)
        ]);

        return redirect()->to('/admin');
    }


    public function update()
    {
        $model = new AdminModel();

        $id = $this->request->getPost('id');

        $data = [
            'username' => $this->request->getPost('username'),
        ];

        // hanya update password jika diisi
        if ($this->request->getPost('password')) {
            $data['password'] = password_hash(
                $this->request->getPost('password'),
                PASSWORD_DEFAULT
            );
        }

        $model->update($id, $data);

        return redirect()->to('/admin');
    }

    public function delete($id)
    {
        $model = new AdminModel();
        $model->delete($id);

        return redirect()->to('/admin');
    }
}
