<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Warehouses extends MY_Controller {

    public function __construct()
    {
        parent::__construct();

        if(!$this->session->userdata('user_id'))
        {
            redirect('auth');
        }

        $this->load->model('Warehouse_model');
    }

    public function index()
    {
        $data['warehouses'] = $this->Warehouse_model->getAll();

        $this->render('warehouses/index',$data);
    }

    public function create()
    {
        if($this->input->post())
        {
            $data = array(
                'warehouse_name' => $this->input->post('warehouse_name'),
                'warehouse_code' => $this->input->post('warehouse_code'),
                'location' => $this->input->post('location'),
                'contact_person' => $this->input->post('contact_person'),
                'contact_number' => $this->input->post('contact_number'),
                'status' => $this->input->post('status')
            );

            $this->Warehouse_model->insert($data);

            redirect('warehouses');
        }

        $this->render('warehouses/create');
    }

    public function edit($id)
    {
        if($this->input->post())
        {
            $data = array(
                'warehouse_name' => $this->input->post('warehouse_name'),
                'warehouse_code' => $this->input->post('warehouse_code'),
                'location' => $this->input->post('location'),
                'contact_person' => $this->input->post('contact_person'),
                'contact_number' => $this->input->post('contact_number'),
                'status' => $this->input->post('status')
            );

            $this->Warehouse_model->update($id,$data);

            redirect('warehouses');
        }

        $data['warehouse'] = $this->Warehouse_model->getById($id);

        $this->render('warehouses/edit', $data);
    }

    public function delete($id)
    {
        $this->Warehouse_model->delete($id);

        redirect('warehouses');
    }
}