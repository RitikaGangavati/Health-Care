<?php

class Staff extends CI_Controller{
    public function index(){
        if($this->session->userdata('role_id')!=2) redirect('login');
        $this->load->view('staff/dashboard');
    }
}

?>