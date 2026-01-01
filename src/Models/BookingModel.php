<?php

namespace App\Models;

use App\Core\Model;

class BookingModel extends Model
{
    public function createBooking($data)
    {
        $sql = "INSERT INTO booking (train_no, train_name, source, dest, class, quota) 
                VALUES (:train_no, :train_name, :source, :dest, :class, :quota)";
        
        $this->query($sql, $data);
        return $this->db->lastInsertId();
    }

    public function addPassenger($data)
    {
        $sql = "INSERT INTO passengers (user_id, book_id, f_name, l_name, age, gender, berth, phn_no) 
                VALUES (:user_id, :book_id, :f_name, :l_name, :age, :gender, :berth, :phn_no)";
        
        $this->query($sql, $data);
    }

    public function getBookingById($id)
    {
        return $this->fetch("SELECT * FROM booking WHERE booking_id = :id", ['id' => $id]);
    }

    public function getPassengersByBookingId($bookId)
    {
        return $this->fetchAll("SELECT * FROM passengers WHERE book_id = :book_id", ['book_id' => $bookId]);
    }

    public function getPassengerByPnr($pnr)
    {
        // Legacy p_id seems to be treated as PNR or at least the search key.
        return $this->fetchAll("SELECT * FROM passengers WHERE p_id = :pnr", ['pnr' => $pnr]);
    }

    public function getTicketsByUserId($userId)
    {
        // Fetch tickets (passengers) booked by this user.
        // Joining booking table to get train info.
        // Legacy: "select * from passengers join booking on booking.id=passengers.p_id" -> This legacy join looks suspicious if p_id is passenger ID and ID is booking ID??
        // Correct Logic: passengers.book_id = booking.booking_id (or just id if it is auto increment pk).
        // Let's check BookingModel createBooking: "INSERT INTO booking..." -> ID is booking_id usually?
        // Let's assume booking table PK is booking_id (based on getBookingById: "WHERE booking_id = :id").
        // Passengers has book_id.
        return $this->fetchAll("SELECT * FROM passengers 
                                JOIN booking ON booking.booking_id = passengers.book_id 
                                WHERE passengers.user_id = :user_id 
                                ORDER BY booking.booking_id DESC", 
                                ['user_id' => $userId]);
    }
}
