<?php

class CountryModel extends CI_Model {

 public function getAll(){
  return $this->db->where('status',1)->get('countries')->result();
 }
 public function getById($id){
 return $this->db->where('id',$id)->get('countries')->row();
}

 public function insert($data){
  return $this->db->insert('countries',$data);
 }

 public function updateCountry($id,$data){
  return $this->db->where('id',$id)->update('countries',$data);
 }

 public function deleteCountry($id){
  return $this->db->where('id',$id)->update('countries',['status'=>0]);
 }
}


?>