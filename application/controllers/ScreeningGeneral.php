<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ScreeningGeneral extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('/ScreeningGeneralModel');
    }

    public function add()
    {
        $visit_id = $this->session->userdata('patient_visit_id');
        if (!$visit_id) {
            redirect('patients/add');
        }
        $data['general'] = $this->ScreeningGeneralModel->getByVisitId($visit_id);
        $this->load->view('admin/screening_general', $data);
    }
    public function store()
    {
        $this->form_validation->set_rules('height_cm', 'Height', 'required|numeric');
        $this->form_validation->set_rules('weight_kg', 'Weight', 'required|numeric');
        $this->form_validation->set_rules('bp', 'Blood Pressure', 'required');
        $this->form_validation->set_rules('pulse', 'Pulse', 'required|numeric');
        $this->form_validation->set_rules('oxygen_saturation', 'SpO2', 'required|numeric');
        $this->form_validation->set_rules('temperature', 'Temperature', 'required|numeric');

        if ($this->form_validation->run() == FALSE) {
            $this->add();
            return;
        }

        $visit_id = $this->session->userdata('patient_visit_id');

        $height = $this->input->post('height_cm');
        $weight = $this->input->post('weight_kg');
        $bmi = round($weight / (($height / 100) ** 2), 2);

        $payload = [
            'patient_visit_id' => $visit_id,
            'height_cm' => $height,
            'weight_kg' => $weight,
            'bp' => $this->input->post('bp'),
            'pulse' => $this->input->post('pulse'),
            'oxygen_saturation' => $this->input->post('oxygen_saturation'),
            'temperature' => $this->input->post('temperature'),
            'bmi' => $bmi,
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $existing = $this->ScreeningGeneralModel->getByVisitId($visit_id);

        if ($existing) {
            $this->ScreeningGeneralModel->updateByVisitId($visit_id, $payload);
        } else {
            $payload['created_at'] = date('Y-m-d H:i:s');
            $this->ScreeningGeneralModel->insert($payload);
        }

        // NEXT MODULE
        redirect('screening-lab/add');
    }

}


?>