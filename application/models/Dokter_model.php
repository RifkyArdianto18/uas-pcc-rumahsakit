<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dokter_model extends CI_Model {

    public function getAll()
    {
        $this->db->select('dokter.*, poli.nama_poli');
        $this->db->from('dokter');
        $this->db->join('poli', 'poli.poli_id = dokter.poli_id', 'left');
        return $this->db->get()->result();
    }

    public function getById($id)
    {
        $this->db->select('dokter.*, users.username');
        $this->db->from('dokter');
        $this->db->join('users', 'users.user_id = dokter.user_id');
        $this->db->where('dokter.dokter_id', $id);
        return $this->db->get()->row();
    }

    public function getByUserId($user_id)
    {
        return $this->db
            ->select('dokter.*, poli.nama_poli')
            ->from('dokter')
            ->join('poli', 'poli.poli_id = dokter.poli_id', 'left')
            ->where('dokter.user_id', $user_id)
            ->get()
            ->row();
    }

    public function countAll()
    {
        return $this->db->count_all('dokter');
    }

    public function insert()
    {
        $this->db->insert('users', [
            'username' => $this->input->post('username'),
            'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
            'role'     => 'dokter',
            'status'   => 'aktif'
        ]);

        $user_id = $this->db->insert_id();

        return $this->db->insert('dokter', [
            'user_id'     => $user_id,
            'poli_id'     => $this->input->post('poli_id'),
            'nama_dokter' => $this->input->post('nama_dokter'),
            'spesialis'   => $this->input->post('spesialis'),
            'no_hp'       => $this->input->post('no_hp')
        ]);
    }

    public function update($id)
    {
        $this->db->where('dokter_id', $id);
        $this->db->update('dokter', [
            'poli_id'     => $this->input->post('poli_id'),
            'nama_dokter' => $this->input->post('nama_dokter'),
            'spesialis'   => $this->input->post('spesialis'),
            'no_hp'       => $this->input->post('no_hp')
        ]);
    }

    public function delete($id)
    {
        $dokter = $this->db->get_where('dokter', ['dokter_id'=>$id])->row();

        $this->db->delete('dokter', ['dokter_id'=>$id]);
        $this->db->delete('users', ['user_id'=>$dokter->user_id]);
    }

    public function updateByUserId($user_id, $data)
    {
        $dokter = $this->getByUserId($user_id);

        if (!$dokter) {
            return false;
        }

        return $this->db
            ->where('dokter_id', $dokter->dokter_id)
            ->update('dokter', $data);
    }
}
