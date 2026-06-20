<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Branch_model extends CI_Model {

    private $table = 'branches';

    public function getAll()
    {
        return $this->db
            ->order_by('branch_name','ASC')
            ->get($this->table)
            ->result();
    }

    public function getById($id)
    {
        return $this->db
            ->where('branch_id',$id)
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
            ->where('branch_id',$id)
            ->update($this->table,$data);
    }

    public function delete($id)
    {
        return $this->db
            ->where('branch_id',$id)
            ->delete($this->table);
    }
}