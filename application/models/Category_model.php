<?php
class Category_model extends CI_Model {

    private $table = 'categories';

    public function getAll()
    {
        return $this->db->get($this->table)->result();
    }

    public function getById($id)
    {
        return $this->db
                    ->where('category_id', $id)
                    ->get($this->table)
                    ->row();
    }

    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function update($id, $data)
    {
        return $this->db
                    ->where('category_id', $id)
                    ->update($this->table, $data);
    }

    public function delete($id)
    {
        return $this->db
                    ->where('category_id', $id)
                    ->delete($this->table);
    }
}