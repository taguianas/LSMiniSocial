<?php

namespace App\Controllers;

use App\Models\PostModel;
use App\Models\UserModel;

class ProfileController extends BaseController
{
    public function index()
    {
        $userModel = new UserModel();
        $user = $userModel->find($this->currentUserId());

        if ($this->request->getMethod() === 'POST') {
            $update = [
                'username' => trim((string) $this->request->getPost('username')),
            ];
            $errors = [];
            $password = (string) $this->request->getPost('password');

            if ($update['username'] === '') {
                $errors['username'] = lang('App.usernameRequired');
            }

            if ($password !== '') {
                if (strlen($password) < 8) {
                    $errors['password'] = lang('App.passwordLength');
                } elseif (! preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/', $password)) {
                    $errors['password'] = lang('App.passwordComplexity');
                } elseif (isset($user['password']) && password_verify($password, $user['password'])) {
                    $errors['password'] = lang('App.passwordSame');
                } else {
                    $update['password'] = password_hash($password, PASSWORD_DEFAULT);
                }
            }

            $image = $this->storeUploadedImage('profile_picture', 'avatars');
            if ($image !== null) {
                $update['profile_pic'] = $image;
            }

            if ($errors !== []) {
                $user = array_merge($user ?? [], $update);

                return $this->profileView($user, $errors);
            }

            $userModel->update($this->currentUserId(), $update);
            $this->session->set('username', $update['username']);

            return redirect()->to('/profile')->with('message', lang('App.profileUpdated'));
        }

        return $this->profileView($user ?? [], []);
    }

    public function deleteAccount()
    {
        (new UserModel())->delete($this->currentUserId(), true);
        $this->session->destroy();

        return redirect()->to('/');
    }

    private function profileView(array $user, array $errors): string
    {
        return $this->render('profile/index', [
            'user' => $user,
            'errors' => $errors,
            'posts' => (new PostModel())->where('user_id', $this->currentUserId())->orderBy('created_at', 'DESC')->findAll(),
            'title' => lang('App.profile'),
        ]);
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
