<?php 

/**
 * summary
 */
class Member
{
	private $table = 'user';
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
    	$this->db->query("SELECT user_id,role_id,email,name,token,status_vote FROM `member` JOIN `user` ON user.id = member.user_id;");
    	return $this->db->resultSet();
    }

    public function getMemberById($id)
    {
        $this->db->query("SELECT user_id,role_id,email,name,token,status_vote FROM `member` JOIN `user` ON :id = member.user_id;");
        // return $this->db->resultSet();
    	$this->db->bind('id', $id);
    	return $this->db->single();
    }

    /*public function getMemberById($id)
    {
    	$this->db->query('SELECT * FROM ' . $this->table . ' WHERE id=:id');
    }*/
}