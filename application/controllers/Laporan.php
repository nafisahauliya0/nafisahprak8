<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Laporan_model');
        $this->load->helper(array('url', 'form'));
        $this->load->library(array('form_validation', 'upload', 'session'));

        // Cek login
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
    }

    /**
     * Daftar semua laporan
     */
    public function index()
    {
        $filters = array(
            'status' => $this->input->get('status'),
            'kategori' => $this->input->get('kategori')
        );

        $data['title'] = 'Daftar Laporan';
        $data['laporan_list'] = $this->Laporan_model->get_all($filters);
        $data['filter_status'] = $this->input->get('status') ?: 'all';
        $data['filter_kategori'] = $this->input->get('kategori') ?: 'all';

        $this->load->view('templates/header', $data);
        $this->load->view('laporan/index', $data);
        $this->load->view('templates/footer');
    }

    /**
     * Form create laporan baru
     */
    public function create()
    {
        $data['title'] = 'Buat Laporan Baru';
        $data['laporan'] = null;
        $data['form_action'] = base_url('laporan/store');

        $this->load->view('templates/header', $data);
        $this->load->view('laporan/form', $data);
        $this->load->view('templates/footer');
    }

    /**
     * Simpan laporan baru (CRUD + upload dalam 1 submit)
     */
    public function store()
    {
        $this->form_validation->set_rules('judul', 'Judul', 'required|max_length[255]');
        $this->form_validation->set_rules('deskripsi', 'Deskripsi', 'required');
        $this->form_validation->set_rules('kategori', 'Kategori', 'required');
        $this->form_validation->set_rules('lokasi', 'Lokasi', 'required');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('laporan/create');
            return;
        }

        $data = array(
            'user_id' => $this->session->userdata('user_id'),
            'judul' => $this->input->post('judul'),
            'deskripsi' => $this->input->post('deskripsi'),
            'kategori' => $this->input->post('kategori'),
            'lokasi' => $this->input->post('lokasi'),
            'status' => 'diajukan'
        );

        // Upload foto dalam 1 submit yang sama
        if (!empty($_FILES['foto']['name'])) {
            $upload_result = $this->_upload_foto();
            if ($upload_result['status']) {
                $data['foto'] = $upload_result['file_name'];
            } else {
                $this->session->set_flashdata('error', $upload_result['error']);
                redirect('laporan/create');
                return;
            }
        }

        $id = $this->Laporan_model->insert($data);

        if ($id) {
            $this->session->set_flashdata('success', 'Laporan berhasil dibuat!');
            redirect('laporan');
        } else {
            $this->session->set_flashdata('error', 'Gagal membuat laporan!');
            redirect('laporan/create');
        }
    }

    /**
     * Detail laporan
     */
    public function show($id)
    {
        $laporan = $this->Laporan_model->get_by_id($id);
        if (!$laporan) {
            show_404();
            return;
        }

        $data['title'] = $laporan->judul;
        $data['laporan'] = $laporan;

        $this->load->view('templates/header', $data);
        $this->load->view('laporan/show', $data);
        $this->load->view('templates/footer');
    }

    /**
     * Form edit laporan
     */
    public function edit($id)
    {
        $laporan = $this->Laporan_model->get_by_id($id);
        if (!$laporan) {
            show_404();
            return;
        }

        $data['title'] = 'Edit Laporan';
        $data['laporan'] = $laporan;
        $data['form_action'] = base_url('laporan/update/' . $id);

        $this->load->view('templates/header', $data);
        $this->load->view('laporan/form', $data);
        $this->load->view('templates/footer');
    }

    /**
     * Update laporan (CRUD + upload dalam 1 submit)
     */
    public function update($id)
    {
        $laporan = $this->Laporan_model->get_by_id($id);
        if (!$laporan) {
            show_404();
            return;
        }

        $this->form_validation->set_rules('judul', 'Judul', 'required|max_length[255]');
        $this->form_validation->set_rules('deskripsi', 'Deskripsi', 'required');
        $this->form_validation->set_rules('kategori', 'Kategori', 'required');
        $this->form_validation->set_rules('lokasi', 'Lokasi', 'required');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('laporan/edit/' . $id);
            return;
        }

        $data = array(
            'judul' => $this->input->post('judul'),
            'deskripsi' => $this->input->post('deskripsi'),
            'kategori' => $this->input->post('kategori'),
            'lokasi' => $this->input->post('lokasi'),
            'status' => $this->input->post('status') ?: $laporan->status
        );

        // Upload foto baru dalam 1 submit yang sama
        if (!empty($_FILES['foto']['name'])) {
            // Hapus foto lama
            if ($laporan->foto) {
                $old_path = './uploads/laporan/' . $laporan->foto;
                if (file_exists($old_path)) {
                    unlink($old_path);
                }
            }

            $upload_result = $this->_upload_foto();
            if ($upload_result['status']) {
                $data['foto'] = $upload_result['file_name'];
            } else {
                $this->session->set_flashdata('error', $upload_result['error']);
                redirect('laporan/edit/' . $id);
                return;
            }
        }

        $result = $this->Laporan_model->update($id, $data);

        if ($result) {
            $this->session->set_flashdata('success', 'Laporan berhasil diupdate!');
            redirect('laporan');
        } else {
            $this->session->set_flashdata('error', 'Gagal update laporan!');
            redirect('laporan/edit/' . $id);
        }
    }

    /**
     * Hapus laporan
     */
    public function delete($id)
    {
        $laporan = $this->Laporan_model->get_by_id($id);
        if (!$laporan) {
            $this->session->set_flashdata('error', 'Laporan tidak ditemukan!');
            redirect('laporan');
            return;
        }

        // Hapus foto jika ada
        if ($laporan->foto) {
            $path = './uploads/laporan/' . $laporan->foto;
            if (file_exists($path)) {
                unlink($path);
            }
        }

        $result = $this->Laporan_model->delete($id);

        if ($result) {
            $this->session->set_flashdata('success', 'Laporan berhasil dihapus!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus laporan!');
        }
        redirect('laporan');
    }

    /**
     * Private: upload foto
     */
    private function _upload_foto()
    {
        $upload_path = './uploads/laporan/';

        if (!is_dir($upload_path)) {
            mkdir($upload_path, 0777, true);
        }

        $original_name = $_FILES['foto']['name'];
        $sanitized = preg_replace('/[^A-Za-z0-9._-]/', '_', $original_name);
        $file_name = time() . '_' . $sanitized;

        $config['upload_path'] = $upload_path;
        $config['allowed_types'] = 'jpg|jpeg|png|gif';
        $config['max_size'] = 5120; // 5MB
        $config['file_name'] = $file_name;
        $config['overwrite'] = FALSE;

        $this->upload->initialize($config);

        if ($this->upload->do_upload('foto')) {
            $upload_data = $this->upload->data();
            return array('status' => TRUE, 'file_name' => $upload_data['file_name']);
        } else {
            return array('status' => FALSE, 'error' => $this->upload->display_errors('', ''));
        }
    }
}
