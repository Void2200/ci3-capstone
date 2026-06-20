<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Branches extends MY_Controller {

    public function __construct()
    {
        parent::__construct();

        if(!$this->session->userdata('user_id'))
        {
            redirect('auth');
        }

        $this->load->model('Branch_model');
    }

    public function index()
    {
        $data['branches'] = $this->Branch_model->getAll();

        $this->render('branches/index', $data);
    }

    public function create()
    {
        if($this->input->post())
        {
            $data = array(
                'branch_name' => $this->input->post('branch_name'),
                'branch_code' => $this->input->post('branch_code'),
                'address' => $this->input->post('address'),
                'contact_number' => $this->input->post('contact_number'),
                'manager_name' => $this->input->post('manager_name'),
                'status' => $this->input->post('status')
            );

            $this->Branch_model->insert($data);

            redirect('branches');
        }

        $this->render('branches/create');
    }

    public function edit($id)
    {
        if($this->input->post())
        {
            $data = array(
                'branch_name' => $this->input->post('branch_name'),
                'branch_code' => $this->input->post('branch_code'),
                'address' => $this->input->post('address'),
                'contact_number' => $this->input->post('contact_number'),
                'manager_name' => $this->input->post('manager_name'),
                'status' => $this->input->post('status')
            );

            $this->Branch_model->update($id,$data);

            redirect('branches');
        }

        $data['branch'] = $this->Branch_model->getById($id);

        $this->render('branches/edit', $data);
    }

    public function delete($id)
    {
        $this->Branch_model->delete($id);

        redirect('branches');
    }
}