<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Rekam_medis extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('login') || 
            $this->session->userdata('role') != 'admin') {
            redirect('auth');
        }

        $this->load->model('Rekam_medis_model');
    }

    public function index()
    {
        $data['title'] = 'Laporan Rekam Medis';
        $data['rekam'] = $this->Rekam_medis_model->getAll();

        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar_admin');
        $this->load->view('admin/rekam_medis/index', $data);
        $this->load->view('layouts/footer');
    }

    public function cetak()
    {
        $this->load->library('Pdf');
        $this->load->model('Rekam_medis_model');

        $data['rekam'] = $this->Rekam_medis_model->getAll();
        $data['title'] = 'Laporan Rekam Medis';

        $this->pdf->load_view(
            'admin/rekam_medis/cetak',
            $data,
            'laporan_rekam_medis.pdf'
        );
    }
}
