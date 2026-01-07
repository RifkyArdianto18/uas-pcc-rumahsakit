<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jadwal_dokter extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('login') ||
            $this->session->userdata('role') != 'admin') {
            redirect('auth');
        }

        $this->load->model([
            'Jadwal_dokter_model',
            'Dokter_model',
            'Poli_model'
        ]);
    }

    public function index()
    {
        $data['jadwal'] = $this->Jadwal_dokter_model->getAll();

        $this->load->view('layouts/header');
        $this->load->view('layouts/sidebar_admin');
        $this->load->view('admin/jadwal_dokter/index', $data);
        $this->load->view('layouts/footer');
    }

    public function tambah()
    {
        if ($this->input->post()) {
            $this->Jadwal_dokter_model->insert([
                'dokter_id' => $this->input->post('dokter_id'),
                'poli_id'   => $this->input->post('poli_id'),
                'hari'      => $this->input->post('hari'),
                'jam_mulai' => $this->input->post('jam_mulai'),
                'jam_selesai' => $this->input->post('jam_selesai')
            ]);

            redirect('admin/jadwal_dokter');
        }

        $data['dokter'] = $this->Dokter_model->getAll();
        $data['poli']   = $this->Poli_model->getAll();

        $this->load->view('layouts/header');
        $this->load->view('layouts/sidebar_admin');
        $this->load->view('admin/jadwal_dokter/tambah', $data);
        $this->load->view('layouts/footer');
    }

    public function edit($id)
    {
        if ($this->input->post()) {
            $this->Jadwal_dokter_model->update($id, [
                'dokter_id' => $this->input->post('dokter_id'),
                'poli_id'   => $this->input->post('poli_id'),
                'hari'      => $this->input->post('hari'),
                'jam_mulai' => $this->input->post('jam_mulai'),
                'jam_selesai' => $this->input->post('jam_selesai')
            ]);

            redirect('admin/jadwal_dokter');
        }

        $data['jadwal'] = $this->Jadwal_dokter_model->getById($id);
        $data['dokter'] = $this->Dokter_model->getAll();
        $data['poli']   = $this->Poli_model->getAll();

        $this->load->view('layouts/header');
        $this->load->view('layouts/sidebar_admin');
        $this->load->view('admin/jadwal_dokter/edit', $data);
        $this->load->view('layouts/footer');
    }

    public function hapus($id)
    {
        $this->Jadwal_dokter_model->delete($id);
        redirect('admin/jadwal_dokter');
    }
}
