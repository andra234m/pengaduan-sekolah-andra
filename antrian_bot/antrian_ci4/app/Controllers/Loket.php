<?php

namespace App\Controllers;

use App\Models\AntrianModel;
use App\Models\LoketModel;
use App\Models\LokasiModel;

class Loket extends BaseController
{
    protected $antrianModel;
    protected $loketModel;
    protected $lokasiModel;

    public function __construct()
    {
        $this->antrianModel = new AntrianModel();
        $this->loketModel = new LoketModel();
        $this->lokasiModel = new LokasiModel();
    }

    public function index()
    {
        $user = $this->getUser();
        $loket = $this->loketModel->getByPetugas($user['id']);

        if (!$loket) {
            return view('loket/pilih_loket', [
                'title' => 'Pilih Loket',
                'loket' => $this->loketModel->getWithLokasi(),
            ]);
        }

        $lokasi = $this->lokasiModel->find($loket['lokasi_id']);
        $antrian_sekarang = $this->antrianModel->where('loket_id', $loket['id'])
            ->whereIn('status', ['dipanggil', 'dilayani'])
            ->where('DATE(waktu_ambil)', date('Y-m-d'))
            ->first();

        $antrian_menunggu = $this->antrianModel->getAntrianMenunggu($loket['lokasi_id'], $loket['jenis_layanan']);

        $data = [
            'title' => 'Panel Loket',
            'loket' => $loket,
            'lokasi' => $lokasi,
            'antrian_sekarang' => $antrian_sekarang,
            'antrian_menunggu' => $antrian_menunggu,
            'statistik' => $this->antrianModel->getStatistikHariIni($loket['lokasi_id']),
        ];

        return view('loket/panel', $data);
    }

    public function pilihLoket($loket_id)
    {
        $user = $this->getUser();
        $this->loketModel->update($loket_id, ['petugas_id' => $user['id']]);
        return redirect()->to('/loket');
    }

    public function panggilBerikutnya()
    {
        $user = $this->getUser();
        $loket = $this->loketModel->getByPetugas($user['id']);

        if (!$loket) {
            return $this->response->setJSON(['error' => 'Loket tidak ditemukan']);
        }

        // Selesaikan antrian sebelumnya jika ada
        $this->antrianModel->where('loket_id', $loket['id'])
            ->where('status', 'dipanggil')
            ->set(['status' => 'lewat'])
            ->update();

        // Ambil antrian berikutnya
        $antrian = $this->antrianModel->getNextAntrian($loket['lokasi_id'], $loket['jenis_layanan']);

        if ($antrian) {
            $this->antrianModel->update($antrian['id'], [
                'status' => 'dipanggil',
                'loket_id' => $loket['id'],
                'waktu_panggil' => date('Y-m-d H:i:s'),
            ]);

            return $this->response->setJSON([
                'success' => true,
                'antrian' => $antrian,
            ]);
        }

        return $this->response->setJSON(['error' => 'Tidak ada antrian menunggu']);
    }

    public function mulaiLayani($id)
    {
        $this->antrianModel->update($id, ['status' => 'dilayani']);
        return $this->response->setJSON(['success' => true]);
    }

    public function selesai(\)
    {
        \->antrianModel->update(\, [
            'status' => 'selesai',
            'waktu_selesai' => date('Y-m-d H:i:s'),
        ]);
        return \->response->setJSON(['success' => true]);
    }

    public function lewati(\)
    {
        \->antrianModel->update(\, ['status' => 'lewat']);
        return \->response->setJSON(['success' => true]);
    }

    public function lepasLoket()
    {
        \ = \->getUser();
        \ = \->loketModel->getByPetugas(\['id']);
        if (\) {
            \->loketModel->update(\['id'], ['petugas_id' => null]);
        }
        return redirect()->to('/loket');
    }
}
