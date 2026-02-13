<?php

class CampEventModel extends CI_Model
{
    public function getAll()
    {
        $this->db->select('ce.*, ct.camp_name, d.district_name');
        $this->db->from('camp_events ce');
        $this->db->join('camp_types ct', 'ct.id = ce.camp_type_id');
        $this->db->join('districts d', 'd.id = ce.district_id');
        $this->db->order_by('ce.id', 'DESC');
        return $this->db->get()->result();
    }

    public function insert($data)
    {
        $this->db->insert('camp_events', $data);
        return $this->db->insert_id(); // IMPORTANT
    }
}




?>