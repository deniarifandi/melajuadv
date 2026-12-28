<?php

namespace App\Controllers;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('logged_in')) {
            return redirect()->to(base_url('admin'));
        }

        if ($this->request->getMethod() === 'POST') {
            $rules = [
                'username' => 'required',
                'password' => 'required',
            ];

            if (! $this->validate($rules)) {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }

            $username = (string) $this->request->getPost('username');
            $password = (string) $this->request->getPost('password');

            $expectedUsername = (string) env('AUTH_USERNAME', 'admin');
            $expectedPassword = (string) env('AUTH_PASSWORD', 'melajuadv123');

            if (hash_equals($expectedUsername, $username) && hash_equals($expectedPassword, $password)) {
                session()->regenerate(true);
                session()->set([
                    'logged_in' => true,
                    'username'  => $username,
                ]);

                return redirect()->to(base_url('admin'));
            }

            return redirect()->back()->withInput()->with('error', 'Username atau password salah.');
        }

        return view('auth/login');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to(base_url('/'));
    }
}
