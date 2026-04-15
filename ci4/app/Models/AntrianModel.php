<?php

namespace App\Models;

use CodeIgniter\Model;

class AntrianModel extends Model
{
    protected $table = 'antrian';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $allowedFields = ['lokasi_id', 'loket_id', 'nomor_antrian', 'nama_pengambil', 'jenis_layanan', 'status', 'waktu_ambil', 'waktu_panggil', 'waktu_selesai'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getAntrianHariIni($lokasi_id = null, $jenis = null)
    {
        $builder = $this->where('DATE(waktu_ambil)', date('Y-m-d'));
        
        if ($lokasi_id) {
            $builder->where('lokasi_id', $lokasi_id);
        }
        if ($jenis) {
            $builder->where('jenis_layanan', $jenis);
        }
        
        return $builder->orderBy('nomor_antrian', 'ASC')->findAll();
    }

    public function getAntrianMenunggu($lokasi_id, $jenis = null)
    {
        $builder = $this->where('lokasi_id', $lokasi_id)
            ->where('status', 'menunggu')
            ->where('DATE(waktu_ambil)', date('Y-m-d'));
        
        if ($jenis) {
            $builder->where('jenis_layanan', $jenis);
        }
        
        return $builder->orderBy('nomor_antrian', 'ASC')->findAll();
    }

    public function getAntrianDipanggil($lokasi_id)
    {
        return $this->where('lokasi_id', $lokasi_id)
            ->where('status', 'dipanggil')
            ->where('DATE(waktu_ambil)', date('Y-m-d'))
            ->orderBy('waktu_panggil', 'DESC')
            ->findAll();
    }

    public function generateNomorAntrian($lokasi_id, $jenis)
    {
        $prefix = strtoupper(substr($jenis, 0, 1));
        $today = date('Y-m-d');
        
        $last = $this->where('lokasi_id', $lokasi_id)
            ->where('jenis_layanan', $jenis)
            ->where('DATE(waktu_ambil)', $today)
            ->orderBy('id', 'DESC')
            ->first();
        
        if ($last) {
            $lastNum = intval(substr($last['nomor_antrian'], 1));
            $newNum = $lastNum + 1;
        } else {
            $newNum = 1;
        }
        
        return $prefix . str_pad($newNum, 3, '0', STR_PAD_LEFT);
    }

    public function getNextAntrian($lokasi_id, $jenis)
    {
        return $this->where('lokasi_id', $lokasi_id)
            ->where('jenis_layanan', $jenis)
            ->where('status', 'menunggu')
            ->where('DATE(waktu_ambil)', date('Y-m-d'))
            ->orderBy('nomor_antrian', 'ASC')
            ->first();
    }

    public function getStatistikHariIni($lokasi_id = null)
    {
        $builder = $this->where('DATE(waktu_ambil)', date('Y-m-d'));
        if ($lokasi_id) {
            $builder->where('lokasi_id', $lokasi_id);
        }
        
        $data = $builder->findAll();
        
        return [
            'total' => count($data),
            'menunggu' => count(array_filter($data, fn($d) => $d['status'] == 'menunggu')),
            'dipanggil' => count(array_filter($data, fn($d) => $d['status'] == 'dipanggil')),
            'dilayani' => count(array_filter($data, fn($d) => $d['status'] == 'dilayani')),
            'selesai' => count(array_filter($data, fn($d) => $d['status'] == 'selesai')),
            'lewat' => count(array_filter($data, fn($d) => $d['status'] == 'lewat')),
        ];
    }
}
