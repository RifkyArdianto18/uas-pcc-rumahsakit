<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pendaftaran extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        if (
            !$this->session->userdata('login') ||
            $this->session->userdata('role') != 'pasien'
        ) {
            redirect('auth');
        }

        $this->load->model([
            'Pendaftaran_model',
            'Dokter_model'
        ]);
    }

    // RIWAYAT PENDAFTARAN PASIEN
    public function index()
    {
        $pasien_id = $this->session->userdata('pasien_id');

        $data['title'] = 'Pendaftaran Saya';
        $data['pendaftaran'] = $this->Pendaftaran_model
            ->getByPasien($pasien_id);

        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar_pasien');
        $this->load->view('layouts/topbar');
        $this->load->view('pasien/pendaftaran/index', $data);
        $this->load->view('layouts/footer');
    }

    // FORM DAFTAR BEROBAT
    public function tambah()
    {
        if ($this->input->post()) {

            $dokter = $this->Dokter_model
                ->getById($this->input->post('dokter_id'));

            if (!$dokter) {
                show_error('Dokter tidak ditemukan');
            }

            $data = [
                'pasien_id' => $this->session->userdata('pasien_id'),
                'dokter_id' => $dokter->dokter_id,
                'poli_id'   => $dokter->poli_id,
                'tanggal_kunjungan' => $this->input->post('tanggal_kunjungan'),
                'keluhan'   => $this->input->post('keluhan'),
                'status'    => 'menunggu'
            ];

            $this->Pendaftaran_model->insert($data);
            redirect('pasien/pendaftaran');
        }

        $data['title']  = 'Daftar Berobat';
        $data['dokter'] = $this->Dokter_model->getAll();

        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar_pasien');
        $this->load->view('layouts/topbar');
        $this->load->view('pasien/pendaftaran/tambah', $data);
        $this->load->view('layouts/footer');
    }
}
