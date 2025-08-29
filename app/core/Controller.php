<?php 

/**
 * summary
 */
class Controller
{
  public function view($view, $data = [])
  {
  	require_once '../app/views/' . $view . '.php';
  }

  public function model($model)
  {
  	require_once '../app/models/' . $model . '.php';
  	return new $model;
  }

  public function isLoggedIn() {
  	if (!isset($_SESSION['user_id'])) {
  		Flasher::setFlash('Auth error!', 'Harap Login terlebih dahulu!!', 'danger');
  		header('Location: ' . BASEURL . 'AuthController');
  		exit();
  	}
  }

  public function isLoggedOut() {
    
    if (isset($_SESSION['user_id'])) {
      Flasher::setFlash('Anda Sudah Login!', 'Harap Logout terlebih dahulu!!', 'danger');
      header('Location: ' . BASEURL . 'VoteController');
      exit();
    }
  }

  public function isAdmin()
  {
  	if ($_SESSION['role_id'] !== 99) {
  		Flasher::setFlash('Forbiden area!', 'Anda tidak bisa mengakses halaman ini!!', 'danger');
      if (isset($_SESSION['user_id'])) {
  		  header('Location: ' . BASEURL . 'VoteController');
      } else {
        header('Location: ' . BASEURL . 'AuthController');
      }
  		exit();
  	}
  }

  public function isVote()
  {
  	if ($_SESSION['status_vote'] == 'sudah vote') {
  		header('Location: '. BASEURL . 'AuthController/forbitVote');
  		exit();
  	}
  }

  public function isForbid()
  {
    if ($_SESSION['status_vote'] == 'dilarang') {
      header('Location: '. BASEURL . 'AuthController/forbitVote');
      exit();
    }
  }

}