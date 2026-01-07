<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jadwal_dokter_model extends CI_Model {

    private $table = 'jadwal_dokter';

    public function getAll()
    {
        return $this->db
            ->select('j.*, d.nama_dokter, p.nama_poli')
            ->from('jadwal_dokter j')
            ->join('dokter d', 'd.dokter_id = j.dokter_id')
            ->join('poli p', 'p.poli_id = j.poli_id')
            ->order_by('j.hari', 'ASC')
            ->get()->result();
    }

    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function getById($id)
    {
        return $this->db->get_where($this->table, [
            'jadwal_id' => $id
        ])->row();
    }

    public function update($id, $data)
    {
        return $this->db
            ->where('jadwal_id', $id)
            ->update($this->table, $data);
    }

    public function delete($id)
    {
        return $this->db
            ->where('jadwal_id', $id)
            ->delete($this->table);
    }

    public function countAll()
    {
        return $this->db->count_all($this->table);
    }
}
