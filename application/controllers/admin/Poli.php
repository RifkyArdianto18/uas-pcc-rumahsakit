<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Poli extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('login') || $this->session->userdata('role') != 'admin') {
            redirect('auth');
        }
        $this->load->model('Poli_model');
    }

    public function index()
    {
        $data['title'] = 'Data Poli';
        $data['poli']  = $this->Poli_model->getAll();

        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar_admin');
        $this->load->view('admin/poli/index', $data);
        $this->load->view('layouts/footer');
    }

    public function tambah()
    {
        if ($this->input->post()) {
            $this->Poli_model->insert();
            redirect('admin/poli');
        }

        $this->load->view('layouts/header', ['title'=>'Tambah Poli']);
        $this->load->view('layouts/sidebar_admin');
        $this->load->view('layouts/topbar');
        $this->load->view('admin/poli/tambah');
        $this->load->view('layouts/footer');
    }

    public function edit($id)
    {
        if ($this->input->post()) {
            $this->Poli_model->update($id);
            redirect('admin/poli');
        }

        $data['poli'] = $this->Poli_model->getById($id);

        $this->load->view('layouts/header', ['title'=>'Edit Poli']);
        $this->load->view('layouts/sidebar_admin');
        $this->load->view('layouts/topbar');
        $this->load->view('admin/poli/edit', $data);
        $this->load->view('layouts/footer');
    }

    public function hapus($id)
    {
        $this->Poli_model->delete($id);
        redirect('admin/poli');
    }
}
