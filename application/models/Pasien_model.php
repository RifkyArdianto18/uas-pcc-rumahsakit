<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pasien_model extends CI_Model {

    private $table = 'pasien';

    /* ================= ADMIN ================= */

    public function getAll()
    {
        return $this->db->get($this->table)->result();
    }

    public function getById($id)
    {
        return $this->db->get_where($this->table, ['pasien_id' => $id])->row();
    }

    public function countAll()
    {
        return $this->db->count_all($this->table);
    }

    public function insert()
    {
        $data = [
            'nama'          => $this->input->post('nama'),
            'nik'           => $this->input->post('nik'),
            'jenis_kelamin' => $this->input->post('jenis_kelamin'),
            'alamat'        => $this->input->post('alamat'),
            'no_hp'         => $this->input->post('no_hp'),
            'username'      => $this->input->post('username'),
            'password'      => password_hash(
                                $this->input->post('password'),
                                PASSWORD_DEFAULT
                              )
        ];

        return $this->db->insert($this->table, $data);
    }

    public function update($id)
    {
        $data = [
            'nama'          => $this->input->post('nama'),
            'nik'           => $this->input->post('nik'),
            'jenis_kelamin' => $this->input->post('jenis_kelamin'),
            'alamat'        => $this->input->post('alamat'),
            'no_hp'         => $this->input->post('no_hp'),
            'username'      => $this->input->post('username')
        ];

        return $this->db
            ->where('pasien_id', $id)
            ->update($this->table, $data);
    }

    public function delete($id)
    {
        return $this->db->delete($this->table, ['pasien_id' => $id]);
    }

    /* ================= PASIEN ================= */

    public function updateProfil($pasien_id, $data)
    {
        return $this->db
            ->where('pasien_id', $pasien_id)
            ->update($this->table, $data);
    }

    public function updatePassword($pasien_id, $password_hash)
    {
        return $this->db
            ->where('pasien_id', $pasien_id)
            ->update('pasien', [
                'password' => $password_hash
            ]);
    }
}
