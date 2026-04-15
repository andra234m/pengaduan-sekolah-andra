<?php

namespace App\Controllers;

use App\Models\AntrianModel;
use App\Models\LokasiModel;
use App\Models\LoketModel;
use App\Models\UserModel;

class Admin extends BaseController
{
    protected $antrianModel;
    protected $lokasiModel;
    protected $loketModel;
    protected $userModel;

    public function __construct()
    {
        $this->antrianModel = new AntrianModel();
        $this->lokasiModel = new LokasiModel();
        $this->loketModel = new LoketModel();
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Dashboard Admin',
            'statistik' => $this->antrianModel->getStatistikHariIni(),
            'lokasi' => $this->lokasiModel->findAll(),
            'loket' => $this->loketModel->getWithLokasi(),
            'users' => $this->userModel->findAll(),
        ];
        return view('admin/dashboard', $data);
    }

    // CRUD Lokasi
    public function lokasi()
    {
        $data = [
            'title' => 'Manajemen Lokasi',
            'lokasi' => $this->lokasiModel->findAll(),
        ];
        return view('admin/lokasi', $data);
    }

    public function lokasiSimpan()
    {
        $data = [
            'nama' => $this->request->getPost('nama'),
            'alamat' => $this->request->getPost('alamat'),
            'jam_buka' => $this->request->getPost('jam_buka'),
            'jam_tutup' => $this->request->getPost('jam_tutup'),
            'status' => $this->request->getPost('status') ?? 'aktif',
        ];

        $id = $this->request->getPost('id');
        if ($id) {
            $this->lokasiModel->update($id, $data);
        } else {
            $this->lokasiModel->insert($data);
        }

        return redirect()->to('/admin/lokasi')->with('success', 'Data lokasi berhasil disimpan');
    }

    public function lokasiHapus($id)
    {
        $this->lokasiModel->delete($id);
        return redirect()->to('/admin/lokasi')->with('success', 'Data lokasi berhasil dihapus');
    }

    // CRUD Loket
    public function loket()
    {
        $data = [
            'title' => 'Manajemen Loket',
            'loket' => $this->loketModel->getWithLokasi(),
            'lokasi' => $this->lokasiModel->findAll(),
            'petugas' => $this->userModel->getPetugas(),
        ];
        return view('admin/loket', $data);
    }

    public function loketSimpan()
    {
        $data = [
            'lokasi_id' => $this->request->getPost('lokasi_id'),
            'nomor_loket' => $this->request->getPost('nomor_loket'),
            'jenis_layanan' => $this->request->getPost('jenis_layanan'),
            'status' => $this->request->getPost('status') ?? 'aktif',
        ];

        $id = $this->request->getPost('id');
        if ($id) {
            $this->loketModel->update($id, $data);
        } else {
            $this->loketModel->insert($data);
        }

        return redirect()->to('/admin/loket')->with('success', 'Data loket berhasil disimpan');
    }

    public function loketHapus($id)
    {
        $this->loketModel->delete($id);
        return redirect()->to('/admin/loket')->with('success', 'Data loket berhasil dihapus');
    }

    // CRUD Users
    public function users()
    {
        $data = [
            'title' => 'Manajemen User',
            'users' => $this->userModel->findAll(),
        ];
        return view('admin/users', $data);
    }

    public function userSimpan()
    {
        $data = [
            'nama' => $this->request->getPost('nama'),
            'email' => $this->request->getPost('email'),
            'role' => $this->request->getPost('role'),
        ];

        $password = $this->request->getPost('password');
        if ($password) {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $id = $this->request->getPost('id');
        if ($id) {
            $this->userModel->update($id, $data);
        } else {
            $this->userModel->insert($data);
        }

        return redirect()->to('/admin/users')->with('success', 'Data user berhasil disimpan');
    }

    public function userHapus($id)
    {
        $this->userModel->delete($id);
        return redirect()->to('/admin/users')->with('success', 'Data user berhasil dihapus');
    }

    // Laporan
    public function laporan()
    {
        $tanggal = $this->request->getGet('tanggal') ?? date('Y-m-d');
        $lokasi_id = $this->request->getGet('lokasi_id');

        $query = $this->antrianModel->where('DATE(waktu_ambil)', $tanggal);
        if ($lokasi_id) {
            $query->where('lokasi_id', $lokasi_id);
        }

        $data = [
            'title' => 'Laporan Antrian',
            'antrian' => $query->findAll(),
            'lokasi' => $this->lokasiModel->findAll(),
            'tanggal' => $tanggal,
            'lokasi_id' => $lokasi_id,
        ];
        return view('admin/laporan', $data);
    }

    // Reset Antrian Harian
    public function resetAntrian()
    {
        $this->antrianModel->where('DATE(waktu_ambil)', date('Y-m-d'))->delete();
        return redirect()->to('/admin')->with('success', 'Antrian hari ini berhasil direset');
    }
}
