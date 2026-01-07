<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        if (
            !$this->session->userdata('login') ||
            $this->session->userdata('role') !== 'pasien'
        ) {
            redirect('auth');
        }

        if (!$this->session->userdata('pasien_id')) {
            show_error('Akses ditolak', 403);
        }

        $this->load->model([
            'Pendaftaran_model',
            'Rekam_medis_model'
        ]);
    }

    public function index()
    {
        $pasien_id = $this->session->userdata('pasien_id');

        $data['title'] = 'Dashboard Pasien';

        $data['total_pendaftaran'] = count(
            $this->Pendaftaran_model->getByPasien($pasien_id)
        );

        $data['total_rekam_medis'] = count(
            $this->Rekam_medis_model->getByPasien($pasien_id)
        );

        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar_pasien');
        $this->load->view('layouts/topbar');
        $this->load->view('pasien/dashboard', $data);
        $this->load->view('layouts/footer');
    }
}
