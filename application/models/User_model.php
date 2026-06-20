<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    public function get_all_users()
    {
        return $this->db
            ->select('users.*, branches.branch_name')
            ->from('users')
            ->join('branches', 'branches.branch_id = users.branch_id', 'left')
            ->order_by('fullname', 'ASC')
            ->get()
            ->result();
    }

    public function insert_user($data)
    {
        return $this->db->insert('users', $data);
    }

    public function get_user($id)
    {
        return $this->db->where('user_id', $id)->get('users')->row();
    }

    public function update_user($id, $data)
    {
        return $this->db->where('user_id', $id)->update('users', $data);
    }

    public function delete_user($id)
    {
        return $this->db->where('user_id', $id)->delete('users');
    }
}
