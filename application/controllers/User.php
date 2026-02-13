<?php

class User extends CI_Controller{
    public function index(){
        if($this->session->userdata('role_id')!=3) redirect('login');
        $this->load->view('user/dashboard');
    }
}


?>