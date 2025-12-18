<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;

class TaskController extends ResourceController
{
    protected $modelName = 'App\Models\TaskModel';
    protected $format    = 'json';

    // Fungsi untuk menambah data (POST)
    public function create()
    {
        $data = [
            'judul'     => $this->request->getVar('judul'),
            'deskripsi' => $this->request->getVar('deskripsi'),
            'status'    => 'pending'
        ];

        if ($this->model->insert($data)) {
            return $this->respondCreated(['message' => 'Tugas berhasil dibuat!']);
        }

        return $this->fail('Gagal menyimpan data');
    }

    // Fungsi untuk update data (PUT /tasks/1)
    public function update($id = null)
    {
        $data = $this->request->getRawInput(); // Mengambil data dari PUT request

        if ($this->model->update($id, $data)) {
            return $this->respond(['message' => 'Tugas berhasil diperbarui!']);
        }

        return $this->fail('Gagal memperbarui tugas.');
    }

    // Fungsi untuk delete (DELETE /tasks/1)
    public function delete($id = null)
    {

        if ($this->model->find($id)) {
            $this->model->delete($id);
            return $this->respondDeleted(['message' => 'Tugas berhasil dihapus!']);
        }

        return $this->failNotFound('Data tidak ditemukan.');
    }

    public function index()
    {
        return $this->respond($this->model->findAll());
    }
}