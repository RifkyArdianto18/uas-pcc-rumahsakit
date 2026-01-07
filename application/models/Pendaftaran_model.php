<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pendaftaran_model extends CI_Model {

    public function insert($data)
    {
        return $this->db->insert('pendaftaran', $data);
    }

    public function getByPasien($pasien_id)
    {
        return $this->db
            ->select('pf.*, d.nama_dokter, p.nama_poli')
            ->from('pendaftaran pf')
            ->join('dokter d', 'd.dokter_id = pf.dokter_id')
            ->join('poli p', 'p.poli_id = pf.poli_id')
            ->where('pf.pasien_id', $pasien_id)
            ->order_by('pf.created_at','DESC')
            ->get()->result();
    }

    public function getByDokter($dokter_id)
    {
        return $this->db
            ->select('pf.*, ps.nama AS nama_pasien, p.nama_poli')
            ->from('pendaftaran pf')
            ->join('pasien ps', 'ps.pasien_id = pf.pasien_id')
            ->join('poli p', 'p.poli_id = pf.poli_id')
            ->where('pf.dokter_id', $dokter_id)
            ->where('pf.status !=', 'batal')
            ->order_by('pf.tanggal_kunjungan', 'ASC')
            ->get()
            ->result();
    }

    public function getById($id)
    {
        return $this->db
            ->get_where('pendaftaran', ['pendaftaran_id' => $id])
            ->row();
    }

    public function getDetail($pendaftaran_id)
    {
        return $this->db
            ->select('
                pf.*,
                ps.nama AS nama_pasien,
                d.nama_dokter,
                p.nama_poli
            ')
            ->from('pendaftaran pf')
            ->join('pasien ps', 'ps.pasien_id = pf.pasien_id')
            ->join('dokter d', 'd.dokter_id = pf.dokter_id')
            ->join('poli p', 'p.poli_id = pf.poli_id')
            ->where('pf.pendaftaran_id', $pendaftaran_id)
            ->get()
            ->row();
    }
}

