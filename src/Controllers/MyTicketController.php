<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\UserModel;
use App\Models\BookingModel;

class MyTicketController extends Controller
{
    private $userModel;
    private $bookingModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->bookingModel = new BookingModel();
    }

    private function getUserData()
    {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        if (isset($_SESSION['id'])) {
            return $this->userModel->findById($_SESSION['id']);
        }
        return null; // Should redirect to login usually
    }

    public function index()
    {
        $user = $this->getUserData();
        if (!$user) {
            header("Location: ../auth/login.php");
            exit;
        }

        // Logic from legacy myticket.php: 
        // $query = "select * from passengers join booking on booking.id=passengers.p_id"; 
        // Users should only see THEIR tickets. Legacy code fetched ALL? 
        // Legacy MyTicket logic: "select * from passengers join booking on booking.id=passengers.p_id" 
        // It didn't filter by user ID?! That's a security flaw in legacy.
        // I will fix this: Filter by user_id from session.
        
        $tickets = $this->bookingModel->getTicketsByUserId($_SESSION['id']);

        $this->render('booking/myticket', [
            'title' => 'My Tickets',
            'activePage' => 'myticket',
            'user' => $user,
            'tickets' => $tickets
        ]);
    }
}
