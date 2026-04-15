<?php

namespace App\Models;

use CodeIgniter\Model;

class LoketModel extends Model
{
    protected $table = 'loket';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $allowedFields = ['lokasi_id', 'nomor_loket', 'nama_loket', 'jenis_layanan', 'petugas_id', 'aktif'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getByLokasi($lokasi_id)
    {
        return $this->where('lokasi_id', $lokasi_id)->where('aktif', 1)->findAll();
    }

    public function getByPetugas($petugas_id)
    {
        return $this->where('petugas_id', $petugas_id)->first();
    }

    public function getLoketAktif($lokasi_id = null)
    {
        $builder = $this->where('aktif', 1);
        if ($lokasi_id) {
            $builder->where('lokasi_id', $lokasi_id);
        }
        return $builder->findAll();
    }

    public function getLayananByLokasi($lokasi_id)
    {
        $loket = $this->where('lokasi_id', $lokasi_id)->where('aktif', 1)->findAll();
        $layanan = array_unique(array_column($loket, 'jenis_layanan'));
        return array_values($layanan);
    }

    public function getWithLokasi()
    {
        return $this->select('loket.*, lokasi.nama as nama_lokasi')
            ->join('lokasi', 'lokasi.id = loket.lokasi_id')
            ->findAll();
    }
}
