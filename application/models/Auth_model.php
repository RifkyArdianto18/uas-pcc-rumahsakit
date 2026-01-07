<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth_model extends CI_Model {

    // untuk admin & dokter
    public function login_user($username)
    {
        return $this->db
            ->get_where('users', [
                'username' => $username,
                'status'   => 'aktif'
            ])
            ->row();
    }

    // untuk pasien
    public function login_pasien($username)
    {
        return $this->db
            ->get_where('pasien', ['username' => $username])
            ->row();
    }
}

