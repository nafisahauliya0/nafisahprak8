<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan_model extends CI_Model {

    private $table = 'laporan';

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->helper('url');
    }

    public function get_all($filters = array())
    {
        $this->db->select('laporan.*, users.nama as pelapor_nama');
        $this->db->join('users', 'users.id = laporan.user_id', 'left');

        if (!empty($filters['status']) && $filters['status'] !== 'all') {
            $this->db->where('laporan.status', $filters['status']);
        }
        if (!empty($filters['kategori']) && $filters['kategori'] !== 'all') {
            $this->db->where('laporan.kategori', $filters['kategori']);
        }
        if (!empty($filters['user_id'])) {
            $this->db->where('laporan.user_id', $filters['user_id']);
        }

        $this->db->order_by('laporan.created_at', 'DESC');
        $query = $this->db->get($this->table);
        $results = $query->result();

        foreach ($results as $row) {
            if (!empty($row->foto)) {
                $row->foto_url = base_url('uploads/laporan/' . $row->foto);
            } else {
                $row->foto_url = null;
            }
        }

        return $results;
    }

    public function get_by_id($id)
    {
        $this->db->select('laporan.*, users.nama as pelapor_nama');
        $this->db->join('users', 'users.id = laporan.user_id', 'left');
        $this->db->where('laporan.id', $id);
        $query = $this->db->get($this->table);
        $row = $query->row();

        if ($row && !empty($row->foto)) {
            $row->foto_url = base_url('uploads/laporan/' . $row->foto);
        } elseif ($row) {
            $row->foto_url = null;
        }

        return $row;
    }

    public function insert($data)
    {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function update($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }

    public function delete($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete($this->table);
    }

    public function count_by_status($status = null)
    {
        if ($status) {
            $this->db->where('status', $status);
        }
        return $this->db->count_all_results($this->table);
    }

    public function count_all()
    {
        return $this->db->count_all($this->table);
    }
}
