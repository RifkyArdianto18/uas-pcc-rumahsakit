<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profil extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('login') ||
            $this->session->userdata('role') != 'dokter') {
            redirect('auth');
        }

        $this->load->model('Dokter_model');
    }

    public function index()
    {
        $user_id = $this->session->userdata('id');

        $data['title']  = 'Profil Dokter';
        $data['dokter'] = $this->Dokter_model->getByUserId($user_id);

        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar_dokter');
        $this->load->view('dokter/profil/index', $data);
        $this->load->view('layouts/footer');
    }

    public function edit()
    {
        $user_id = $this->session->userdata('id');

        $data['title']  = 'Edit Profil Dokter';
        $data['dokter'] = $this->Dokter_model->getByUserId($user_id);

        if ($this->input->post()) {
            $update = [
                'nama_dokter' => $this->input->post('nama_dokter'),
                'no_hp'       => $this->input->post('no_hp')
            ];

            $this->Dokter_model->updateByUserId($user_id, $update);
            redirect('dokter/profil');
        }

        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar_dokter');
        $this->load->view('layouts/topbar');
        $this->load->view('dokter/profil/edit', $data);
        $this->load->view('layouts/footer');
    }
}
