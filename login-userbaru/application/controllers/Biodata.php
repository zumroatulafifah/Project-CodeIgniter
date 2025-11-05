<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Biodata extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->model('M_biodata');
		// Memuat database library agar model bisa menggunakannya
		$this->load->database();
	}

	public function index()
	{
		
		if (!$this->session->has_userdata('login')) {
			// Jika belum login, arahkan ke halaman login
			redirect('auth/login');
		}

		$datalogin = $this->session->userdata('login');
		$username = $datalogin['username'];

	
		$data['biodata'] = $this->M_biodata->cekbiodata($username)->row_array();

		$this->load->view('biodata/lihat', $data);
	}

	public function proses_ubah()
	{
		$data_biodata = [
			'nama'     => $this->input->post('nama'),
			'tmplahir' => $this->input->post('tmplahir'),
			'tgllahir' => $this->input->post('tgllahir')
		];

		$data_akun = [
			'nama' => $this->input->post('nama')
		];

		$username = $this->input->post('username');

		if (empty($username)) {
			$this->session->set_flashdata('error', 'Username tidak ditemukan!');
		} else {
			if ($this->M_biodata->ubah_data_ganda($data_biodata, $data_akun, $username)) {
				$this->session->set_flashdata('success', 'Data biodata dan akun **Berhasil** Diubah!');
			} else {
				$this->session->set_flashdata('error', 'Data biodata dan akun **Gagal** Diubah!');
			}
		}
		redirect('biodata');
	}

	public function ubah($username)
	{

		$this->data['title'] = 'Ubah Data Periode';
		$this->data['biodata'] = $this->M_biodata->lihat_username($username);

		$this->load->view('biodata/ubah', $this->data);
	}

	public function hapus($username)
	{
		if ($this->M_biodata->hapus_data_ganda($username)) {
			$this->session->set_flashdata('success', 'Periode <strong>Berhasil</strong> Dihapus!');
			$this->session->sess_destroy();
			redirect('biodata');
		} else {
			$this->session->set_flashdata('error', 'Periode <strong>Gagal</strong> Dihapus!');
			redirect('biodata');
		}
	}
}
