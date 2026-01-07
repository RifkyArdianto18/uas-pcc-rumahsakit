<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profil extends CI_Controller {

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
        $pasien_id = $this->session->userdata('pasien_id');

        $data['title']  = 'Profil Saya';
        $data['pasien'] = $this->Pasien_model->getById($pasien_id);

        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar_pasien');
        $this->load->view('layouts/topbar');
        $this->load->view('pasien/profil/index', $data);
        $this->load->view('layouts/footer');
    }

    public function edit()
    {
        $pasien_id = $this->session->userdata('pasien_id');

        if ($this->input->post()) {

            $data = [
                'tempat_lahir'  => $this->input->post('tempat_lahir'),
                'tanggal_lahir' => $this->input->post('tanggal_lahir'),
                'email'         => $this->input->post('email'),
                'no_hp'         => $this->input->post('no_hp'),
                'alamat'        => $this->input->post('alamat')
            ];

            // VALIDASI SEDERHANA
            if (empty($data['no_hp'])) {
                $this->session->set_flashdata('error', 'No HP wajib diisi');
                redirect('pasien/profil/edit');
            }

            $this->Pasien_model->updateProfil($pasien_id, $data);
            $this->session->set_flashdata('success', 'Profil berhasil diperbarui');
            redirect('pasien/profil');
        }

        $data['title']  = 'Edit Profil';
        $data['pasien'] = $this->Pasien_model->getById($pasien_id);

        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar_pasien');
        $this->load->view('layouts/topbar');
        $this->load->view('pasien/profil/edit', $data);
        $this->load->view('layouts/footer');
    }
}
