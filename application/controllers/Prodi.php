<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Prodi extends CI_Controller 
{

    public function __construct() {
        parent::__construct();
        $this->load->model('Prodi_model'); 
    }

    // [CRUD: READ ALL] URL: .../prodi/index
    public function index() {
        $data['prodi'] = $this->Prodi_model->lihatData();
        $this->load->view('prodi/prodi_view', $data); 
    }

    // [QUERY: RESULT ARRAY] URL: .../prodi/prodi_result_array
    public function prodi_result_array() {
        $data['resultarray'] = $this->Prodi_model->metodeResultArray();
        $this->load->view('prodi/prodi_resultarray_view', $data);
    }
    
    // application/controllers/Prodi.php

// ... kode sebelumnya ...

// [QUERY: ROW] URL: .../prodi/prodi_row/ID
public function prodi_row($id)
{
    // HATI-HATI: Pastikan nama key array adalah 'row' (huruf kecil)
    $data['row'] = $this->Prodi_model->metodeRow($id); 
    
    $this->load->view('prodi/prodi_row_view', $data);
}

// ... kode selanjutnya ...

    // [CRUD: CREATE] URL: .../prodi/tambah
    public function tambah()
    {
        $this->load->view('prodi/prodi_tambah');
    }

    // [CRUD: CREATE/POST] URL: .../prodi/simpan
    public function simpan()
    {
        $data = [
            'kode_prodi' => $this->input->post('kode_prodi'),
            'nama_prodi' => $this->input->post('nama_prodi')
        ];
        $this->Prodi_model->simpan($data); 
        redirect('prodi'); 
    }

    // [CRUD: UPDATE] URL: .../prodi/edit/ID
    public function edit($id)
    {
        $data['prodi'] = $this->Prodi_model->getById($id); 
        $this->load->view('prodi/prodi_edit', $data);
    }

    // [CRUD: UPDATE/POST] URL: .../prodi/perbaharui/ID
    public function perbaharui($id)
    {
        $data = [
            'kode_prodi' => $this->input->post('kode_prodi'),
            'nama_prodi' => $this->input->post('nama_prodi')
        ];
        $this->Prodi_model->perbaharui($id, $data); 
        redirect('prodi');
    }

    // [CRUD: DELETE] URL: .../prodi/hapus/ID
    public function hapus ($id) {
        $this->Prodi_model->hapus($id); 
        redirect('prodi');
    }
}