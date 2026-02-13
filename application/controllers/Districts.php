<?php

class Districts extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if ($this->session->userdata('role_id') != 1)
            redirect('login'); // admin only
        $this->load->model('DistrictModel');
    }

    public function index()
    {
        $data['districts'] = $this->DistrictModel->getAll();
        $this->load->view('admin/districts', $data);
    }

    public function add()
    {
         $this->load->view('admin/add_district');
    }

    public function store()
    {
        $data = [
            'district_name' => $this->input->post('district_name'),
        ];
        $this->DistrictModel->insert($data);
        redirect('districts');
    }
    
 public function edit($id){
    $data['edit'] = $this->DistrictModel->getById($id);
        $this->load->view('admin/add_district',$data);

 }
   public function update()
    {
        $id = $this->input->post('id');

        $this->DistrictModel->updateDistrict($id, [
            'district_name' => $this->input->post('district_name')
        ]);

        redirect('districts');
    }

    public function delete($id)
    {
        $this->DistrictModel->deleteDistrict($id);
        redirect('districts');
    }


}
?>