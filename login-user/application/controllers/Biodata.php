<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Biodata extends CI_Controller
{


    public function __construct(){
        // $this->data['aktif'] = 'biodata';

        parent::__construct();
        $this->load->database();
        $this->load->model('M_biodata', 'm_biodata');
    }
    public function index()
    {
        $this->data['title'] = 'Data Biodata';
        $this->data['all_biodata'] = $this->m_biodata->lihat_biodata();
        $this->data['no'] = 1;

        $this->load->view('biodata/lihat', $this->data);
    }

    
}
