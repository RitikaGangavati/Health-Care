<?php

class DistrictModel extends CI_Model{

public function getAll(){
    return $this->db->where('status',1)->get('districts')->result();
}

public function getById($id){
    return $this->db->where('id',$id)->get('districts')->row();
}
public function insert($data){
    return $this->db->insert('districts',$data);
}

 public function updateDistrict($id,$data){
  return $this->db->where('id',$id)->update('districts',$data);
 }

 public function deleteDistrict($id){
  return $this->db->where('id',$id)->update('districts',['status'=>0]);
 }
  public function deletePermanent($id){
  return $this->db->where('id',$id)->delete('districts');
 }

}
?>