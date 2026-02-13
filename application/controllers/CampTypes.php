<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class CampTypes extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('CampTypeModel');
    }

    public function index()
    {
        $data['camp_types'] = $this->CampTypeModel->get_all();
        $this->load->view('admin/camptypes_list', $data);
    }

    public function add()
    {
        $this->load->view('admin/camps_add');
    }

    public function store()
    {
        $data = [
            'camp_name	' => $this->input->post('camp_name'),
            'status'         => 1,
            'created_at' => date('Y-m-d H:i:s')
        ];

        $this->CampTypeModel->insert($data);
         $this->session->set_flashdata('success', 'Camp added successfully');
        redirect('camptypes/list');
    }

    public function edit($id)
    {
        $data['camp_type'] = $this->CampTypeModel->get_by_id($id);
        $this->load->view('admin/camps_add', $data);
    }

    public function update()
    {
        $id = $this->input->post('id');

        $data = [
            'camp_name	' => $this->input->post('camp_name'),
            'status'         => 1,
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $this->CampTypeModel->update($id, $data);
         $this->session->set_flashdata('success', 'Camp added successfully');
        redirect('camptypes/list');
    }

    public function delete($id)
    {
        $this->CampTypeModel->delete($id);
        redirect('camptypes/list');
    }
}
