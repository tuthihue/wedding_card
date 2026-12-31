<?php
namespace App\Controllers;
use App\Core\Controller;
use App\Models\Wish;

class HomeController extends Controller {
    public function index(): void {
        $this->view('home/index', ['wishes' => Wish::all()]);
    }
}
