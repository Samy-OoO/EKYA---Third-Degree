<?php
class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) redirect('/');
        $this->view('auth/login');
    }

    public function login()
    {
        $email = strtolower(trim($_POST['email'] ?? ''));
        $user = User::findByEmail($email);

        // same message for a wrong email and a wrong password, so nobody can test which emails exist
        if (!$user || !password_verify($_POST['password'] ?? '', $user['password_hash'])) {
            flash('error', 'Wrong email or password.');
            redirect('/login');
        }
        if (!$user['is_active']) {
            flash('error', 'This account has been disabled. Contact an admin.');
            redirect('/login');
        }

        Auth::login($user);
        flash('success', 'Welcome, ' . $user['name'] . '.');
        redirect('/');
    }

    public function logout()
    {
        Auth::logout();
        session_start();
        flash('success', 'You have been logged out.');
        redirect('/');
    }
}
