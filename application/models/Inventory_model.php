<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Inventory_model extends CI_Model {

    public function getProducts()
    {
        return $this->db
            ->where('status','Active')
            ->get('products')
            ->result();
    }

    public function getWarehouses()
    {
        return $this->db
            ->where('status','Active')
            ->get('warehouses')
            ->result();
    }

    public function getBranches()
    {
        return $this->db
            ->where('status','Active')
            ->get('branches')
            ->result();
    }

    public function receiveStock()
    {
        $data = array(
            'warehouse_id' =>
                $this->input->post('warehouse_id'),

            'product_id' =>
                $this->input->post('product_id'),

            'quantity' =>
                $this->input->post('quantity')
        );

        $existing = $this->db
            ->where('warehouse_id',$data['warehouse_id'])
            ->where('product_id',$data['product_id'])
            ->get('warehouse_inventory')
            ->row();

        if($existing)
        {
            $this->db->set(
                'quantity',
                'quantity + '.$data['quantity'],
                FALSE
            );

            $this->db->where(
                'warehouse_inventory_id',
                $existing->warehouse_inventory_id
            );

            $this->db->update(
                'warehouse_inventory'
            );
        }
        else
        {
            $this->db->insert(
                'warehouse_inventory',
                $data
            );
        }
    }

    public function transferStock()
    {
        $warehouse_id =
            $this->input->post('warehouse_id');

        $branch_id =
            $this->input->post('branch_id');

        $product_id =
            $this->input->post('product_id');

        $quantity =
            $this->input->post('quantity');

        $this->db->set(
            'quantity',
            'quantity - '.$quantity,
            FALSE
        );

        $this->db->where(
            'warehouse_id',
            $warehouse_id
        );

        $this->db->where(
            'product_id',
            $product_id
        );

        $this->db->update(
            'warehouse_inventory'
        );

        $existing = $this->db
            ->where('branch_id',$branch_id)
            ->where('product_id',$product_id)
            ->get('branch_inventory')
            ->row();

        if($existing)
        {
            $this->db->set(
                'quantity',
                'quantity + '.$quantity,
                FALSE
            );

            $this->db->where(
                'branch_inventory_id',
                $existing->branch_inventory_id
            );

            $this->db->update(
                'branch_inventory'
            );
        }
        else
        {
            $this->db->insert(
                'branch_inventory',
                array(
                    'branch_id'=>$branch_id,
                    'product_id'=>$product_id,
                    'quantity'=>$quantity
                )
            );
        }
    }

    public function getWarehouseInventory()
    {
        $this->db->select('
            warehouse_inventory.*,
            products.product_name,
            warehouses.warehouse_name
        ');

        $this->db->from(
            'warehouse_inventory'
        );

        $this->db->join(
            'products',
            'products.product_id=
            warehouse_inventory.product_id'
        );

        $this->db->join(
            'warehouses',
            'warehouses.warehouse_id=
            warehouse_inventory.warehouse_id'
        );

        return $this->db->get()->result();
    }

    public function getBranchInventory()
    {
        $this->db->select('
            branch_inventory.*,
            products.product_name,
            branches.branch_name
        ');

        $this->db->from(
            'branch_inventory'
        );

        $this->db->join(
            'products',
            'products.product_id=
            branch_inventory.product_id'
        );

        $this->db->join(
            'branches',
            'branches.branch_id=
            branch_inventory.branch_id'
        );

        return $this->db->get()->result();
    }
}