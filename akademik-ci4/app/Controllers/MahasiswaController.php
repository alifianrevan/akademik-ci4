<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\MahasiswaModel;
use CodeIgniter\HTTP\ResponseInterface;

class MahasiswaController extends BaseController
{
    public function index()
    {
        $model = new MahasiswaModel();
        $data['mahasiswa'] = $model->findAll();

        return view('mahasiswa/index', $data);
    }

    public function edit($id)
    {
        $id    = (int) $id;
        $model = new MahasiswaModel();
        $mahasiswa = $model->find($id);

        if (! $mahasiswa) {
            session()->setFlashdata('error', 'Data mahasiswa tidak ditemukan.');

            return redirect()->to('/mahasiswa');
        }

        return view('mahasiswa/edit', [
            'mahasiswa' => $mahasiswa,
            'errors'    => session()->getFlashdata('errors') ?? [],
        ]);
    }

    public function update($id)
    {
        $id    = (int) $id;
        $model = new MahasiswaModel();
        $mahasiswa = $model->find($id);

        if (! $mahasiswa) {
            session()->setFlashdata('error', 'Data mahasiswa tidak ditemukan.');

            return redirect()->to('/mahasiswa');
        }

        $rules = [
            'nim' => [
                'rules'  => "required|max_length[20]|is_unique[mahasiswa.nim,id,{$id}]",
                'errors' => [
                    'required'   => 'NIM wajib diisi.',
                    'max_length' => 'NIM maksimal 20 karakter.',
                    'is_unique'  => 'NIM sudah digunakan oleh mahasiswa lain.',
                ],
            ],
            'nama' => [
                'rules'  => 'required|max_length[100]',
                'errors' => [
                    'required'   => 'Nama wajib diisi.',
                    'max_length' => 'Nama maksimal 100 karakter.',
                ],
            ],
            'prodi' => [
                'rules'  => 'required|max_length[100]',
                'errors' => [
                    'required'   => 'Prodi wajib diisi.',
                    'max_length' => 'Prodi maksimal 100 karakter.',
                ],
            ],
            'ipk' => [
                'rules'  => 'required|decimal|greater_than_equal_to[0]|less_than_equal_to[4]',
                'errors' => [
                    'required'              => 'IPK wajib diisi.',
                    'decimal'               => 'IPK harus berupa angka yang valid.',
                    'greater_than_equal_to' => 'IPK minimal 0.00.',
                    'less_than_equal_to'    => 'IPK maksimal 4.00.',
                ],
            ],
        ];

        if (! $this->validate($rules)) {
            return redirect()
                ->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $model->update($id, [
            'nim'   => trim((string) $this->request->getPost('nim')),
            'nama'  => trim((string) $this->request->getPost('nama')),
            'prodi' => trim((string) $this->request->getPost('prodi')),
            'ipk'   => $this->request->getPost('ipk'),
        ]);

        session()->setFlashdata('success', 'Data mahasiswa berhasil diperbarui.');

        return redirect()->to('/mahasiswa');
    }

    public function delete($id)
    {
        $id    = (int) $id;
        $model = new MahasiswaModel();
        $mahasiswa = $model->find($id);

        if (! $mahasiswa) {
            session()->setFlashdata('error', 'Data mahasiswa tidak ditemukan.');

            return redirect()->to('/mahasiswa');
        }

        $model->delete($id);
        session()->setFlashdata('success', 'Data mahasiswa "' . $mahasiswa['nama'] . '" berhasil dihapus.');

        return redirect()->to('/mahasiswa');
    }
}
