<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Reports extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('ReportModel');
    }

    public function index()
    {
        $filters = [
            'from_date'   => $this->input->get('from_date'),
            'to_date'     => $this->input->get('to_date'),
            'district_id' => $this->input->get('district_id'),
            'camp_event'  => $this->input->get('camp_event'),
            'camp_type'   => $this->input->get('camp_type'),
            'status'      => $this->input->get('status'),
            'search'      => $this->input->get('search'),
        ];

        $data['reports']    = $this->ReportModel->getReports($filters);
        $data['districts']  = $this->ReportModel->getDistricts();
        $data['campTypes']  = $this->ReportModel->getCampTypes();
        $data['campEvents'] = $this->ReportModel->getCampEvents();

        $this->load->view('admin/reports', $data);
    }

    public function view($visit_id)
{
    if (!$visit_id) {
        redirect('reports');
    }

    $data['report'] = $this->ReportModel->getSingleReport($visit_id);

    if (!$data['report']) {
        show_404();
    }

    $this->load->view('admin/report_view', $data);
}

}
?>

