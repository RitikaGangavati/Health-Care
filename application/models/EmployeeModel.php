<?php

class EmployeeModel extends CI_Model {

public function getAll(){
 return $this->db
   ->select('employees.*, departments.dept_name, cities.city_name, states.state_name, countries.country_name')
   ->from('employees')
   ->join('departments','departments.id=employees.dept_id')
   ->join('countries','countries.id=employees.country_id')
   ->join('states','states.id=employees.state_id')
   ->join('cities','cities.id=employees.city_id')
   ->where('employees.status',1)
   ->get()->result();
}


 public function insert($data){
   return $this->db->insert('employees',$data);
 }

 public function getById($id){
   return $this->db->where('id',$id)->where('status',1)->get('employees')->row();
 }

 public function updateEmp($id,$data){
   return $this->db->where('id',$id)->update('employees',$data);
 }

 public function deleteEmp($id){
   return $this->db->where('id',$id)->update('employees',['status'=>0]);
 }
  public function getCountries(){
        return $this->db->where('status',1)->get('countries')->result();
  }

  public function getStatesByCountry($cid){
        return $this->db->where('country_id',$cid)->where('status',1)->get('states')->result();
  }

  public function getCitiesByState($sid){
        return $this->db->where('state_id',$sid)->where('status',1)->get('cities')->result();
  }

  public function filterEmployees($filters)
{
    $this->db->select('e.id,e.name,e.email,
                       d.dept_name,
                       c.country_name,
                       s.state_name,
                       ci.city_name,
                       e.status');
    $this->db->from('employees e');
    $this->db->join('departments d','d.id=e.dept_id');
    $this->db->join('countries c','c.id=e.country_id');
    $this->db->join('states s','s.id=e.state_id');
    $this->db->join('cities ci','ci.id=e.city_id');

    if(!empty($filters['dept_id']))
        $this->db->where('e.dept_id',$filters['dept_id']);

    if(!empty($filters['country_id']))
        $this->db->where('e.country_id',$filters['country_id']);

    if(!empty($filters['state_id']))
        $this->db->where('e.state_id',$filters['state_id']);

    if(!empty($filters['city_id']))
        $this->db->where('e.city_id',$filters['city_id']);

    // Status 1 / 0 filter
    if(isset($filters['status']) && $filters['status'] !== '')
        $this->db->where('e.status',$filters['status']);

    return $this->db->get()->result();
}





}
?>