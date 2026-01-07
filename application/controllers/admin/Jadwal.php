<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jadwal extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('login') || 
            $this->session->userdata('role') != 'admin') {
            redirect('auth');
        }

        $this->load->model([
            'Jadwal_model',
            'Dokter_model',
            'Poli_model'
        ]);
    }

    public function index()
    {
        $data['title']  = 'Jadwal Dokter';
        $data['jadwal'] = $this->Jadwal_model->getAll();

        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar_admin');
        $this->load->view('admin/jadwal/index', $data);
        $this->load->view('layouts/footer');
    }

    public function tambah()
    {
        if ($this->input->post()) {
            $this->Jadwal_model->insert();
            redirect('admin/jadwal');
        }

        $data['title']  = 'Tambah Jadwal Dokter';
        $data['dokter'] = $this->Dokter_model->getAll();
        $data['poli']   = $this->Poli_model->getAll();

        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar_admin');
        $this->load->view('admin/jadwal/tambah', $data);
        $this->load->view('layouts/footer');
    }

    public function edit($id)
    {
        if ($this->input->post()) {
            $this->Jadwal_model->update($id);
            redirect('admin/jadwal');
        }

        $data['title']  = 'Edit Jadwal Dokter';
        $data['jadwal'] = $this->Jadwal_model->getById($id);
        $data['dokter'] = $this->Dokter_model->getAll();
        $data['poli']   = $this->Poli_model->getAll();

        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar_admin');
        $this->load->view('admin/jadwal/edit', $data);
        $this->load->view('layouts/footer');
    }

    public function hapus($id)
    {
        $this->Jadwal_model->delete($id);
        redirect('admin/jadwal');
    }
}
