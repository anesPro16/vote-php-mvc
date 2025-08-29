<?php 

class AdminController extends Controller {
  public function __construct() {
    /**
      * Panggil fungsi isLoggedIn, isAdmin di konstruktor untuk memastikan semua metode dilindungi
    */
    $this->isLoggedIn();
    $this->isAdmin();
  }

  public function index() {
    $data = [
      'title' => 'Daftar Calon',
      'calon' => $this->model('Calon')->getAllMember(),
    ];
    // var_dump($_SESSION); exit;
    $this->view('templates/header', $data);
    $this->view('templates/navbar', $data);
    $this->view('calon/index', $data);
    $this->view('templates/footer');
  }

  public function members() {
    $data = [
      'title' => 'Daftar Anggota',
      'users' => $this->model('Member')->getAllMember(),
    ];
    $this->view('templates/header', $data);
    $this->view('templates/navbar', $data);
    $this->view('member/index', $data);
    $this->view('templates/footer');
  }

  public function updateStatusVote() {
    $id = $_POST['id'];
    $status_vote = $_POST['status_vote'];
    $this->model('User')->updateStatusVote($id, $status_vote);
    Flasher::setFlash('Updated successful!', 'Your data is Updated.', 'success');
    header('Location: ' . BASEURL . 'AdminController/members');
  }

  public function resetStatusVote() {
    $this->model('User')->reset_status_vote();
    Flasher::setFlash('Reset successful!', 'Your data have Reset.', 'warning');
    header('Location: ' . BASEURL . 'AdminController/members');
  }

  public function detail($id) {
    $data = [
      'title'   => 'Detail Anggota',
      'members' => $this->model('Member')->getMemberById($id),
    ];
    $this->view('templates/header', $data);
    $this->view('templates/navbar', $data);
    $this->view('member/detail', $data);
    $this->view('templates/footer');
  }

  public function add() {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id   = bin2hex(random_bytes(20)); // Generate random 40-character ID
    // $foto = $this->uploadFoto($_FILES['foto']);
    $foto = !empty($_FILES['foto']['name']) ? $this->uploadFoto($_FILES['foto']) : 'foto.jpg';
    $data = [
      'id'   => $id,
      'nama' => $_POST['nama'],
      'foto' => $foto
    ];
    $this->model('Calon')->addCalon($data);
    header('Location: ' . BASEURL . 'AdminController');
  }
}

  public function update() {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $id   = $_POST['id'];
      $foto = !empty($_FILES['foto']['name']) ? $this->uploadFoto($_FILES['foto']) : $_POST['foto_lama'];
      $data = [
        'id'   => $id,
        'nama' => $_POST['nama'],
        'foto' => $foto
      ];
      $this->model('Calon')->updateCalon($data);
      Flasher::setFlash('Updated successful!', 'Your data is Updated.', 'success');
      header('Location: ' . BASEURL . 'AdminController');
    }
  }

  public function delete($id) {
    $this->model('Calon')->deleteCalon($id);
    Flasher::setFlash('Deleted successful!', 'Your data is deleted.', 'warning');
    header('Location: ' . BASEURL . 'AdminController');
  }

  private function uploadFoto($file) {
    $targetDir  = "../public/img/";
    $targetFile = $targetDir . basename($file["name"]);
    move_uploaded_file($file["tmp_name"], $targetFile);
    return basename($file["name"]);
  }
}