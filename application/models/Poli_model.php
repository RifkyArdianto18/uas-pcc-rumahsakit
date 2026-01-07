<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Poli_model extends CI_Model {

    private $table = 'poli';

    public function getAll()
    {
        return $this->db->get($this->table)->result();
    }

    public function countAll()
    {
        return $this->db->count_all('poli');
    }

    public function getById($id)
    {
        return $this->db->get_where($this->table, ['poli_id'=>$id])->row();
    }

    public function insert()
    {
        $data = [
            'nama_poli' => $this->input->post('nama_poli')
        ];
        return $this->db->insert($this->table, $data);
    }

    public function update($id)
    {
        $data = [
            'nama_poli' => $this->input->post('nama_poli')
        ];
        return $this->db->where('poli_id', $id)->update($this->table, $data);
    }

    public function delete($id)
    {
        return $this->db->delete($this->table, ['poli_id'=>$id]);
    }
}
