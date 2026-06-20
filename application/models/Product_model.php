<?php

class Product_model extends CI_Model {

    private $table = 'products';

    public function getAll()
    {
        $this->db->select('
            products.*,
            categories.category_name,
            suppliers.supplier_name
        ');

        $this->db->from('products');

        $this->db->join(
            'categories',
            'categories.category_id = products.category_id',
            'left'
        );

        $this->db->join(
            'suppliers',
            'suppliers.supplier_id = products.supplier_id',
            'left'
        );

        return $this->db->get()->result();
    }

    public function getById($id)
    {
        return $this->db
            ->where('product_id',$id)
            ->get('products')
            ->row();
    }

    public function insert($data)
    {
        return $this->db->insert($this->table,$data);
    }

    public function update($id,$data)
    {
        return $this->db
            ->where('product_id',$id)
            ->update($this->table,$data);
    }

    public function delete($id)
    {
        return $this->db
            ->where('product_id',$id)
            ->delete($this->table);
    }

    public function getCategories()
    {
        return $this->db->get('categories')->result();
    }

    public function getSuppliers()
    {
        return $this->db->get('suppliers')->result();
    }

    public function getByBarcode($barcode)
    {
    return $this->db
        ->where('barcode', $barcode)
        ->get($this->table)
        ->row();
    }

    public function getActiveProducts()
    {
    return $this->db
        ->where('status', 'Active')
        ->get($this->table)
        ->result();
    }

    public function countProducts()
    {
    return $this->db->count_all($this->table);
    }
}