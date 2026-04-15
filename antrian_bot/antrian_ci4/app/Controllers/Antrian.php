<?php

namespace App\Controllers;

use App\Models\AntrianModel;
use App\Models\LokasiModel;
use App\Models\LoketModel;

class Antrian extends BaseController
{
    protected $antrianModel;
    protected $lokasiModel;
    protected $loketModel;

    public function __construct()
    {
        $this->antrianModel = new AntrianModel();
        $this->lokasiModel = new LokasiModel();
        $this->loketModel = new LoketModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Ambil Antrian',
            'lokasi' => $this->lokasiModel->getAktif(),
        ];
        return view('antrian/ambil', $data);
    }

    public function getLayanan($lokasi_id)
    {
        $layanan = $this->loketModel->getLayananByLokasi($lokasi_id);
        return $this->response->setJSON($layanan);
    }

    public function ambil()
    {
        if ($this->request->getMethod() === 'post') {
            $lokasi_id = $this->request->getPost('lokasi_id');
            $jenis = $this->request->getPost('jenis_layanan');
            $nama = $this->request->getPost('nama');

            $nomor = $this->antrianModel->generateNomorAntrian($lokasi_id, $jenis);

            $data = [
                'lokasi_id' => $lokasi_id,
                'nomor_antrian' => $nomor,
                'nama_pengambil' => $nama,
                'jenis_layanan' => $jenis,
                'status' => 'menunggu',
                'waktu_ambil' => date('Y-m-d H:i:s'),
            ];

            if ($this->antrianModel->insert($data)) {
                $lokasi = $this->lokasiModel->find($lokasi_id);
                $menunggu = $this->antrianModel->getAntrianMenunggu($lokasi_id, $jenis);
                
                return view('antrian/tiket', [
                    'title' => 'Tiket Antrian',
                    'nomor' => $nomor,
                    'nama' => $nama,
                    'layanan' => $jenis,
                    'lokasi' => $lokasi['nama'],
                    'waktu' => date('d/m/Y H:i'),
                    'antri_depan' => count($menunggu) - 1,
                ]);
            }

            return redirect()->back()->with('error', 'Gagal mengambil antrian');
        }

        return redirect()->to('/antrian');
    }

    public function status()
    {
        $data = [
            'title' => 'Status Antrian',
            'lokasi' => $this->lokasiModel->getAktif(),
        ];
        return view('antrian/status', $data);
    }

    public function getStatus($lokasi_id)
    {
        $dipanggil = $this->antrianModel->getAntrianDipanggil($lokasi_id);
        $menunggu = $this->antrianModel->getAntrianMenunggu($lokasi_id);
        $statistik = $this->antrianModel->getStatistikHariIni($lokasi_id);

        // Get loket info for dipanggil
        foreach ($dipanggil as &$d) {
            if ($d['loket_id']) {
                $loket = $this->loketModel->find($d['loket_id']);
                $d['loket'] = $loket ? $loket['nama_loket'] : '-';
            } else {
                $d['loket'] = '-';
            }
        }

        return $this->response->setJSON([
            'dipanggil' => $dipanggil,
            'menunggu' => $menunggu,
            'statistik' => $statistik,
        ]);
    }

    public function display($lokasi_id = null)
    {
        $data = [
            'title' => 'Display Antrian',
            'lokasi_id' => $lokasi_id,
            'lokasi' => $this->lokasiModel->getAktif(),
        ];
        return view('antrian/display', $data);
    }

    public function cekAntrian($nomor)
    {
        $antrian = $this->antrianModel->where('nomor_antrian', $nomor)
            ->where('DATE(waktu_ambil)', date('Y-m-d'))
            ->first();
        
        if ($antrian) {
            $lokasi = $this->lokasiModel->find($antrian['lokasi_id']);
            $menunggu = $this->antrianModel->getAntrianMenunggu($antrian['lokasi_id'], $antrian['jenis_layanan']);
            
            $posisi = 0;
            foreach ($menunggu as $index => $m) {
                if ($m['nomor_antrian'] == $nomor) {
                    $posisi = $index + 1;
                    break;
                }
            }
            
            return $this->response->setJSON([
                'found' => true,
                'antrian' => $antrian,
                'lokasi' => $lokasi['nama'],
                'posisi' => $posisi,
                'total_menunggu' => count($menunggu),
            ]);
        }
        
        return $this->response->setJSON(['found' => false]);
    }
}
