<?php

class Auth extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        // Memuat helper dan database library
        $this->load->helper('url');
        $this->load->database(); // Baris ini penting
        $this->load->model('M_auth', 'm_auth');
    }

    public function index()
    {
        redirect(base_url('auth/login'));
    }


    public function login()
    {
        $this->load->model('M_Auth', 'm_auth');
        $this->load->library('form_validation');

        $rules = $this->m_auth->rules();
        $this->form_validation->set_rules($rules);

        if ($this->form_validation->run() == FALSE) {
            return $this->load->view('user/login_form');
        }

        $username = $this->input->post('username');
        $password = $this->input->post('password');

        if ($this->m_auth->login($username, $password)) {
            redirect('biodata');
        } else {
            $this->session->set_flashdata('message_login_error', 'Login Gagal, pastikan username dan password benar!');
        }

        $this->load->view('user/login_form');
    }
    // public function tambah()
    // {
    //     $this->data['title'] = 'Create Account';
    //     $this->data['all_akun'] = $this->m_auth->

    // }
}
