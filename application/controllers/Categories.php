<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Categories extends MY_Controller {

    public function __construct()
    {
        parent::__construct();

        if(!$this->session->userdata('user_id'))
        {
            redirect('auth');
        }

        $this->load->model('Category_model');
    }

    public function index()
    {
        $data['categories'] = $this->Category_model->getAll();

        $this->render('categories/index', $data);
    }

    public function create()
    {
        if($this->input->post())
        {
            $data = [
                'category_name' => $this->input->post('category_name'),
                'description'   => $this->input->post('description')
            ];

            $this->Category_model->insert($data);

            redirect('categories');
        }

        $this->render('categories/create');
    }

    public function edit($id)
    {
        if($this->input->post())
        {
            $data = [
                'category_name' => $this->input->post('category_name'),
                'description'   => $this->input->post('description')
            ];

            $this->Category_model->update($id, $data);

            redirect('categories');
        }

        $data['category'] = $this->Category_model->getById($id);

        $this->render('categories/edit', $data);
    }

    public function delete($id)
    {
        $this->Category_model->delete($id);

        redirect('categories');
    }
}