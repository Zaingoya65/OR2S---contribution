<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\UserModel;
use App\Models\TrainModel;
use App\Models\BookingModel;

class PageController extends Controller
{
    private $userModel;
    private $trainModel;
    private $bookingModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->trainModel = new TrainModel();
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
        return null;
    }

    public function about()
    {
        $user = $this->getUserData();
        $this->render('pages/about', [
            'title' => 'About Us',
            'activePage' => 'about',
            'user' => $user
        ]);
    }

    public function contact()
    {
        $user = $this->getUserData();
        $this->render('pages/contact', [
            'title' => 'Contact Us',
            'activePage' => 'contact',
            'user' => $user
        ]);
    }

    public function pnr()
    {
        // This handles both GET (show form) and POST (search)
        // If POST, search and show results ON the same page (or new view).
        // Legacy pnr.php handled both in one file.
        
        $user = $this->getUserData();
        $pnrResults = [];
        $searchPerformed = false;

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['search'])) {
            $pnr = $_POST['getdata'];
            $pnrResults = $this->bookingModel->getPassengerByPnr($pnr);
            $searchPerformed = true;
        }

        $this->render('pages/pnr', [
            'title' => 'PNR Enquiry',
            'activePage' => 'pnr',
            'user' => $user,
            'pnrResults' => $pnrResults,
            'searchPerformed' => $searchPerformed
            // Pass query back if used in form value?
        ]);
    }

    public function schedule()
    {
        $user = $this->getUserData();
        $trainSchedule = [];
        $stops = [];
        $searchPerformed = false;
        $trainInfo = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['search'])) {
            $trainNum = $_POST['train_num'] ?? $_POST['getdata'] ?? ''; 
            // Fallback for legacy view compatibility if needed
            
            if (!empty($trainNum)) {
                $trainSchedule = $this->trainModel->getTrainSchedule($trainNum);
                $trainInfo = $this->trainModel->getTrainDetails($trainNum);
                
                if ($trainInfo) {
                    $stops = $this->trainModel->getStopsByDivision($trainInfo['division_id']);
                }
                $searchPerformed = true;
            }
        }

        $this->render('pages/schedule', [
            'title' => 'Train Schedule',
            'activePage' => 'schedule',
            'user' => $user,
            'trainSchedule' => $trainSchedule,
            'stops' => $stops,
            'searchPerformed' => $searchPerformed,
            'trainNum' => $trainNum ?? '' 
        ]);
    }
}
