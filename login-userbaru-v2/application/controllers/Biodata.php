<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Biodata extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		if ($this->session->userdata('login')['islogin'] != true)
			redirect(base_url('Auth/Login'));

		$this->load->model('M_biodata');
	}

	public function index()
	{
		$datalogin = $this->session->userdata('login');
		$username = $datalogin['username'];

		#$username = $this->session->userdata('login')['username'];

		#print_r($username);die;
		// $data = array();
		$data['biodata'] = $this->M_biodata->cekbiodata($username)->row_array();

		$this->load->view('biodata/user', $data);
	}
}
