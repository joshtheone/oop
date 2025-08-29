<?php
class User {
    public $id;
    public $name;
    public $email;
    public $role;

    public function userDataFromArray ($data){
        $this->id = $data['id'];
        $this->name = $data['name'];
        $this->email = $data['email'];
        $this->role = $data['role'];
    }

    public function orders(){
        $orders = new Order();
        return $orders->where('user_id', $this->id);
    }

}
