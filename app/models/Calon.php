<?php 

class Calon {
  private $table = 'calon';
  private $db;

  public function __construct() {
    $this->db = new Database;
  }

  public function getAllMember() {
    $this->db->query('SELECT * FROM ' . $this->table);
    return $this->db->resultSet();
  }

  public function getVote() {
    $this->db->query('SELECT `id`, `nama` ,`foto` FROM ' . $this->table);
    return $this->db->resultSet();
  }

  public function voteCalon($id) {
    $this->db->query("UPDATE calon SET suara = suara + 1 WHERE id = :id");
    $this->db->bind('id', $id);
    $this->db->execute();
  }

  public function updateVoteStatus($id_user) {
    $this->db->query("UPDATE user SET status_vote = 'sudah vote' WHERE id = :id_user");
    $this->db->bind('id_user', $id_user);
    $this->db->execute();
  }

  public function addCalon($data) {
    $this->db->query("INSERT INTO calon (id, nama, foto) VALUES (:id, :nama, :foto)");
    $this->db->bind('id', $data['id']);
    $this->db->bind('nama', $data['nama']);
    $this->db->bind('foto', $data['foto']);
    $this->db->execute();
  }

  public function updateCalon($data) {
    $this->db->query("UPDATE calon SET nama = :nama, foto = :foto WHERE id = :id");
    $this->db->bind('nama', $data['nama']);
    $this->db->bind('foto', $data['foto']);
    $this->db->bind('id', $data['id']);
    $this->db->execute();
  }

  public function deleteCalon($id) {
    $this->db->query("DELETE FROM calon WHERE id = :id");
    $this->db->bind('id', $id);
    $this->db->execute();
  }
}
