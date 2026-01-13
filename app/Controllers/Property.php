<?php

namespace App\Controllers;
use App\Models\PropertyModel;

class Property extends BaseController{

    protected $PropertyModel;
    public function __construct()
    {
        $this->PropertyModel = new PropertyModel();
    }
    public function index(){
        
        // menggunakan model
        $dataProperty = $this->PropertyModel->findAll();

        $data = [
            'title' => 'Tabel Property',
            'active' => 'active',
            'property' => $dataProperty
        ];



        return view('property/index', $data);
    }

    public function detail($codeProperty){
        echo $codeProperty;
    }

}

?>