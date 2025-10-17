<?php 
namespace App\Controllers;

use CodeIgniter\Controller;

class Migrate extends BaseController{
    public function index(){
        $migrate = \Config\Services::migrations();
        try {
            $migrate->latest();
        } catch (\Exception $e) {
            $e->getMessage();
        }
    }

}