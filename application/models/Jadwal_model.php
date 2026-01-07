<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jadwal_model extends CI_Model {

    public function getAll()
    {
        $this->db->select('jadwal_dokter.*, dokter.nama_dokter, poli.nama_poli');
        $this->db->from('jadwal_dokter');
        $this->db->join('dokter', 'dokter.dokter_id = jadwal_dokter.dokter_id');
        $this->db->join('poli', 'poli.poli_id = jadwal_dokter.poli_id');
        return $this->db->get()->result();
    }

    public function countAll()
    {
        return $this->db->count_all('jadwal_dokter');
    }

    public function insert()
    {
        return $this->db->insert('jadwal_dokter', [
            'dokter_id'  => $this->input->post('dokter_id'),
            'poli_id'    => $this->input->post('poli_id'),
            'hari'       => $this->input->post('hari'),
            'jam_mulai'  => $this->input->post('jam_mulai'),
            'jam_selesai'=> $this->input->post('jam_selesai')
        ]);
    }

    public function getById($id)
    {
        return $this->db
            ->get_where('jadwal_dokter', ['jadwal_id'=>$id])
            ->row();
    }

    public function update($id)
    {
        return $this->db
            ->where('jadwal_id', $id)
            ->update('jadwal_dokter', [
                'dokter_id'  => $this->input->post('dokter_id'),
                'poli_id'    => $this->input->post('poli_id'),
                'hari'       => $this->input->post('hari'),
                'jam_mulai'  => $this->input->post('jam_mulai'),
                'jam_selesai'=> $this->input->post('jam_selesai')
            ]);
    }

    public function delete($id)
    {
        return $this->db
            ->delete('jadwal_dokter', ['jadwal_id'=>$id]);
    }

    public function getByPoli($poli_id)
    {
        $this->db->select('jadwal_dokter.*, dokter.nama_dokter, poli.nama_poli');
        $this->db->from('jadwal_dokter');
        $this->db->join('dokter', 'dokter.dokter_id = jadwal_dokter.dokter_id');
        $this->db->join('poli', 'poli.poli_id = jadwal_dokter.poli_id');
        $this->db->where('jadwal_dokter.poli_id', $poli_id);
        $this->db->order_by('hari', 'ASC');
        return $this->db->get()->result();
    }

    public function getByDokter($dokter_id)
    {
        $this->db->select('jadwal_dokter.*, poli.nama_poli');
        $this->db->from('jadwal_dokter');
        $this->db->join('poli', 'poli.poli_id = jadwal_dokter.poli_id');
        $this->db->where('jadwal_dokter.dokter_id', $dokter_id);
        $this->db->order_by('hari', 'ASC');
        return $this->db->get()->result();
    }

}
