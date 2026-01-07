<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Password extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        if (
            !$this->session->userdata('login') ||
            $this->session->userdata('role') != 'dokter'
        ) {
            redirect('auth');
        }

        $this->load->model('User_model');
    }

    public function index()
    {
        $data['title'] = 'Ubah Password';

        if ($this->input->post()) {

            // ✅ FIX DI SINI
            $user_id = $this->session->userdata('user_id');

            $lama  = $this->input->post('password_lama');
            $baru  = $this->input->post('password_baru');
            $ulang = $this->input->post('password_ulang');

            $user = $this->User_model->getById($user_id);

            if (!$user || !password_verify($lama, $user->password)) {

                $this->session->set_flashdata('error', 'Password lama salah');

            } elseif ($baru !== $ulang) {

                $this->session->set_flashdata('error', 'Konfirmasi password tidak cocok');

            } else {

                $hash = password_hash($baru, PASSWORD_DEFAULT);
                $this->User_model->updatePassword($user_id, $hash);

                $this->session->set_flashdata('success', 'Password berhasil diubah');
                redirect('dokter/password');
            }
        }

        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar_dokter');
        $this->load->view('dokter/password/index');
        $this->load->view('layouts/footer');
    }
}
