<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Suppliers extends MY_Controller {

    public function __construct()
    {
        parent::__construct();

        if(!$this->session->userdata('user_id'))
        {
            redirect('auth');
        }

        $this->load->model('Supplier_model');
    }

    public function index()
    {
        $data['suppliers'] = $this->Supplier_model->getAll();

        $this->render('suppliers/index',$data);
    }

    public function create()
    {
        if($this->input->post())
        {
            $data = [
                'supplier_name' => $this->input->post('supplier_name'),
                'contact_person' => $this->input->post('contact_person'),
                'contact_number' => $this->input->post('contact_number'),
                'email' => $this->input->post('email'),
                'address' => $this->input->post('address'),
                'status' => $this->input->post('status')
            ];

            $this->Supplier_model->insert($data);

            redirect('suppliers');
        }

        $this->render('suppliers/create');
    }

    public function edit($id)
    {
        if($this->input->post())
        {
            $data = [
                'supplier_name' => $this->input->post('supplier_name'),
                'contact_person' => $this->input->post('contact_person'),
                'contact_number' => $this->input->post('contact_number'),
                'email' => $this->input->post('email'),
                'address' => $this->input->post('address'),
                'status' => $this->input->post('status')
            ];

            $this->Supplier_model->update($id,$data);

            redirect('suppliers');
        }

        $data['supplier'] = $this->Supplier_model->getById($id);

        $this->render('suppliers/edit',$data);
    }

    public function delete($id)
    {
        $this->Supplier_model->delete($id);

        redirect('suppliers');
    }
}