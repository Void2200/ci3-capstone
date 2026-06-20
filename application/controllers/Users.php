<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Users extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->model('Branch_model');

        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }

        if ($this->session->userdata('role') != 'admin') {
            show_error('Unauthorized Access', 403);
        }
    }

    public function index()
    {
        $data['users'] = $this->User_model->get_all_users();
        $this->render('users/index', $data);
    }

    public function create()
    {
        $data['branches'] = $this->Branch_model->getAll();
        $this->render('users/create', $data);
    }

    public function store()
    {
        $branch_id = $this->input->post('branch_id');

        $data = [
            'fullname'  => $this->input->post('fullname'),
            'username'  => $this->input->post('username'),
            'password'  => md5($this->input->post('password')),
            'role'      => strtolower($this->input->post('role')),
            'branch_id' => $branch_id ? intval($branch_id) : null,
        ];

        $this->User_model->insert_user($data);
        $this->session->set_flashdata('success', 'User successfully created.');
        redirect('users');
    }

    public function edit($id)
    {
        $data['user'] = $this->User_model->get_user($id);
        $data['branches'] = $this->Branch_model->getAll();
        $this->render('users/edit', $data);
    }

    public function update($id)
    {
        $branch_id = $this->input->post('branch_id');

        $data = [
            'fullname'  => $this->input->post('fullname'),
            'username'  => $this->input->post('username'),
            'role'      => strtolower($this->input->post('role')),
            'branch_id' => $branch_id ? intval($branch_id) : null,
        ];

        if ($this->input->post('password')) {
            $data['password'] = md5($this->input->post('password'));
        }

        $this->User_model->update_user($id, $data);
        $this->session->set_flashdata('success', 'User successfully updated.');
        redirect('users');
    }

    public function delete($id)
    {
        $this->User_model->delete_user($id);
        $this->session->set_flashdata('success', 'User successfully deleted.');
        redirect('users');
    }
}
