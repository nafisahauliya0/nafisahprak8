<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Laporan_model');
        $this->load->helper(array('url', 'form'));
        $this->load->library('session');

        // Cek login
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
    }

    public function index()
    {
        $data['title'] = 'Dashboard';
        $data['total_laporan'] = $this->Laporan_model->count_all();
        $data['laporan_selesai'] = $this->Laporan_model->count_by_status('selesai');
        $data['laporan_diproses'] = $this->Laporan_model->count_by_status('diproses');
        $data['laporan_diajukan'] = $this->Laporan_model->count_by_status('diajukan');
        $data['recent_laporan'] = $this->Laporan_model->get_all();
        $data['user_nama'] = $this->session->userdata('user_nama');
        $data['user_role'] = $this->session->userdata('user_role');

        $this->load->view('templates/header', $data);
        $this->load->view('dashboard/index', $data);
        $this->load->view('templates/footer');
    }
}
