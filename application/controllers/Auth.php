<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->helper(array('url', 'form'));
        $this->load->library(array('form_validation', 'session'));
    }

    public function index()
    {
        // Jika sudah login, redirect ke dashboard
        if ($this->session->userdata('user_id')) {
            redirect('dashboard');
            return;
        }
        $data['title'] = 'Login';
        $this->load->view('auth/login', $data);
    }

    public function login()
    {
        $this->form_validation->set_rules('email', 'Email', 'required');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('auth');
            return;
        }

        $email = $this->input->post('email');
        $password = $this->input->post('password');

        $user = $this->User_model->login($email, $password);

        if ($user) {
            $session_data = array(
                'user_id' => $user->id,
                'user_nama' => $user->nama,
                'user_email' => $user->email,
                'user_role' => $user->role,
                'logged_in' => TRUE
            );
            $this->session->set_userdata($session_data);
            $this->session->set_flashdata('success', 'Selamat datang, ' . $user->nama . '!');
            redirect('dashboard');
        } else {
            $this->session->set_flashdata('error', 'Email atau password salah!');
            redirect('auth');
        }
    }

    public function register()
    {
        $this->form_validation->set_rules('nama', 'Nama', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('auth');
            return;
        }

        $email = $this->input->post('email');

        if ($this->User_model->email_exists($email)) {
            $this->session->set_flashdata('error', 'Email sudah terdaftar!');
            redirect('auth');
            return;
        }

        $data = array(
            'nama' => $this->input->post('nama'),
            'email' => $email,
            'password' => $this->input->post('password'),
            'role' => 'warga'
        );

        $user_id = $this->User_model->register($data);

        if ($user_id) {
            $this->session->set_flashdata('success', 'Registrasi berhasil! Silakan login.');
            redirect('auth');
        } else {
            $this->session->set_flashdata('error', 'Registrasi gagal!');
            redirect('auth');
        }
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth');
    }
}
