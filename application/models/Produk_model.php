<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produk_model extends CI_Model {

    // Ambil semua data
    public function get_all()
    {
        return $this->db->get('produk')->result_array();
    }

    // Ambil 1 data berdasarkan ID
    public function get_by_id($id)
    {
        return $this->db->get_where('produk', ['id' => $id])->row_array();
    }

    // Simpan data baru
    public function insert_data()
    {
        $data = [
            'nama_produk' => $this->input->post('nama_produk'),
            'harga'       => $this->input->post('harga'),
            'deskripsi'   => $this->input->post('deskripsi')
        ];
        $this->db->insert('produk', $data);
    }

    // Update data
    public function update_data($id)
    {
        $data = [
            'nama_produk' => $this->input->post('nama_produk'),
            'harga'       => $this->input->post('harga'),
            'deskripsi'   => $this->input->post('deskripsi')
        ];
        $this->db->where('id', $id);
        $this->db->update('produk', $data);
    }

    // Hapus data
    public function delete_data($id)
    {
        $this->db->where('id', $id);
        $this->db->delete('produk');
    }
}
