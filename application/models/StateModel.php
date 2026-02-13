<?php

class StateModel extends CI_Model
{

  public function getAll()
  {
    return $this->db
      ->select('states.*, countries.country_name')
      ->from('states')
      ->join('countries', 'countries.id = states.country_id')
      ->where('states.status', 1)
      ->get()->result();
  }
  public function getById($id)
  {
    return $this->db->where('id', $id)->get('states')->row();
  }


  public function insert($data)
  {
    return $this->db->insert('states', $data);
  }

  public function updateState($id, $data)
  {
    return $this->db->where('id', $id)->update('states', $data);
  }

  public function getByCountry($cid)
  {
    return $this->db->where('country_id', $cid)
      ->where('status', 1)
      ->get('states')
      ->result();
  }


  public function deleteState($id)
  {
    return $this->db->where('id', $id)->update('states', ['status' => 0]);
  }
}


?>