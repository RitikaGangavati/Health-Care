<?php
class DepartmentModel extends CI_Model {

public function getAll(){
    return $this->db->where('status',1)->get('departments')->result();
}

 public function insert($data){
   return $this->db->insert('departments',$data);
 }

 public function getById($id){
   return $this->db->where('id',$id)->get('departments')->row();
 }

 public function updateDept($id,$data){
   return $this->db->where('id',$id)->update('departments',$data);
 }

 public function deleteDept($id){
    return $this->db->where('id',$id)->update('departments',['status'=>0]);
}

//  public function deleteDept($id){
//    return $this->db->where('id',$id)->delete('departments');
//  }
 
}




?>