<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
    }

    public function index()
    {
        // if already logged in redirect
        if ($this->session->userdata('logged_in')) {
            redirect('dashboard');
        }

        $this->load->view('auth/login'); 
        // IMPORTANT: updated path for your new UI folder
    }

    public function login()
    {
        $username = $this->input->post('username');
        $password = md5($this->input->post('password'));

        $user = $this->db
            ->where('username', $username)
            ->where('password', $password)
            ->get('users')
            ->row();

        if ($user) {

            $user_role = strtolower(trim($user->role));

            $session = array(
                'user_id'   => $user->user_id,
                'fullname'  => $user->fullname,
                'role'      => $user_role,
                'logged_in' => TRUE
            );

            $this->session->set_userdata($session);

            if ($user_role == 'admin') {
                redirect('dashboard');
            } elseif (strpos($user_role, 'clerk') !== false) {
                redirect('inventory_clerk/inventory');
            } elseif (strpos($user_role, 'cashier') !== false) {
                redirect('pos');
            } else {
                redirect('dashboard');
            }

        } else {

            $this->session->set_flashdata('error', 'Invalid username or password');
            redirect('auth');
        }
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth');
    }
}