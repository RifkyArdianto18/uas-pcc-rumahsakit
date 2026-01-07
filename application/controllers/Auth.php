<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Auth_model');
        $this->load->library('session');
    }

    public function index()
    {
        if ($this->session->userdata('login')) {
            redirect($this->session->userdata('role').'/dashboard');
        }

        $this->load->view('auth/login');
    }

    public function login()
    {
        $username = $this->input->post('username');
        $password = $this->input->post('password');

        // 1. Cek admin / dokter
        $user = $this->Auth_model->login_user($username);

        if ($user && password_verify($password, $user->password)) {

            $session = [
                'login'   => true,
                'user_id' => $user->user_id,
                'role'    => $user->role
            ];

            if ($user->role == 'dokter') {
                $dokter = $this->db
                    ->get_where('dokter', ['user_id' => $user->user_id])
                    ->row();

                if ($dokter) {
                    $session['dokter_id'] = $dokter->dokter_id;
                }
            }

            if ($user->role == 'pasien') {
                $pasien = $this->db
                    ->get_where('pasien', ['username' => $user->username])
                    ->row();

                if ($pasien) {
                    $session['pasien_id'] = $pasien->pasien_id;
                }
            }

            $this->session->set_userdata($session);
        }

        // 2. Cek pasien
        $pasien = $this->Auth_model->login_pasien($username);

        if ($pasien && password_verify($password, $pasien->password)) {

            $this->session->set_userdata([
                'login'     => true,
                'role'      => 'pasien',
                'pasien_id' => $pasien->pasien_id
            ]);

            redirect('pasien/dashboard');
        }

        // 3. Gagal login
        $this->session->set_flashdata('error', 'Username atau password salah');
        redirect('auth');
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect(site_url('auth'));
    }
}
