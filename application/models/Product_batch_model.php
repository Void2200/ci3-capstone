<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Product_batch_model extends CI_Model {

    private $table = 'product_batches';

    public function getAll()
    {
        $this->db->select('
            product_batches.*,
            products.product_name
        ');

        $this->db->from('product_batches');

        $this->db->join(
            'products',
            'products.product_id = product_batches.product_id'
        );

        return $this->db->get()->result();
    }

    public function getById($id)
    {
        return $this->db
            ->where('batch_id',$id)
            ->get($this->table)
            ->row();
    }

    public function getByProductAndBatch($product_id, $batch_number)
    {
        return $this->db
            ->where('product_id', $product_id)
            ->where('batch_number', $batch_number)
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
            ->where('batch_id',$id)
            ->update($this->table,$data);
    }

    public function delete($id)
    {
        return $this->db
            ->where('batch_id',$id)
            ->delete($this->table);
    }

    public function getProducts()
    {
        return $this->db
            ->where('status','Active')
            ->get('products')
            ->result();
    }
}