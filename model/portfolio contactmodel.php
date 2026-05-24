<?php
class ContactModel {
    private $conn;
    private $table_name = "contacts";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function saveContact($firstName, $lastName, $telephone, $email) {
        $query = "INSERT INTO " . $this->table_name . " (first_name, last_name, telephone, email) 
                  VALUES (:first_name, :last_name, :telephone, :email)";
        
        $stmt = $this->conn->prepare($query);

        $stmt->bindValue(":first_name", htmlspecialchars(strip_tags($firstName)));
        $stmt->bindValue(":last_name", htmlspecialchars(strip_tags($lastName)));
        $stmt->bindValue(":telephone", htmlspecialchars(strip_tags($telephone)));
        $stmt->bindValue(":email", htmlspecialchars(strip_tags($email)));

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}