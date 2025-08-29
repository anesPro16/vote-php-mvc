<?php 

/**
 * summary
 */
class VoteController extends Controller
{
  /**
   * Panggil fungsi isLoggedIn, isVote di konstruktor untuk memastikan semua metode dilindungi
   */
  public function __construct()
  {
    $this->isLoggedIn();
    $this->isForbid();
    $this->isVote();
  }

  public function index()
  {
  	$data = [
     'title' => 'Daftar Calon',
     'calon' => $this->model('Calon')->getVote(),
     'user'  => $this->model('Member')->getMemberById($_SESSION['user_id']),
   ];
   
   $this->view('templates/header', $data);
   $this->view('templates/navbar', $data);
   $this->view('vote/index', $data);
   $this->view('templates/footer');
  }

  public function vote($id, $id_user) {
    $user = $this->model('user')->getStatusById($id_user);
    if ($user['status_vote'] == 'sudah vote') {
      header('Location: ' . BASEURL . 'AuthController/logout');
      exit();      
    } else {
      $this->model('calon')->voteCalon($id);
      $this->model('calon')->updateVoteStatus($id_user);      
    }

    header('Location: ' . BASEURL . 'AuthController/logoutVote');
  }


  
}