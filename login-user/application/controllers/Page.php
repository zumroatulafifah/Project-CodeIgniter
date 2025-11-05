<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Page extends CI_Controller
{

    public function index()
    {
        $data['meta'] = [
            'title' => 'Selamat Datang'
        ];

        $this->load->view('homepage/home', $data);
    }
}
