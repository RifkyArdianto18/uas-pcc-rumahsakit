<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pasien extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        // proteksi login & role
        if (!$this->session->userdata('login')) {
            redirect('auth');
        }
        if ($this->session->userdata('role') != 'admin') {
            redirect('auth');
        }

        $this->load->model('Pasien_model');
    }

    public function index()
    {
        $data['title']  = 'Data Pasien';
        $data['pasien'] = $this->Pasien_model->getAll();

        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar_admin');
        $this->load->view('admin/pasien/index', $data);
        $this->load->view('layouts/footer');
    }

    public function tambah()
    {
        if ($this->input->post()) {
            $this->Pasien_model->insert();
            redirect('admin/pasien');
        }

        $data['title'] = 'Tambah Pasien';

        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar_admin');
        $this->load->view('admin/pasien/tambah');
        $this->load->view('layouts/footer');
    }

    public function edit($id)
    {
        if ($this->input->post()) {
            $this->Pasien_model->update($id);
            redirect('admin/pasien');
        }

        $data['title']  = 'Edit Pasien';
        $data['pasien'] = $this->Pasien_model->getById($id);

        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar_admin');
        $this->load->view('admin/pasien/edit', $data);
        $this->load->view('layouts/footer');
    }

    public function hapus($id)
    {
        $this->Pasien_model->delete($id);
        redirect('admin/pasien');
    }
}
