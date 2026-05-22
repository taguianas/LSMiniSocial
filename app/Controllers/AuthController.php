<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function signUp()
    {
        if ($this->request->getMethod() === 'POST') {
            $data = [
                'email' => strtolower(trim((string) $this->request->getPost('email'))),
                'username' => trim((string) $this->request->getPost('username')),
            ];

            $rules = [
                'email' => [
                    'rules' => 'required|valid_email|is_unique[users.email]',
                    'errors' => [
                        'valid_email' => lang('App.invalidEmail'),
                        'is_unique' => lang('App.emailRegistered'),
                    ],
                ],
                'password' => [
                    'rules' => 'required|min_length[8]|regex_match[/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/]',
                    'errors' => [
                        'min_length' => lang('App.passwordLength'),
                        'regex_match' => lang('App.passwordComplexity'),
                    ],
                ],
                'repeat_password' => [
                    'rules' => 'matches[password]',
                    'errors' => [
                        'matches' => lang('App.passwordMismatch'),
                    ],
                ],
            ];

            if (! filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                return $this->render('auth/sign_up', [
                    'errors' => ['email' => lang('App.invalidEmail')],
                    'old' => $data,
                    'title' => lang('App.signUp'),
                ]);
            }

            if (! $this->emailDomainIsAllowed($data['email'])) {
                return $this->render('auth/sign_up', [
                    'errors' => ['email' => lang('App.emailDomain')],
                    'old' => $data,
                    'title' => lang('App.signUp'),
                ]);
            }

            if (! $this->validate($rules)) {
                return $this->render('auth/sign_up', [
                    'errors' => $this->validator->getErrors(),
                    'old' => $data,
                    'title' => lang('App.signUp'),
                ]);
            }

            $profilePic = $this->storeUploadedImage('profile_picture', 'avatars');
            $username = $data['username'] !== '' ? $data['username'] : strstr($data['email'], '@', true);

            (new UserModel())->insert([
                'email' => $data['email'],
                'password' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
                'username' => $username,
                'profile_pic' => $profilePic,
            ]);

            return redirect()->to('/sign-in')->with('message', lang('App.accountCreated'));
        }

        return $this->render('auth/sign_up', [
            'errors' => [],
            'old' => [],
            'title' => lang('App.signUp'),
        ]);
    }

    public function signIn()
    {
        if ($this->request->getMethod() === 'POST') {
            $email = strtolower(trim((string) $this->request->getPost('email')));
            $password = (string) $this->request->getPost('password');

            if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return $this->render('auth/sign_in', [
                    'errors' => ['email' => lang('App.invalidEmail')],
                    'old' => ['email' => $email],
                    'title' => lang('App.signIn'),
                ]);
            }

            $user = (new UserModel())->findByEmail($email);

            if ($user === null || ! password_verify($password, $user['password'])) {
                return $this->render('auth/sign_in', [
                    'errors' => ['password' => lang('App.invalidCredentials')],
                    'old' => ['email' => $email],
                    'title' => lang('App.signIn'),
                ]);
            }

            $this->session->regenerate();
            $this->session->set([
                'user_id' => (int) $user['id'],
                'username' => $user['username'],
                'email' => $user['email'],
            ]);

            return redirect()->to('/home');
        }

        return $this->render('auth/sign_in', [
            'errors' => [],
            'old' => [],
            'title' => lang('App.signIn'),
        ]);
    }

    public function logout()
    {
        $this->session->destroy();

        return redirect()->to('/');
    }

    private function emailDomainIsAllowed(string $email): bool
    {
        return (bool) preg_match('/@(students\.salle\.url\.edu|ext\.salle\.url\.edu|salle\.url\.edu)$/i', $email);
    }

    private function storeUploadedImage(string $field, string $folder): ?string
    {
        $file = $this->request->getFile($field);

        if ($file === null || ! $file->isValid() || $file->hasMoved()) {
            return null;
        }

        if (! str_starts_with((string) $file->getMimeType(), 'image/')) {
            return null;
        }

        $target = FCPATH . 'uploads/' . $folder;
        if (! is_dir($target)) {
            mkdir($target, 0775, true);
        }

        $name = $file->getRandomName();
        $file->move($target, $name);

        return 'uploads/' . $folder . '/' . $name;
    }
}
