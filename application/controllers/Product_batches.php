<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Product_batches extends MY_Controller {

    public function __construct()
    {
        parent::__construct();

        if(!$this->session->userdata('user_id'))
        {
            redirect('auth');
        }

        $this->load->model('Product_batch_model');
    }

    public function index()
    {
        $data['batches'] = $this->Product_batch_model->getAll();

        $this->render('product_batches/index',$data);
    }

    public function create()
    {
        if($this->input->post())
        {
            $qty = $this->input->post('quantity');

            $data = array(
                'product_id' => $this->input->post('product_id'),
                'batch_number' => $this->input->post('batch_number'),
                'manufacturing_date' => $this->input->post('manufacturing_date'),
                'expiration_date' => $this->input->post('expiration_date'),
                'quantity' => $qty,
                'remaining_quantity' => $qty,
                'received_date' => date('Y-m-d'),
                'status' => 'Available'
            );

            $this->Product_batch_model->insert($data);

            redirect('product_batches');
        }

        $data['products'] = $this->Product_batch_model->getProducts();

        $this->render('product_batches/create',$data);
    }

    public function edit($id)
    {
        if($this->input->post())
        {
            $data = array(
                'batch_number' => $this->input->post('batch_number'),
                'manufacturing_date' => $this->input->post('manufacturing_date'),
                'expiration_date' => $this->input->post('expiration_date'),
                'quantity' => $this->input->post('quantity')
            );

            $this->Product_batch_model->update($id,$data);

            redirect('product_batches');
        }

        $data['batch'] = $this->Product_batch_model->getById($id);
        $data['products'] = $this->Product_batch_model->getProducts();

        $this->render('product_batches/edit', $data);
    }

    public function delete($id)
    {
        $this->Product_batch_model->delete($id);

        redirect('product_batches');
    }
}