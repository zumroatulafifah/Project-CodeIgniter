<?php
class Feedback extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('auth/Auth_model', 'auth_model');
        $this->data['current_user'] = $this->auth_model->current_user();
        if (!$this->auth_model->current_user()) {
            redirect('auth/auth/login');
        }
    }
    // public function index()
    // {


    //     $this->load->model('feedback/Feedback_model', 'feedback_model');


    //     if (count($data['feedbacks']) <= 0) {
    //         $this->load->view('admin/feedback_empty.php');
    //     } else {
    //         $this->load->view('admin/feedback_list.php', $data);
    //     }

    //     $data['feedbacks'] = $this->feedback_model->get();
    //     $data['current_user'] = $this->auth_model->current_user();

    //     // $this->load->view('admin/feedback_list', $data);
    // }

    public function index()
    {
        $this->load->model('feedback/Feedback_model', 'feedback_model');
        $this->data['feedbacks'] = $this->feedback_model->get();

        if (count($this->data['feedbacks']) <= 0) {
            $this->load->view('admin/feedback_empty.php', $this->data);
            return; // Penting: Menghentikan eksekusi
        }

        $this->load->view('admin/feedback_list.php', $this->data);
    }

    // public function delete($id = null)
    // {
    //     if (!$id) {
    //         show_404();
    //     }

    //     $this->load->model('feedback/Feedback_model', 'feedback_model');
    //     $this->feedback_model->delete($id);

    //     $this->session->set_flashdata('message', 'Data was deleted');
    //     redirect(site_url('admin/feedback'));
    // }

    // application/controllers/admin/Feedback.php

    public function delete($id = null)
    {
        if (!$id) {
            show_404();
        }

        $this->load->model('feedback/Feedback_model', 'feedback_model');

        // Periksa jumlah baris yang terhapus
        if ($this->feedback_model->delete($id) > 0) {
            // Atur flashdata untuk pesan sukses
            $this->session->set_flashdata('message_success', 'Data berhasil dihapus.');
        } else {
            // Atur flashdata untuk pesan gagal
            $this->session->set_flashdata('message_error', 'Data tidak ditemukan atau gagal dihapus.');
        }

        redirect(site_url('admin/feedback'));
    }
}
