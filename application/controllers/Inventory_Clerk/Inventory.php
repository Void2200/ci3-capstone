<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Inventory extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Inventory_model');

        if(!$this->session->userdata('logged_in'))
        {
            redirect('auth');
        }
    }

    public function index()
    {
        $data['products'] = $this->Inventory_model->getProducts();
        $this->render('inventory_clerk/inventory/index', $data);
    }

    public function create()
    {
        $this->render('inventory_clerk/inventory/create');
    }

    public function store()
    {
        $data = [
            'barcode' => $this->input->post('barcode'),
            'name'    => $this->input->post('name'),
            'price'   => $this->input->post('price'),
            'stock'   => $this->input->post('stock')
        ];

        $this->Inventory_model->insert_product($data);
        redirect('inventory');
    }

    public function edit($id)
    {
        $data['product'] = $this->Inventory_model->get_product($id);
        $this->render('inventory_clerk/inventory/edit', $data);
    }

    public function update($id)
    {
        $data = [
            'barcode' => $this->input->post('barcode'),
            'name'    => $this->input->post('name'),
            'price'   => $this->input->post('price'),
            'stock'   => $this->input->post('stock')
        ];

        $this->Inventory_model->update_product($id, $data);
        redirect('inventory_clerk/inventory');
    }

    public function delete($id)
    {
        $this->Inventory_model->delete_product($id);
        redirect('inventory_clerk/inventory');
    }
}