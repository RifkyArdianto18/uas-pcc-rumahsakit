<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('login') || $this->session->userdata('role') != 'admin') {
            redirect('auth');
        }

        $this->load->model([
            'Pasien_model',
            'Dokter_model',
            'Poli_model',
            'Jadwal_model'
        ]);
    }

    public function index()
    {
        $data['title'] = 'Dashboard Admin';

        $data['total_pasien'] = $this->Pasien_model->countAll();
        $data['total_dokter'] = $this->Dokter_model->countAll();
        $data['total_poli']   = $this->Poli_model->countAll();
        $data['total_jadwal_dokter'] = $this->Jadwal_model->countAll();

        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar_admin');
        $this->load->view('admin/dashboard', $data);
        $this->load->view('layouts/footer');
    }
}