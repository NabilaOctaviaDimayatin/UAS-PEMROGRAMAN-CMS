<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produk extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Produk_model');
        $this->load->helper('url'); // agar base_url() dan site_url() bisa dipakai
    }

    // Halaman Utama / Daftar Produk
    public function index()
    {
        $data['semua_produk'] = $this->Produk_model->get_all();
        $this->load->view('list_produk', $data);
    }

    // Halaman Tambah Produk
    public function tambah()
    {
        $this->load->view('tambah_produk');
    }

    // Proses Simpan Produk
    public function simpan()
    {
        $this->Produk_model->insert_data();
        redirect(site_url('produk'));
    }

    // Halaman Edit Produk
    public function edit($id)
    {
        $data['produk'] = $this->Produk_model->get_by_id($id);
        $this->load->view('edit_produk', $data);
    }

    // Proses Update Produk
    public function update($id)
    {
        $this->Produk_model->update_data($id);
        redirect(site_url('produk'));
    }

    // Proses Hapus Produk
    public function hapus($id)
    {
        $this->Produk_model->delete_data($id);
        redirect(site_url('produk'));
    }
}
