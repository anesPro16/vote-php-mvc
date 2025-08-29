<?php 

class User {
	private $name = 'Himsi';
	private $table = 'user';
	private $db;

	public function __construct()
	{
		$this->db = new Database;
	}

	public function getUserByEmail($email) {
		$this->db->query("SELECT * FROM user WHERE email = :email");
		$this->db->bind(':email', $email);
		return $this->db->single();
	}

	public function getStatusById($id)
	{
		$this->db->query('SELECT `status_vote` FROM ' . $this->table . ' WHERE id=:id');
		$this->db->bind('id', $id);
		return $this->db->single();
	}

	public function ubahPw($newPassword)
	{
		$hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);
		$this->db->query("UPDATE `user` SET `password` = :password");
		$this->db->bind(':password', $hashedPassword);
		return $this->db->execute();
	}

	public function updateStatusVote($id, $status_vote) {
		$this->db->query("UPDATE " . $this->table . " SET status_vote = :status_vote WHERE id = :id");
		$this->db->bind(':status_vote', $status_vote);
		$this->db->bind(':id', $id);
		return $this->db->execute();
	}

	public function reset_status_vote()
	{
		$this->db->query("UPDATE `user` SET `status_vote` = 'dilarang' ");
		return $this->db->execute();
	}

	public function getUser()
	{
		return $this->name;
	}
}
