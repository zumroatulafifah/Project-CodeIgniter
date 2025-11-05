<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->model('M_auth');
	}

	public function index()
	{

		$this->load->view('homepage/home');
	}

	public function daftar()
	{
		$this->load->view('daftar');
	}

	public function proses_daftar()
	{
		$username = $this->input->post('username');
		$password = $this->input->post('password');
		$nama = $this->input->post('nama');
		$tgllahir = $this->input->post('tgllahir');
		$tmplahir = $this->input->post('tmplahir');

		$record = array();
		$record['username'] = $username;
		$record['password'] = password_hash($password, PASSWORD_BCRYPT);
		$record['nama'] = $nama;
		$record['tgllahir'] = $tgllahir;
		$record['tmplahir'] = $tmplahir;

		$isok = $this->M_auth->mendaftar($record);

		if ($isok)
			redirect(base_url('auth/Login'));
		else
			redirect(base_url('auth/Daftar'));
	}

	public function proses_login()
	{
		$username = $this->input->post('username');
		$password = $this->input->post('password');

		$data = $this->M_auth->cekuser($username)->row_array(); #ini kalau datanya berupa array, jika object maka pakai row

		if (empty($data) || !password_verify($password, $data['password'])) {
			$this->session->set_flashdata('message_login_error', 'Login Gagal, Pastikan username dan password benar!');
			redirect(base_url('auth/login'));
		}

		// if (empty($data)) {
		// 	$this->session->set_flashdata('message_login_error', 'Login Gagal, Username tidak ditemukan');
		// 	redirect(base_url('auth/login'));
		// } else if (!password_verify($password, $data['password']))
		// 	$this->session->set_flashdata('message_login_error', 'Login Gagal, Password Salah');
		// redirect(base_url('auth/login'));

		#set sessions masuk
		$datalogin = array();
		$datalogin['username'] = $data['username'];
		$datalogin['islogin'] = true;
		$datalogin['role'] = $data['role'];

		$this->session->set_userdata('user/login_form', $datalogin);

		$this->session->set_userdata('login', $datalogin); // Atur sesi dengan kunci 'login'

		// Langsung arahkan ke halaman biodata setelah sesi diatur
		redirect('biodata');
	}

	public function login()
	{
		$this->load->view('user/login_form');
	}
}
