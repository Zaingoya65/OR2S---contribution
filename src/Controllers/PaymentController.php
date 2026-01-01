<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\UserModel;

class PaymentController extends Controller
{
    private $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function payment() // Credit Card as default or entry
    {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        $user = null;
        if(isset($_SESSION['id'])){
            $user = $this->userModel->findById($_SESSION['id']);
        }

        $this->render('payment/creditCard', [
            'title' => 'Payment',
            'activePage' => 'payment',
            'user' => $user
        ]);
    }

    public function process() // The "confirmed" page
    {
         if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        // Simulation: Just show success
        $this->render('payment/success', [
            'title' => 'Payment Successful',
            'activePage' => 'payment'
        ]);
    }
}
