<?php
class ReportModel extends CI_Model
{
    public function getReports($filters)
    {
        $this->db->select('
            pv.id,
            pv.visit_no,
            pv.status,
            p.patient_name,
            p.age,
            p.gender,
            p.uhid,
            p.mobile,
            d.district_name,
            ct.camp_name,
            ce.camp_date
        ');
        $this->db->from('patient_visits pv');
        $this->db->join('patients p', 'p.id = pv.patient_id');
        $this->db->join('camp_events ce', 'ce.id = pv.camp_event_id');
        $this->db->join('camp_types ct', 'ct.id = ce.camp_type_id');
        $this->db->join('districts d', 'd.id = ce.district_id');

        // filters
        if ($filters['from_date']) {
            $this->db->where('ce.camp_date >=', $filters['from_date']);
        }

        if ($filters['to_date']) {
            $this->db->where('ce.camp_date <=', $filters['to_date']);
        }

        if ($filters['district_id']) {
            $this->db->where('d.id', $filters['district_id']);
        }

        if ($filters['camp_event']) {
            $this->db->where('ce.id', $filters['camp_event']);
        }

        if ($filters['camp_type']) {
            $this->db->where('ct.id', $filters['camp_type']);
        }

        if ($filters['status']) {
            $this->db->where('pv.status', $filters['status']);
        }

        if ($filters['search']) {
            $this->db->group_start()
                ->like('pv.visit_no', $filters['search'])
                ->or_like('p.uhid', $filters['search'])
                ->or_like('p.mobile', $filters['search'])
            ->group_end();
        }

        return $this->db->order_by('pv.id','DESC')->get()->result();
    }

    public function getDistricts()
    {
        return $this->db->get('districts')->result();
    }

    public function getCampTypes()
    {
        return $this->db->get('camp_types')->result();
    }

    public function getCampEvents()
    {
        $this->db->select('ce.id, ct.camp_name, ce.camp_date');
        $this->db->from('camp_events ce');
        $this->db->join('camp_types ct', 'ct.id = ce.camp_type_id');
        return $this->db->order_by('ce.camp_date','DESC')->get()->result();
    }

    public function getSingleReport($visit_id)
{
    $this->db->select('
        pv.visit_no,
        pv.visit_date,
        pv.status,

        p.uhid,
        p.patient_name,
        p.age,
        p.gender,
        p.mobile,

        d.district_name,

        ct.camp_name,
        ce.camp_date,
        ce.locations,

        sg.height_cm,
        sg.weight_kg,
        sg.bmi,
        sg.bp,
        sg.pulse,
        sg.oxygen_saturation,
        sg.temperature,

        sl.hemoglobin,
        sl.blood_sugar,
        sl.hba1c,
        sl.urine_routine,
        sl.wbc_count,
        sl.platelet_count,
        sl.ecg,
        sl.chest_xray
    ');

    $this->db->from('patient_visits pv');
    $this->db->join('patients p', 'p.id = pv.patient_id');
    $this->db->join('camp_events ce', 'ce.id = pv.camp_event_id');
    $this->db->join('camp_types ct', 'ct.id = ce.camp_type_id');
    $this->db->join('districts d', 'd.id = ce.district_id');

    $this->db->join('screening_general sg', 'sg.patient_visit_id = pv.id', 'left');
    $this->db->join('screening_lab sl', 'sl.patient_visit_id = pv.id', 'left');

    $this->db->where('pv.id', $visit_id);

    return $this->db->get()->row();
}

}


?>
