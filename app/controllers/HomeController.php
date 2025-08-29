<?php 

class HomeController extends Controller
{
  /**
   * summary
   */
  /*public function __construct()
  {
      
  }*/

  public function index()
  {
    // $_SESSION['user_id'] = $_SESSION['user_id'] ?? '';
  	$data = [
      'title' => 'Home',
      'user'  => $this->model('Member')->getMemberById($_SESSION['user_id']),
  	];
  	$this->view('templates/header', $data);
  	$this->view('templates/navbar', $data);
  	$this->view('home/index', $data);
  	$this->view('templates/footer');
  }


  public function ubahPw() {
  	$userModel = $this->model('User')->ubahPw('himsi2024'); // pw = himsi2024
    echo "Password updated successfully";    
  }

}