<?php
class Profile extends CI_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->model('UserModel');
    }

    private function loadProfile($role_id){
        if($this->session->userdata('role_id') != $role_id) redirect('login');
        $data['user'] = $this->UserModel->getUserById($this->session->userdata('uid'));
        $this->load->view('profile',$data);
    }

    public function admin(){ $this->loadProfile(1); }
    public function staff(){ $this->loadProfile(2); }
    public function user(){  $this->loadProfile(3); }

    public function update(){
        $id = $this->session->userdata('uid');

        $data = [
            'name'  => $this->input->post('name'),
            'email' => $this->input->post('email')
        ];

        if(!empty($_FILES['photo']['name'])){
            $config['upload_path'] = './uploads/';
            $config['allowed_types'] = 'jpg|jpeg|png';
            $this->load->library('upload',$config);
            if($this->upload->do_upload('photo')){
                $data['photo'] = $this->upload->data('file_name');
            }
        }

        $this->UserModel->updateUser($id,$data);
       $role_id = $this->session->userdata('role_id');
redirect($role_id==1?'admin':($role_id==2?'staff':'user'));

    }

    public function remove_photo(){
    $id = $this->session->userdata('uid');

    $this->UserModel->updateUser($id,['photo'=>NULL]);

   $role_id = $this->session->userdata('role_id');
redirect(($role_id==1?'admin':($role_id==2?'staff':'user')).'/profile');

}


}



?>