<?php

class CityModel extends CI_Model {

 public function getAll(){
  return $this->db
    ->select('cities.*, states.state_name, countries.country_name')
    ->from('cities')
    ->join('states','states.id = cities.state_id')
    ->join('countries','countries.id = cities.country_id')
    ->where('cities.status',1)
    ->get()->result();
 }

 public function getById($id){
   return $this->db->where('id',$id)->get('cities')->row();
 }

 public function insert($data){
   return $this->db->insert('cities',[
     'country_id'=>$data['country_id'],
     'state_id'=>$data['state_id'],
     'city_name'=>$data['city_name'],
     'status'=>1
   ]);
 }

 public function updateCity($id,$data){
   return $this->db->where('id',$id)->update('cities',[
     'country_id'=>$data['country_id'],
     'state_id'=>$data['state_id'],
     'city_name'=>$data['city_name']
   ]);
 }

 public function deleteCity($id){
   return $this->db->where('id',$id)->update('cities',['status'=>0]);
 }
}




?>