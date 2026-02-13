<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class CampEvents extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('CampEventModel');
        $this->load->model('CampTypeModel');
        $this->load->model('DistrictModel');
    }

    public function index()
    {
        $data['camp_events'] = $this->CampEventModel->getAll();
        $this->load->view('admin/camp_events_list', $data);
    }

    public function add()
    {
        $data['camp_types'] = $this->CampTypeModel->get_all();
        $data['districts'] = $this->DistrictModel->getAll();
        $this->load->view('admin/camp_events_add', $data);
    }

    public function store()
    {
        $this->form_validation->set_rules('camp_type_id', 'Camp Type', 'required');
        $this->form_validation->set_rules('district_id', 'District', 'required');
        $this->form_validation->set_rules('camp_date', 'Camp Date', 'required');
        $this->form_validation->set_rules('locations', 'Location', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->add();
            return;
        }
        $data = [
            'camp_type_id' => $this->input->post('camp_type_id'),
            'district_id' => $this->input->post('district_id'),
            'camp_date' => $this->input->post('camp_date'),
            'locations' => $this->input->post('locations'),
            'status' => 1,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        $camp_event_id = $this->CampEventModel->insert($data);
        // store camp for next flow
        $this->session->set_userdata('camp_event_id', $camp_event_id);
        redirect('patients/add');
    }



}
?>