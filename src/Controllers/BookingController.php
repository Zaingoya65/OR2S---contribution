<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\TrainModel;
use App\Models\UserModel;

use App\Models\BookingModel;

class BookingController extends Controller
{
    private $trainModel;
    private $userModel;
    private $bookingModel;

    public function __construct()
    {
        $this->trainModel = new TrainModel();
        $this->userModel = new UserModel();
        $this->bookingModel = new BookingModel();
    }

    public function index()
    {
        // Session starting should ideally be in a bootstrap file or middleware
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        $user = null;
        if (isset($_SESSION['id'])) {
            $user = $this->userModel->findById($_SESSION['id']);
        }

        $stops = $this->trainModel->getAllStops();
        $classes = $this->trainModel->getClasses();
        $quotas = $this->trainModel->getQuotas();

        $this->render('home', [
            'title' => 'Home',
            'activePage' => 'home',
            'user' => $user,
            'stops' => $stops,
            'classes' => $classes,
            'quotas' => $quotas
        ]);
    }

    public function trainList()
    {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        $user = null;
        if (isset($_SESSION['id'])) {
            $user = $this->userModel->findById($_SESSION['id']);
        }
        
        $stops = $this->trainModel->getAllStops();
        $classes = $this->trainModel->getClasses();
        $quotas = $this->trainModel->getQuotas();
        
        $trainResults = [];
        $searchParams = [];
        $errorMsg = '';
        
        if (isset($_GET['from']) && isset($_GET['to'])) {
            $searchParams = [
                'from' => $_GET['from'],
                'to' => $_GET['to'],
                'date' => $_GET['date'] ?? date('Y-m-d'),
                'class' => $_GET['class'] ?? '',
                'quota' => $_GET['quota'] ?? ''
            ];
            
            if ($_GET['from'] == $_GET['to']) {
                $errorMsg = 'From Station and To Station are not be same. Please select another!!!';
            } else {
                $trainResults = $this->trainModel->searchTrains($_GET['from'], $_GET['to']);
            }
        }

        $this->render('train_list', [
            'title' => 'Train List',
            'activePage' => 'train_list',
            'user' => $user,
            'stops' => $stops,
            'classes' => $classes,
            'quotas' => $quotas,
            'trainResults' => $trainResults,
            'searchParams' => $searchParams,
            'errorMsg' => $errorMsg
        ]);
    }

    public function bookTicket()
    {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['id'])) {
            header("Location: ../auth/login.php");
            die;
        }

        $user = $this->userModel->findById($_SESSION['id']);

        // Fetch query params
        $trainId = $_GET['train_id'] ?? '';
        $trainName = $_GET['train_name'] ?? '';
        $fromId = $_GET['from'] ?? '';
        $toId = $_GET['to'] ?? '';
        $classId = $_GET['class'] ?? '';
        $quotaId = $_GET['quota'] ?? '';
        $date = $_GET['date'] ?? '';
        $arrTime = $_GET['arr_time'] ?? '';
        $deptTime = $_GET['dept_time'] ?? '';

        // Fetch display details
        $fromStation = $this->trainModel->getStopById($fromId);
        $toStation = $this->trainModel->getStopById($toId);
        $classInfo = $this->trainModel->getClassById($classId);
        $quotaInfo = $this->trainModel->getQuotaById($quotaId);
        $berths = $this->trainModel->getAllBerths();

        $this->render('booking/book_ticket', [
            'title' => 'Add Ticket',
            'activePage' => 'reservation', // Assuming distinct active page
            'user' => $user,
            'trainId' => $trainId,
            'trainName' => $trainName,
            'fromStation' => $fromStation,
            'toStation' => $toStation,
            'classInfo' => $classInfo,
            'quotaInfo' => $quotaInfo,
            'date' => $date,
            'arrTime' => $arrTime,
            'deptTime' => $deptTime,
            'berths' => $berths
        ]);
    }

    public function processBooking()
    {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['id'])) {
            header("Location: ../auth/login.php");
            die;
        }

        $user = $this->userModel->findById($_SESSION['id']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // ReCaptcha check could go here, omitting for brevity/local testing as per previous flow which relied on client-side or specific keys
            // In a real refactor, move secrets to config.
            
            $bookingData = [
                'train_no' => $_POST['train_no'],
                'train_name' => $_POST['train_name'],
                'source' => $_POST['from'],
                'dest' => $_POST['to'],
                'class' => $_POST['class'],
                'quota' => $_POST['quota']
            ];

            $bookingId = $this->bookingModel->createBooking($bookingData);

            // Add Passengers
            if (isset($_POST['f_name'])) {
                for ($i = 0; $i < count($_POST['f_name']); $i++) {
                    $passengerData = [
                        'user_id' => $_SESSION['id'],
                        'book_id' => $bookingId,
                        'f_name' => $_POST['f_name'][$i],
                        'l_name' => $_POST['l_name'][$i],
                        'age' => $_POST['age'][$i],
                        'gender' => $_POST['gender'][$i],
                        'berth' => $_POST['berth'][$i],
                        'phn_no' => $_POST['phnum'][0] // Assuming one contact number for all, or array matches. Note legacy code used $_POST['phnum'][$i] but HTML might supply one array or single input.
                        // Checking legacy HTML: <input type="number" id="phnum" name="phnum" ...> -> wait, name="phnum" usually implies one value if not phnum[]. 
                        // The legacy PHP code used `$_POST['phnum'][$i]`. This implies the input might be dynamically generated or I misread the legacy HTML.
                        // In legacy HTML: `name="phnum"`. This is a single input.
                        // However legacy PHP loop: `$phn=$_POST['phnum'][$i];`. 
                        // If it's a single input in HTML, $_POST['phnum'] is a string. accessing [$i] on a string returns a char!
                        // This might have been a bug in legacy or it relies on JS duplicating the phone input? 
                        // The legacy HTML shows `<div class="detail"> ... <input ... name="phnum">` outside the loop. 
                        // So it's likely single. I will treat it as single for the Booking (Review) phase for now.
                    ];
                    // Correcting Phone Logic based on probable intent: One phone per booking usually, or per passenger?
                    // Legacy HTML showed one contact input.
                    $passengerData['phn_no'] = is_array($_POST['phnum']) ? $_POST['phnum'][$i] : $_POST['phnum'];

                    $this->bookingModel->addPassenger($passengerData);
                }
            }

            // After processing, render the review page (which was previously booking.php)
            // We need to fetch what we just saved to display it? Or just pass detailed params.
            // Better to fetch to confirm it saved.
            
            $booking = $this->bookingModel->getBookingById($bookingId);
            $passengers = $this->bookingModel->getPassengersByBookingId($bookingId);

            $this->render('booking/review_journey', [
               'title' => 'Review Journey', 
               'activePage' => 'reservation',
               'user' => $user,
               'booking' => $booking,
               'passengers' => $passengers
            ]);

        }
    }
}
