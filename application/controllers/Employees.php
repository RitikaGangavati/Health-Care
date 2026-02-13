<?php

class Employees extends CI_Controller{

    public function __construct(){
        parent::__construct();
        if($this->session->userdata('role_id')!=2) redirect('login');
        $this->load->model(['EmployeeModel','DepartmentModel']);
    }

    public function index(){
   $data['emps'] = $this->EmployeeModel->getAll();
   $this->load->view('staff/employees',$data);
}

public function add(){
   $data['depts'] = $this->DepartmentModel->getAll();
      $data['countries'] = $this->EmployeeModel->getCountries();
   $this->load->view('staff/add_employee',$data);
}
public function getStates($cid){
    $states = $this->EmployeeModel->getStatesByCountry($cid);
    echo "<option value=''>Select State</option>";
    foreach($states as $s){
        echo "<option value='{$s->id}'>{$s->state_name}</option>";
    }
}

public function getCities($sid){
    $cities = $this->EmployeeModel->getCitiesByState($sid);
    echo "<option value=''>Select City</option>";
    foreach($cities as $c){
        echo "<option value='{$c->id}'>{$c->city_name}</option>";
    }
}


public function edit($id){
   $data['edit'] = $this->EmployeeModel->getById($id);
   $data['depts']= $this->DepartmentModel->getAll();
    $data['countries'] = $this->EmployeeModel->getCountries(); 
   $this->load->view('staff/add_employee',$data);
}

public function store(){
 $data = [
      'name'=>$this->input->post('name'),
      'email'=>$this->input->post('email'),
      'dept_id'=> $this->input->post('dept_id'),
      'country_id'=>$this->input->post('country_id'),
      'state_id'=>$this->input->post('state_id'),
      'city_id'=>$this->input->post('city_id'),
      'status'=>1
    ];
    $this->EmployeeModel->insert($data);
    redirect('employees');
}

public function update(){
   $id = $this->input->post('id');

   $data = [
     'name'=>$this->input->post('name'),
     'email'=>$this->input->post('email'),
     'dept_id'=>$this->input->post('dept_id'),
     'country_id'=>$this->input->post('country_id'),
     'state_id'=>$this->input->post('state_id'),
     'city_id'=>$this->input->post('city_id'),
     'status'=>1
   ];

   $this->EmployeeModel->updateEmp($id,$data);

   echo "OK";   // important for ajax
}


public function getEditModal($id){
   $data['edit']      = $this->EmployeeModel->getById($id);
   $data['depts']     = $this->DepartmentModel->getAll();
   $data['countries'] = $this->EmployeeModel->getCountries();
   $this->load->view('staff/employee_edit_modal',$data);
}


public function filter()
{
    $filters = $this->input->post();

    $data['employees'] = $this->EmployeeModel->filterEmployees($filters);
    $data['departments'] = $this->db->where('status',1)->get('departments')->result();
    $data['countries']   = $this->db->where('status',1)->get('countries')->result();

    $this->load->view('staff/employee_filter_view',$data);
}

 public function delete($id){
    $this->EmployeeModel->deleteEmp($id);
    redirect('employees');
 }



}
?>