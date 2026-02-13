<?php
class PatientModel extends CI_Model
{
    public function getAll()
    {
        return $this->db->get('patients')->result();
    }

    public function getAllWithDistrict()
    {
        return $this->db
            ->select('p.*, d.district_name')
            ->from('patients p')
            ->join('districts d', 'd.id = p.district_id', 'left')
            ->order_by('p.id', 'DESC')
            ->get()
            ->result();
    }


    public function getById($id)
    {
        return $this->db
            ->where('id', $id)
            ->get('patients')
            ->row();
    }

    public function insert($data)
    {
        return $this->db->insert('patients', $data);
    }

    public function update($id, $data)
    {
        return $this->db
            ->where('id', $id)
            ->update('patients', $data);
    }

    public function generate_uhid()
    {
        $year = date('Y');

        $this->db->like('uhid', 'MMU-' . $year . '-', 'after');
        $this->db->order_by('id', 'DESC');
        $this->db->limit(1);
        $query = $this->db->get('patients');

        if ($query->num_rows() > 0) {
            $last_uhid = $query->row()->uhid;
            $last_number = (int) substr($last_uhid, -6);
            $new_number = $last_number + 1;
        } else {
            $new_number = 1;
        }

        return 'MMU-' . $year . '-' . str_pad($new_number, 6, '0', STR_PAD_LEFT);
    }

    public function deletePatient($id)
    {
        return $this->db->where('id', $id)->update('patients', ['status' => 0]);
    }

    public function deletePermanent($id)
    {
        return $this->db->where('id', $id)->delete('patients');
    }


    public function toggle_status($id)
    {
        $patient = $this->db
            ->select('status')
            ->where('id', $id)
            ->get('patients')
            ->row();

        if (!$patient) {
            return false;
        }

        $new_status = ($patient->status == 1) ? 0 : 1;

        return $this->db
            ->where('id', $id)
            ->update('patients', ['status' => $new_status]);
    }

    public function generate_visit_no()
{
    $year = date('Y');

    $this->db->like('visit_no', 'UPH-' . $year . '-', 'after');
    $this->db->order_by('id', 'DESC');
    $this->db->limit(1);
    $q = $this->db->get('patient_visits');

    if ($q->num_rows() > 0) {
        $last = $q->row()->visit_no;
        $num  = (int) substr($last, -3) + 1;
    } else {
        $num = 1;
    }

    return 'UPH-' . $year . '-' . str_pad($num, 3, '0', STR_PAD_LEFT);
}



}
?>