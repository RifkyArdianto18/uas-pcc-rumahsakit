<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Testpdf extends CI_Controller {

    public function index()
    {
        $this->load->library('Pdf');

        $data['title'] = 'Test PDF';
        $data['isi']   = 'PDF BERHASIL DICETAK';

        $this->pdf->load_view('test_pdf', $data, 'test.pdf');
    }
}
