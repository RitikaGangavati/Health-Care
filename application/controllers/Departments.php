<?php

defined('BASEPATH') OR exit('No direct script access allowed');
class Departments extends CI_Controller {

    public function __construct(){
        parent::__construct();
        if($this->session->userdata('role_id')!=1) redirect('login');
        $this->load->model('DepartmentModel');
    }

    public function index(){
        $data['depts'] = $this->DepartmentModel->getAll();
        $this->load->view('admin/departments',$data);
    }

    public function add(){
        $this->load->view('admin/add_department');
    }

    public function edit($id){
        $data['edit'] = $this->DepartmentModel->getById($id);
        $this->load->view('admin/add_department',$data);
    }

    public function store(){
        $this->DepartmentModel->insert([
            'dept_name'=>$this->input->post('dept_name')
        ]);
        redirect('departments');
    }

    public function update(){
        $this->DepartmentModel->updateDept(
            $this->input->post('id'),
            ['dept_name'=>$this->input->post('dept_name')]
        );
        redirect('departments');
    }

    public function delete($id){
        $this->DepartmentModel->deleteDept($id);
        redirect('departments');
    }
}


?>