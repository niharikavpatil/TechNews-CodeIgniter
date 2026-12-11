<?php
namespace App\Controllers;

class Auth extends BaseController
{
    public function login()
    {
        return view('pages/login');
    }

    public function authenticate()
    {
        $session = session();
        $identity = $this->request->getPost('identity');
        $password = $this->request->getPost('password');

        $user = db_connect()->table('users')
            ->groupStart()
                ->where('email', $identity)
                ->orWhere('username', $identity)
            ->groupEnd()
            ->get()
            ->getRowArray();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            return redirect()->back()
                ->with('error', 'Invalid username/email or password.');
        }

        $session->regenerate();
        $session->set([
            'user_id' => $user['id'],
            'username' => $user['username'],
            'role' => $user['role'],
            'isLoggedIn' => true
        ]);

        return redirect()->to(base_url('/'));
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('/'));
    }

    public function forgot()
    {
        return view('pages/forgot');
    }

    public function subscribe()
    {
        if ($this->request->is('post')) {
            $email = trim($this->request->getPost('email'));

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return redirect()->back()->with('error', 'Enter a valid email address.');
            }

            $db = db_connect();
            $exists = $db->table('subscribers')
                ->where('email', $email)
                ->countAllResults();

            if (!$exists) {
                $db->table('subscribers')->insert([
                    'email' => $email,
                    'created_at' => date('Y-m-d H:i:s')
                ]);
            }

            return redirect()->to(base_url('subscribe'))
                ->with('success', 'Thank you for subscribing!');
        }

        return view('pages/subscribe');
    }
}

