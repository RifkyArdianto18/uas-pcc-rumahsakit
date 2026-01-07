<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Rekam_medis extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('login') ||
            $this->session->userdata('role') != 'dokter') {
            redirect('auth');
        }

        $this->load->model([
            'Pendaftaran_model',
            'Rekam_medis_model'
        ]);
    }

    public function index()
    {
        $dokter_id = $this->session->userdata('dokter_id');
        $data['rekam_medis'] = $this->Rekam_medis_model->getByDokter($dokter_id);

        $this->load->view('layouts/header');
        $this->load->view('layouts/sidebar_dokter');
        $this->load->view('layouts/topbar');
        $this->load->view('dokter/rekam_medis/index', $data);
        $this->load->view('layouts/footer');
    }

    public function tambah($pendaftaran_id)
    {
        if ($this->input->post()) {

            $data = [
                'pendaftaran_id' => $pendaftaran_id,
                'diagnosis'      => $this->input->post('diagnosis'),
                'tindakan'       => $this->input->post('tindakan'),
                'resep'          => $this->input->post('resep'),
                'created_at'     => date('Y-m-d H:i:s')
            ];

            $this->Rekam_medis_model->insert($data);

            $this->db->where('pendaftaran_id', $pendaftaran_id)
                     ->update('pendaftaran', ['status' => 'selesai']);

            redirect('dokter/rekam_medis');
        }

        $data['pendaftaran'] =
            $this->Pendaftaran_model->getDetail($pendaftaran_id);

        $this->load->view('layouts/header');
        $this->load->view('layouts/sidebar_dokter');
        $this->load->view('layouts/topbar');
        $this->load->view('dokter/rekam_medis/tambah', $data);
        $this->load->view('layouts/footer');
    }
}
