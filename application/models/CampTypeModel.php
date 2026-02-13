<?php

class CampTypeModel extends CI_Model{

   public function get_all()
    {
        return $this->db
            ->get('camp_types')
            ->result();
    }

    public function get_active()
    {
        return $this->db
            ->where('status', 1)
            ->get('camp_types')
            ->result();
    }

    public function get_by_id($id)
    {
        return $this->db
            ->where('id', $id)
            ->get('camp_types')
            ->row();
    }

    public function insert($data)
    {
        return $this->db->insert('camp_types', $data);
    }

    public function update($id, $data)
    {
        return $this->db
            ->where('id', $id)
            ->update('camp_types', $data);
    }
     public function delete($id){
  return $this->db->where('id',$id)->update('camp_types',['status'=>0]);
 }
  public function deletePermanent($id){
  return $this->db->where('id',$id)->delete('camp_types');
 }


    
}




?>