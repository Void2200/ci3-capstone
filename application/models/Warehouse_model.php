<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Warehouse_model extends CI_Model {

    private $table = 'warehouses';

    public function getAll()
    {
        return $this->db
            ->order_by('warehouse_name','ASC')
            ->get($this->table)
            ->result();
    }

    public function getById($id)
    {
        return $this->db
            ->where('warehouse_id',$id)
            ->get($this->table)
            ->row();
    }

    public function insert($data)
    {
        return $this->db->insert($this->table,$data);
    }

    public function update($id,$data)
    {
        return $this->db
            ->where('warehouse_id',$id)
            ->update($this->table,$data);
    }

    public function delete($id)
    {
        return $this->db
            ->where('warehouse_id',$id)
            ->delete($this->table);
    }
}