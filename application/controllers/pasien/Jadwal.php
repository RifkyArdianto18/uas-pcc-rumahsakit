<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jadwal extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        if (
            !$this->session->userdata('login') ||
            $this->session->userdata('role') !== 'pasien'
        ) {
            redirect('auth');
        }

        $this->load->model('Jadwal_model');
    }

    public function index()
    {
        $data['title']  = 'Jadwal Dokter';
        $data['jadwal'] = $this->Jadwal_model->getAll();

        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar_pasien');
        $this->load->view('layouts/topbar');
        $this->load->view('pasien/jadwal/index', $data);
        $this->load->view('layouts/footer');
    }
}
