<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    public function getById($user_id)
    {
        return $this->db->get_where('users', [
            'user_id' => $user_id
        ])->row();
    }

    public function updatePassword($user_id, $hash)
    {
        return $this->db
            ->where('user_id', $user_id)
            ->update('users', ['password' => $hash]);
    }
}
