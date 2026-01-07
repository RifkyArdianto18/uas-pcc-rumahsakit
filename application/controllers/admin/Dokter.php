<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dokter extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('login')) {
            redirect('auth');
        }
        if ($this->session->userdata('role') != 'admin') {
            redirect('auth');
        }

        $this->load->model('Dokter_model');
        $this->load->model('Poli_model'); // 🔥 TAMBAHAN
    }

    public function index()
    {
        $data['title']  = 'Data Dokter';
        $data['dokter'] = $this->Dokter_model->getAll(); // sudah join poli

        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar_admin');
        $this->load->view('admin/dokter/index', $data);
        $this->load->view('layouts/footer');
    }

    public function tambah()
    {
        if ($this->input->post()) {
            $this->Dokter_model->insert();
            redirect('admin/dokter');
        }

        $data['title'] = 'Tambah Dokter';
        $data['poli']  = $this->Poli_model->getAll();

        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar_admin');
        $this->load->view('admin/dokter/tambah', $data);
        $this->load->view('layouts/footer');
    }

    public function edit($id)
    {
        if ($this->input->post()) {
            $this->Dokter_model->update($id);
            redirect('admin/dokter');
        }

        $data['title']  = 'Edit Dokter';
        $data['dokter'] = $this->Dokter_model->getById($id);
        $data['poli']   = $this->Poli_model->getAll();

        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar_admin');
        $this->load->view('admin/dokter/edit', $data);
        $this->load->view('layouts/footer');
    }

    public function hapus($id)
    {
        $this->Dokter_model->delete($id);
        redirect('admin/dokter');
    }
}
