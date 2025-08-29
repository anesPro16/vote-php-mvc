<?php 

/**
 * summary
 */
class Calon
{
	private $table = 'calon';
	private $db;
    /**
     * summary
     */
    public function __construct()
    {
        $this->db = new Database;
    }

    public function getAllMember()
    {
    	$this->db->query('SELECT * FROM ' . $this->table);
    	return $this->db->resultSet();
    }

    public function getMemberById($id)
    {
    	$this->db->query('SELECT * FROM ' . $this->table . ' WHERE id=:id');
    	$this->db->bind('id', $id);
    	return $this->db->single();
    }
}