<?php

class AuthController extends Controller {

	/*public function __construct()
  {
  }*/

	public function index() {
    $this->isLoggedOut();
    
		$data['title'] = 'Form Login';
		$this->view('templates/header', $data);
		$this->view('templates/navbar', $data);
		$this->view('auth/login');
		$this->view('templates/footer');
	}

	public function login() {
		$email = $_POST['email'];
		$password = $_POST['password'];
		$user     = $this->model('User')->getUserByEmail($email);

		if ($user && password_verify($password, $user['password'])) {
			session_start();
			$_SESSION['user_id']     = $user['id'];
			$_SESSION['role_id']     = $user['role_id'];
			$_SESSION['status_vote'] = $user['status_vote'];
			if ($_SESSION['role_id'] == 99) {
				Flasher::setFlash('Login successful!', 'You are now logged in.', 'success');
				header('Location: ' . BASEURL . 'AdminController');
			} else {
				Flasher::setFlash('Berhasil login', 'Gunakan hak suara dengan bijak.', 'success');
				header('Location: ' . BASEURL . 'VoteController');
			}
		} else {
			Flasher::setFlash('Validasi error!', 'email atau Password salah!', 'danger');
			header('Location: ' . BASEURL . 'AuthController');
		}
	}

	public function logout() {
		session_destroy();
		session_start();
		Flasher::setFlash('Logout successful!', 'You are now logged out.', 'warning');
		header('Location: ' . BASEURL . 'AuthController');
	}

	public function logoutVote()
	{
		session_destroy();
		session_start();
		Flasher::setFlash('Vote successful!', 'Terima kasih sudah vote', 'success');
 		header('Location: ' . BASEURL . 'AuthController');
	}

	public function forbitVote()
	{
		session_destroy();
		session_start();
		Flasher::setFlash('Anda Dilarang Vote!', 'Anda tidak boleh vote', 'danger');
 		header('Location: ' . BASEURL . 'AuthController');
	}
}
