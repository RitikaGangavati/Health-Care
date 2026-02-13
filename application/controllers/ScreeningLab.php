<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ScreeningLab extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('ScreeningLabModel');
    }

    public function add()
    {
        $visit_id = $this->session->userdata('patient_visit_id');

        if (!$visit_id) {
            redirect('patients/add');
            return;
        }

        $data['lab'] = $this->ScreeningLabModel->getByVisitId($visit_id);

        $this->load->view('admin/screening_lab', $data);
    }

    public function store()
    {
        $visit_id = $this->session->userdata('patient_visit_id');

        if (!$visit_id) {
            redirect('patients/add');
            return;
        }

        // VALIDATION
        $this->form_validation->set_rules('hemoglobin', 'Hemoglobin', 'required|numeric');
        $this->form_validation->set_rules('blood_sugar', 'Blood Sugar', 'required|numeric');
        $this->form_validation->set_rules('hba1c', 'HbA1c', 'numeric');
        $this->form_validation->set_rules('urine_routine', 'Urine Routine', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->add();
            return;
        }

        $data = [
            'patient_visit_id' => $visit_id,
            'hemoglobin' => $this->input->post('hemoglobin'),
            'blood_sugar' => $this->input->post('blood_sugar'),
            'hba1c' => $this->input->post('hba1c'),
            'urine_routine' => $this->input->post('urine_routine'),
            'wbc_count' => $this->input->post('wbc_count'),
            'platelet_count' => $this->input->post('platelet_count'),
            'ecg' => $this->input->post('ecg'),
            'chest_xray' => $this->input->post('chest_xray'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $existing = $this->ScreeningLabModel->getByVisitId($visit_id);

        if ($existing) {
            $this->ScreeningLabModel->updateByVisitId($visit_id, $data);
        } else {
            $data['created_at'] = date('Y-m-d H:i:s');
            $this->ScreeningLabModel->insert($data);
        }
        redirect('screening-gp/add');
    }
}
