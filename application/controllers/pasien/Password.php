<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Password extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        if (
            !$this->session->userdata('login') ||
            $this->session->userdata('role') !== 'pasien'
        ) {
            redirect('auth');
        }

        $this->load->model('Pasien_model');
    }

    public function index()
    {
        $data['title'] = 'Ubah Password';

        if ($this->input->post()) {

            $pasien_id = $this->session->userdata('pasien_id');
            $lama      = $this->input->post('password_lama');
            $baru      = $this->input->post('password_baru');
            $ulang     = $this->input->post('password_ulang');

            $pasien = $this->Pasien_model->getById($pasien_id);

            if (!$pasien || !password_verify($lama, $pasien->password)) {
                $this->session->set_flashdata(
                    'error',
                    'Password lama salah'
                );
            } elseif ($baru !== $ulang) {
                $this->session->set_flashdata(
                    'error',
                    'Konfirmasi password tidak cocok'
                );
            } elseif (strlen($baru) < 6) {
                $this->session->set_flashdata(
                    'error',
                    'Password minimal 6 karakter'
                );
            } else {
                $hash = password_hash($baru, PASSWORD_DEFAULT);
                $this->Pasien_model->updatePassword($pasien_id, $hash);

                $this->session->set_flashdata(
                    'success',
                    'Password berhasil diubah'
                );
                redirect('pasien/password');
            }
        }

        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar_pasien');
        $this->load->view('layouts/topbar');
        $this->load->view('pasien/password/index');
        $this->load->view('layouts/footer');
    }
}
