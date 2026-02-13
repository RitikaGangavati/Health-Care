<?php
class Admin extends CI_Controller {

 
    public function index(){
        if($this->session->userdata('role_id')!=1) redirect('login');
        $this->load->view('admin/dashboard');
    }
}

    // public function index(){
    //     $data['users'] = $this->UserModel->getAllUsers();   // only status=1 users
    //     $this->load->view('admin/dashboard',$data);
    // }

    // public function add(){
    //     $this->load->view('admin/add_user');
    // }

    // public function save_user(){
    //     $data = [
    //         'name'=>$this->input->post('name'),
    //         'email'=>$this->input->post('email'),
    //         'password'=>password_hash($this->input->post('password'),PASSWORD_DEFAULT),
    //         'role'=>$this->input->post('role'),
    //         'status'=>1
    //     ];
    //     $this->UserModel->insertUser($data);
    //     redirect('admin');
    // }

    // public function edit($id){
    //     $data['user'] = $this->UserModel->getUserById($id);   // only active
    //     if(!$data['user']) redirect('admin');
    //     $this->load->view('admin/edit_user',$data);
    // }

    // public function update(){
    //     $id = $this->input->post('id');
    //     $data = [
    //         'name'=>$this->input->post('name'),
    //         'email'=>$this->input->post('email'),
    //         'role'=>$this->input->post('role')
    //     ];
    //     $this->UserModel->updateUser($id,$data);
    //     redirect('admin');
    // }

    // public function delete($id){
    //     $this->UserModel->softDelete($id);   // status=0
    //     redirect('admin');
    // }

