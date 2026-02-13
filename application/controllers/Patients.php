<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Patients extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('PatientModel');
        $this->load->model('DistrictModel');

        $this->load->library(['form_validation', 'session']);
    }

    public function index()
    {
        $data['patients'] = $this->PatientModel->getAllWithDistrict();
        $this->load->view('admin/patientList', $data);
    }

    public function add()
    {
        $data['districts'] = $this->DistrictModel->getAll();
        $this->load->view('admin/add_patient', $data);
    }

    // public function store()
    // {
    //     // VALIDATION (same style as Parking)
    //     $this->form_validation->set_rules('patient_name', 'Patient Name', 'required|trim');
    //     $this->form_validation->set_rules('age', 'Age', 'required|numeric');
    //     $this->form_validation->set_rules('gender', 'Gender', 'required');
    //     $this->form_validation->set_rules('mobile', 'Mobile', 'required|numeric|exact_length[10]');
    //     $this->form_validation->set_rules('district_id', 'District', 'required');

    //     if ($this->form_validation->run() == FALSE) {

    //         // reload form with errors
    //         $data['districts'] = $this->DistrictModel->getAll();
    //         $this->load->view('admin/add_patient', $data);

    //     } else {

    //         // generate UHID ONLY after validation success
    //         $uhid = $this->PatientModel->generate_uhid();

    //         $data = [
    //             'uhid'         => $uhid,
    //             'patient_name' => $this->input->post('patient_name'),
    //             'age'          => $this->input->post('age'),
    //             'gender'       => $this->input->post('gender'),
    //             'mobile'       => $this->input->post('mobile'),
    //             'district_id'  => $this->input->post('district_id'),
    //             'status'       => 1,
    //             'created_at'   => date('Y-m-d H:i:s'),
    //             'updated_at'   => date('Y-m-d H:i:s')
    //         ];

    //         $this->PatientModel->insert($data);

    //         // flash + redirect (PRG pattern)
    //         $this->session->set_flashdata('success', 'Patient added successfully');
    //         redirect('patients/list');
    //     }



    // }


public function store()
{
    // VALIDATION
    $this->form_validation->set_rules('patient_name', 'Patient Name', 'required|trim');
    $this->form_validation->set_rules('age', 'Age', 'required|numeric');
    $this->form_validation->set_rules('gender', 'Gender', 'required');
    $this->form_validation->set_rules('mobile', 'Mobile', 'required|numeric|exact_length[10]');
    $this->form_validation->set_rules('district_id', 'District', 'required');

    if ($this->form_validation->run() == FALSE) {

        // reload form with errors
          $this->session->set_flashdata('errors', validation_errors());
           $this->session->set_flashdata('old', $this->input->post());
        $data['districts'] = $this->DistrictModel->getAll();
         redirect('patients/add'); 
        return;
    }

    // INSERT PATIENT
   
    $uhid = $this->PatientModel->generate_uhid();

    $patientData = [
        'uhid'         => $uhid,
        'patient_name' => $this->input->post('patient_name'),
        'age'          => $this->input->post('age'),
        'gender'       => $this->input->post('gender'),
        'mobile'       => $this->input->post('mobile'),
        'district_id'  => $this->input->post('district_id'),
        'status'       => 1,
        'created_at'   => date('Y-m-d H:i:s'),
        'updated_at'   => date('Y-m-d H:i:s')
    ];

    $this->PatientModel->insert($patientData);
    $patient_id = $this->db->insert_id();   

    
    // AUTO CREATE PATIENT VISIT
   
    $visitData = [
        'visit_no'      => $this->PatientModel->generate_visit_no(),
        'patient_id'    => $patient_id,
        'camp_event_id' => $this->session->userdata('camp_event_id'),
        'visit_date'    => date('Y-m-d'),
        'status'        => 'completed',
        'created_at'    => date('Y-m-d H:i:s'),
        'updated_at'    => date('Y-m-d H:i:s')
    ];

    $this->db->insert('patient_visits', $visitData);
    $patient_visit_id = $this->db->insert_id(); // ✅ patient_visits.id

    
    // STORE VISIT ID FOR NEXT STEP
   
    $this->session->set_userdata('patient_visit_id', $patient_visit_id);


    //  REDIRECT TO GENERAL SCREENING
    redirect('screening-general/add');
}


    public function edit($id)
    {
        $data['patient']   = $this->PatientModel->getById($id);
        $data['districts'] = $this->DistrictModel->getAll();
        $this->load->view('admin/add_patient', $data);
    }

    public function update()
    {
        $this->form_validation->set_rules('patient_name', 'Patient Name', 'required|trim');
        $this->form_validation->set_rules('age', 'Age', 'required|numeric');
        $this->form_validation->set_rules('gender', 'Gender', 'required');
        $this->form_validation->set_rules('mobile', 'Mobile', 'required|numeric|exact_length[10]');
        $this->form_validation->set_rules('district_id', 'District', 'required');

        if ($this->form_validation->run() == FALSE) {

            $id = $this->input->post('id');
            $data['patient']   = $this->PatientModel->getById($id);
            $data['districts'] = $this->DistrictModel->getAll();
            $this->load->view('admin/add_patient', $data);

        } else {

            $id = $this->input->post('id');

            $data = [
                'patient_name' => $this->input->post('patient_name'),
                'age'          => $this->input->post('age'),
                'gender'       => $this->input->post('gender'),
                'mobile'       => $this->input->post('mobile'),
                'district_id'  => $this->input->post('district_id'),
                'updated_at'   => date('Y-m-d H:i:s')
            ];

            $this->PatientModel->update($id, $data);

            $this->session->set_flashdata('success', 'Patient updated successfully');
            redirect('screening-general/add');
        }
    }

    public function delete($id)
    {
        $this->PatientModel->deletePatient($id);
        $this->session->set_flashdata('success', 'Patient deleted');
        redirect('patients/list');
    }

    public function edit_by_visit()
{
    $visit_id = $this->session->userdata('patient_visit_id');

    if (!$visit_id) {
        redirect('patients/add');
        return;
    }

    // Get visit
    $visit = $this->db
        ->where('id', $visit_id)
        ->get('patient_visits')
        ->row();

    if (!$visit) {
        redirect('patients/add');
        return;
    }

    // Get patient
    $patient = $this->PatientModel->getById($visit->patient_id);

    $data['patient']   = $patient;
    $data['districts'] = $this->DistrictModel->getAll();

    $this->load->view('admin/add_patient', $data);
}

}
