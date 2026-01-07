<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        if (
            !$this->session->userdata('login') ||
            $this->session->userdata('role') != 'dokter'
        ) {
            redirect('auth');
        }

        $this->load->model(['Dokter_model', 'Jadwal_model']);
    }

    public function index()
    {
        $data['title'] = 'Dashboard Dokter';

        // ✅ AMBIL SESSION YANG BENAR
        $user_id = $this->session->userdata('user_id');

        // ✅ RELASI users ↔ dokter
        $dokter = $this->Dokter_model->getByUserId($user_id);

        $data['dokter'] = $dokter;

        // Proteksi jika data dokter belum ada
        if (!$dokter) {
            $data['jadwal'] = [];
            $this->session->set_flashdata(
                'error',
                'Profil dokter belum dibuat oleh admin.'
            );
        } else {
            // Hanya ambil jadwal dokter ini
            $data['jadwal'] = $this->Jadwal_model
                ->getByDokter($dokter->dokter_id);
        }

        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar_dokter');
        $this->load->view('layouts/topbar');
        $this->load->view('dokter/dashboard', $data);
        $this->load->view('layouts/footer');
    }
}
