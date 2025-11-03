<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Prodi_model extends CI_Model {

    private $table = 'prodi'; 

    // CRUD: READ ALL (Mengembalikan array of objects)
    public function lihatData()
    {
        return $this->db->get($this->table)->result(); 
    }

    // QUERY: RESULT ARRAY (Mengembalikan array of associative arrays)
    public function metodeResultArray()
    {
        return $this->db->get($this->table)->result_array(); 
    }

    // application/models/Prodi_model.php

// ... kode sebelumnya ...

// QUERY: ROW (Mengembalikan satu baris data sebagai objek)
public function metodeRow($id)
{
    // PASTI SESUAI DENGAN SCHEMA TABEL ANDA (id_prodi)
    return $this->db->get_where('prodi', ['id_prodi' => $id])->row(); 
}
// ...

    // CRUD: CREATE
    public function simpan($data)
    {
        $this->db->insert($this->table, $data); 
    }

    // CRUD: READ BY ID
    public function getById($id)
    {
        return $this->db->get_where($this->table, ['id_prodi' => $id])->row(); 
    }

    // CRUD: UPDATE
    public function perbaharui($id, $data)
    {
        $this->db->where('id_prodi', $id); 
        $this->db->update($this->table, $data);
    }

    // CRUD: DELETE
    public function hapus($id)
    {
        $this->db->delete($this->table, ['id_prodi' => $id]); 
    }
}