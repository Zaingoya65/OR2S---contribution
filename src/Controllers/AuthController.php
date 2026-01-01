<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\UserModel;

class AuthController extends Controller
{
    private $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function login()
    {
        $this->render('auth/login', ['title' => 'Login']);
    }

    public function handleLogin()
    {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'];
            $password = $_POST['password'];

            $user = $this->userModel->findByEmail($email);

            // Legacy MD5 check - migrating to password_verify recommended for new apps
            if ($user && $user['password'] === md5($password)) {
                $_SESSION['id'] = $user['id'];
                header("Location: ../index.php"); // Adjust path as needed based on routing
                die;
            } else {
                $this->render('auth/login', [
                    'title' => 'Login',
                    'error' => 'Wrong username or password!'
                ]);
            }
        }
    }

    public function register()
    {
        $this->render('auth/register', ['title' => 'Register']);
    }

    public function handleRegister()
    {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'f_name' => $_POST['fname'],
                'l_name' => $_POST['lname'],
                'mobile' => $_POST['mobile'],
                'email' => $_POST['mail'],
                'password' => md5($_POST['password']), // Keeping MD5 for consistency with legacy
                'date_of_birth' => $_POST['age'], // Note: field name mismatch in legacy code 'age' vs 'date_of_birth'
                'gender' => $_POST['gender'],
                'city' => $_POST['city'],
                'state' => $_POST['state'],
                'pin' => $_POST['pincode']
            ];

            try {
                $this->userModel->createUser($data);
                header("Location: ./login.php");
                die;
            } catch (\Exception $e) {
                // In a real app, check for duplicate entry codes, etc.
                $this->render('auth/register', [
                    'title' => 'Register',
                    'error' => 'Registration failed. Email might already be in use.' . $e->getMessage()
                ]);
            }
        }
    }

    public function logout()
    {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        if (isset($_SESSION['id'])) {
            unset($_SESSION['id']);
        }
        session_destroy();
        header("Location: ../index.php");
        die;
    }
}
