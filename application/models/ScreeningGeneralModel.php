<?php

class ScreeningGeneralModel extends CI_Model
{
    private $table = 'screening_general';
    public function getByVisitId($visit_id)
    {
        return $this->db
            ->where('patient_visit_id', $visit_id)
            ->get($this->table)
            ->row();
    }

    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function updateByVisitId($visit_id, $data)
    {
        return $this->db
            ->where('patient_visit_id', $visit_id)
            ->update($this->table, $data);
    }

    




}
?>