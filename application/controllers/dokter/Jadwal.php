<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jadwal extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('login') ||
            $this->session->userdata('role') != 'dokter') {
            redirect('auth');
        }

        $this->load->model('Pendaftaran_model');
    }

    public function index()
    {
        $dokter_id = $this->session->userdata('dokter_id');

        $data['pasien'] = $this->Pendaftaran_model->getByDokter($dokter_id);

        $this->load->view('layouts/header');
        $this->load->view('layouts/sidebar_dokter');
        $this->load->view('layouts/topbar');
        $this->load->view('dokter/jadwal/index', $data);
        $this->load->view('layouts/footer');
    }
}

