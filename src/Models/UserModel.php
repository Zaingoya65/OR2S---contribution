<?php

namespace App\Models;

use App\Core\Model;

class UserModel extends Model
{
    public function findById($id)
    {
        return $this->fetch("SELECT f_name, l_name, email FROM users WHERE id = :id", ['id' => $id]);
    }

    public function findByEmail($email)
    {
        return $this->fetch("SELECT * FROM users WHERE email = :email", ['email' => $email]);
    }


    public function createUser($data)
    {
        $sql = "INSERT INTO users (f_name, l_name, email, password, mobile, date_of_birth, gender, city, state, pin) 
                VALUES (:f_name, :l_name, :email, :password, :mobile, :date_of_birth, :gender, :city, :state, :pin)";
        
        // Note: Password should be hashed before calling this, or hashed here.
        // Given legacy code used MD5, we should ideally upgrade to password_hash, 
        // but for now we'll support the existing MD5 to avoid breaking legacy accounts if any,
        // OR we just stick to the existing behavior. 
        // The controller will handle hashing to keep model clean.
        
        $this->query($sql, $data);
        return $this->db->lastInsertId();
    }
}
