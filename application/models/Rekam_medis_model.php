<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Rekam_medis_model extends CI_Model {

    private $table = 'rekam_medis';

    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function getByPasien($pasien_id)
    {
        return $this->db
            ->select('rm.*, d.nama_dokter, p.nama_poli, pf.tanggal_kunjungan')
            ->from('rekam_medis rm')
            ->join('pendaftaran pf', 'pf.pendaftaran_id = rm.pendaftaran_id')
            ->join('dokter d', 'd.dokter_id = pf.dokter_id')
            ->join('poli p', 'p.poli_id = pf.poli_id')
            ->where('pf.pasien_id', $pasien_id)
            ->order_by('rm.created_at', 'DESC')
            ->get()->result();
    }

    public function getByPendaftaran($pendaftaran_id)
    {
        return $this->db
            ->get_where($this->table, ['pendaftaran_id' => $pendaftaran_id])
            ->row();
    }

    public function getAll()
    {
        return $this->db
            ->select('
                rm.*,
                ps.nama AS nama_pasien,
                d.nama_dokter,
                p.nama_poli,
                pf.tanggal_kunjungan
            ')
            ->from('rekam_medis rm')
            ->join('pendaftaran pf', 'pf.pendaftaran_id = rm.pendaftaran_id')
            ->join('pasien ps', 'ps.pasien_id = pf.pasien_id')
            ->join('dokter d', 'd.dokter_id = pf.dokter_id')
            ->join('poli p', 'p.poli_id = pf.poli_id')
            ->order_by('rm.created_at', 'DESC')
            ->get()
            ->result();
    }

    public function getByDokter($dokter_id)
    {
        return $this->db
            ->select('
                rm.*,
                ps.nama AS nama_pasien,
                pf.tanggal_kunjungan
            ')
            ->from('rekam_medis rm')
            ->join('pendaftaran pf', 'pf.pendaftaran_id = rm.pendaftaran_id')
            ->join('pasien ps', 'ps.pasien_id = pf.pasien_id')
            ->where('pf.dokter_id', $dokter_id)
            ->order_by('rm.created_at', 'DESC')
            ->get()
            ->result();
    }
}
