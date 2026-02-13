<?php

class LocationReports extends CI_Controller{

    public function __construct(){
        parent::__construct();
        if($this->session->userdata('role_id')!=1) redirect('login');
        $this->load->model('LocationReportModel');
    }

public function inner(){
    $data['rows'] = $this->LocationReportModel->innerJoinCities();
    $data['mode'] = 'cities';
    $this->load->view('admin/locationReports',$data);
}

public function left(){
    $data['rows'] = $this->LocationReportModel->leftJoinCities();
    $data['mode'] = 'cities';
    $this->load->view('admin/locationReports',$data);
}

public function no_states(){
    $data['rows'] = $this->LocationReportModel->countriesWithoutState();
    $data['mode'] = 'countries';
    $this->load->view('admin/locationReports',$data);
}

public function state_count(){
    $data['rows'] = $this->LocationReportModel->stateCount();
    $data['mode'] = 'stateCount';
    $this->load->view('admin/locationReports',$data);
}
public function city_count(){
    $data['rows'] = $this->LocationReportModel->cityCount();
    $data['mode'] = 'cityCount';
    $this->load->view('admin/locationReports',$data);
}

public function filter_city(){
    $data['rows'] = $this->LocationReportModel->filterCity();
    $data['mode'] = 'filterCity';
    $this->load->view('admin/locationReports',$data);
}


}



?>