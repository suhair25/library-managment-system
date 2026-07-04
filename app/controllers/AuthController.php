<?php
/**
 * Auth Controller - Login and Logout
 */

require_once dirname(__DIR__) . '/core/Controller.php';
require_once dirname(__DIR__) . '/models/User.php';

class AuthController extends Controller
{
    private User $userModel;

    public function __construct()
    {
        parent::__construct();
        $this->userModel = new User();
    }

    /**
     * Show login form
     */
    public function login(): void
    {
        if (Auth::check()) {
            $this->redirect('dashboard');
            return;
        }

        $this->view('auth/login', ['config' => $this->config], false);
    }

    /**
     * Process login form
     */
    public function authenticate(): void
    {
        if (!$this->verifyCsrf()) {
            Flash::error('Invalid security token. Please try again.');
            $this->redirect('auth/login');
            return;
        }

        $username = $this->input('username');
        $password = $this->input('password');

        if (empty($username) || empty($password)) {
            Flash::error('Username and password are required.');
            $this->redirect('auth/login');
            return;
        }

        $user = $this->userModel->findByUsernameOrEmail($username);

        if (!$user || !$this->userModel->verifyPassword($password, $user['password'])) {
            Flash::error('Invalid username or password.');
            $this->redirect('auth/login');
            return;
        }

        Auth::login($user);
        Flash::success('Welcome back, ' . $user['username'] . '!');
        $this->redirect('dashboard');
    }

    /**
     * Logout and destroy session
     */
    public function logout(): void
    {
        Auth::logout();
        Flash::success('You have been logged out successfully.');
        $this->redirect('auth/login');
    }
}
