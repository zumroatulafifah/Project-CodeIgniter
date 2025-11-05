<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->model('M_auth');
	}

	public function index()
	{
		$this->load->view('front');
	}

	public function daftar(){
		$this->load->view('daftar');
	}

	public function proses_daftar(){
		$username = $this->input->post('username');
		$password = $this->input->post('password');
		$nama = $this->input->post('nama');
		$tgllahir = $this->input->post('tgllahir');
		$tmplahir = $this->input->post('tmplahir');

		$record = array();
		$record['username'] = $username;
		$record['password'] = md5($password);
		$record['nama'] = $nama;
		$record['tgllahir'] = $tgllahir;
		$record['tmplahir'] = $tmplahir;

		#$record = $this->input->post();

		$isok = $this->M_auth->mendaftar($record);

		if($isok)
			redirect(base_url('Auth/Login'));
		else 
			redirect(base_url('Auth/Daftar'));
	}

	public function login(){
		$this->load->view('login'); 	
	}

	public function proses_login(){
		$username = $this->input->post('username');
		$password = $this->input->post('password');

		$data = $this->M_auth->cekuser($username)->row_array();

		#kalau password salah redirect login
		if($data['password']!==md5($password))
			redirect(base_url('Auth/Login'));
		
		#set sessions masuk
		$datalogin = array();
		$datalogin['username'] = $data['username'];
		$datalogin['islogin'] = true;
			
		$this->session->set_userdata('login', $datalogin);

		#cek apakah sessions sudah terset dengan baik
		if($this->session->userdata('login')['islogin']==true)
			redirect(base_url('Biodata'));
		else
			redirect(base_url('Auth/Login'));
	}

	public function ceksesi(){
		$sesi = $this->session->userdata('login');
		print_r($sesi);
	}

	public function logout(){
		$this->session->sess_destroy();

		#cek apakah sessions sudah terhapus dengan baik
		if($this->session->userdata('login')['islogin']==true)
			redirect(base_url('Biodata'));
		else
			redirect(base_url('Auth/Login'));
	}
}
