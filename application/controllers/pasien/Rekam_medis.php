<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Rekam_medis extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('login') ||
            $this->session->userdata('role') != 'pasien') {
            redirect('auth');
        }

        $this->load->model('Rekam_medis_model');
    }

    public function index()
    {
        $pasien_id = $this->session->userdata('pasien_id');

        $data['rekam_medis'] =
            $this->Rekam_medis_model->getByPasien($pasien_id);

        $this->load->view('layouts/header');
        $this->load->view('layouts/sidebar_pasien');
        $this->load->view('layouts/topbar');
        $this->load->view('pasien/rekam_medis/index', $data);
        $this->load->view('layouts/footer');
    }
}
