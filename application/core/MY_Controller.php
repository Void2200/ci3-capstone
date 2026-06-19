<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller {

    protected function render($view, $data = array())
    {
        $this->load->view('templates/header');
        $this->load->view('templates/navbar');
        $this->load->view('templates/sidebar');

        echo '<div class="content-wrapper">';
        echo '<section class="content">';

        $this->load->view($view, $data);

        echo '</section>';
        echo '</div>';

        $this->load->view('templates/footer');
    }
}