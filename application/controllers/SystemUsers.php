<?php

class SystemUsers extends CI_Controller {

 public function __construct(){
    parent::__construct();
    if($this->session->userdata('role_id')!=1) redirect('login');
    $this->load->model('UserModel');
 }

 public function index(){
    $data['users'] = $this->UserModel->getAllUsers();
    $this->load->view('admin/system_users',$data);
 }

    public function add(){
       $data['roles'] = $this->db->where('status',1)->get('roles')->result();
    $this->load->view('admin/system_user_add',$data);

    }

   public function edit($id){
        $data['user'] = $this->UserModel->getUserById($id);   // only active
        $data['roles'] = $this->db->where('status',1)->get('roles')->result();

        if(!$data['user']) redirect('admin');
        $this->load->view('admin/system_user_edit',$data);
    }
     public function save_user(){
        $data = [
            'name'=>$this->input->post('name'),
            'email'=>$this->input->post('email'),
            'password'=>password_hash($this->input->post('password'),PASSWORD_DEFAULT),
            'role_id'=>$this->input->post('role_id'),
            'status'=>1
        ];
        $this->UserModel->insertUser($data);
        redirect('systemusers');
    }

public function getEditModal($id){
   $data['user']  = $this->UserModel->getById($id);
   $data['roles'] = $this->UserModel->getRoles();
   $this->load->view('admin/user_edit_modal',$data);
}

public function update(){
   $id = $this->input->post('id');

   $this->UserModel->updateUser($id,[
     'name'=>$this->input->post('name'),
     'email'=>$this->input->post('email'),
     'role_id'=>$this->input->post('role_id')
   ]);
}



 public function delete($id){
    $this->UserModel->softDelete($id);
    redirect('systemusers');
 }
}



?>