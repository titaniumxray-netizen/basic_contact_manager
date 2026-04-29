<?php
class NoteFunction {
    private $id;
    private $db;
    private $name;
    private $email;
    private $phone;
    private $address;

    public function __construct($db) {
        $this->db = $db;
    }
    public function getId() {
        return $this->id;
    }
    public function getName() {
        return $this->name;
    }
    public function getEmail() {
        return $this->email;
    }
    public function getPhone() {
        return $this->phone;
    }
    public function getAddress() {
        return $this->address;
    }
    
    public function setInfo($name, $email, $phone, $address){
        if (empty($name) && empty($email)  && empty($phone)  && empty($address)) {
            throw new Exception("Details needs to be filled. they are missing.");
        }else {
            $this->name = $name;
            $this->email = $email;
            $this->phone = $phone;
            $this->address = $address;
        }
    }

    public function save() {
        $stmt = $this->db->prepare("INSERT INTO contact_db (name, email, phone, address) VALUE(?, ?, ?)");
        return $stmt->execute([$this->name, $this->email, $this->phone, $this->address]);

    }
    public function getAll($search = ''){

    if (!empty($search)) {
        $stmt = $this->db->prpare('SELECT id, name, email, phone, address FROM contac_db WHERE (name LIKE OR email LIKE OR phone LIKE OR address LIKE ) ORDER BY id DESC ');
        $searchsteam = %$search%;
        $stmt->execute([$searchsteam, $searchsteam]);
    }else{
        $stmt = $this->db->query('SELECT id, name, email, phone, address FROM contact_db ORDER BY id DESC');
        }
        return $stmt->fetchAll(PDO::FETCH_ASSOC);  
    } 
    public function load($id) {
        $stmt = $this->db->prepare('SELECT id, name, email, phone, address FROM contact_db WHERE id = ? ORDER BY id DESC');
        $stmt->execute([$id]);
        $contact_by_id = $stmt->fetch(PDO::FETCH_ASSOC);  
    
        if ($contact_by_id) {
            $this->id = $id;
            $this->name = $contact_by_id['name'];
            $this->email = $contact_by_id['email'];
            $this->phone = $contact_by_id['phone'];
            $this->address = $contact_by_id['address'];
            return true;
        }
        return false;

    } 
    public function delete(){
        if (!$this->id) return false;
        $stmt = $this->db->prepare('DELETE FROM contact_db WHERE id = ? ');
        return $stmt->execute([$this->id]);
    }

}

?>