<?php

class Locations extends CI_Controller {

 public function __construct(){
   parent::__construct();
   if($this->session->userdata('role_id')!=1) redirect('login');
   $this->load->model(['CountryModel','StateModel','CityModel']);
 }

public function index(){
  $data['countries'] = $this->CountryModel->getAll();
  $data['states']    = $this->StateModel->getAll();
  $data['cities']    = $this->CityModel->getAll();

  if($this->input->get('edit_country')){
   $data['edit_country'] = $this->CountryModel->getById($this->input->get('edit_country'));
   $this->session->set_flashdata('tab','country');
}
if($this->input->get('edit_state')){
   $data['edit_state'] = $this->StateModel->getById($this->input->get('edit_state'));
   $this->session->set_flashdata('tab','state');
}
if($this->input->get('edit_city')){
   $data['edit_city'] = $this->CityModel->getById($this->input->get('edit_city'));
   $this->session->set_flashdata('tab','city');
}


  $this->load->view('admin/location_master',$data);
}


 // ---------- COUNTRY ----------
 public function saveCountry(){
   $this->CountryModel->insert($this->input->post());
     $this->session->set_flashdata('tab','state');
   redirect('locations');
 }

 public function updateCountry(){
   $this->CountryModel->updateCountry(
     $this->input->post('id'),
     $this->input->post()
   );
   $this->session->set_flashdata('tab','country');
   redirect('locations');
 }

 public function deleteCountry($id){
  $this->CountryModel->deleteCountry($id);
  redirect('locations');
}

 // ---------- STATE ----------
 public function saveState(){
   $this->StateModel->insert($this->input->post());
    $this->session->set_flashdata('tab','city');
   redirect('locations');
 }

 public function updateState(){
   $this->StateModel->updateState(
     $this->input->post('id'),
     $this->input->post()
   );
   $this->session->set_flashdata('tab','state');
   redirect('locations');
 }

public function getStates($cid){
   $states = $this->StateModel->getByCountry($cid);
   echo '<option value="">Select State</option>';
   foreach($states as $s){
      echo "<option value='{$s->id}'>{$s->state_name}</option>";
   }
}



 public function deleteState($id){
  $this->StateModel->deleteState($id);
  redirect('locations');
}

 // ---------- CITY ----------
 public function saveCity(){
   $this->CityModel->insert($this->input->post());
   $this->session->set_flashdata('tab','city');
   redirect('locations');
 }

 public function updateCity(){
   $this->CityModel->updateCity(
     $this->input->post('id'),
     $this->input->post()
   );
   $this->session->set_flashdata('tab','city');
   redirect('locations');
 }

 public function deleteCity($id){
  $this->CityModel->deleteCity($id);
  redirect('locations');
}



}



?>