<?php

namespace App\Controllers;

use App\Models\PostModel;

class PostController extends BaseController
{
    public function create()
    {
        if ($this->request->getMethod() === 'POST') {
            $content = trim((string) $this->request->getPost('content'));

            if ($content === '') {
                return $this->render('posts/form', [
                    'errors' => ['content' => lang('App.contentRequired')],
                    'post' => ['content' => $content],
                    'title' => lang('App.createPost'),
                    'action' => '/post/create',
                ]);
            }

            (new PostModel())->insert([
                'user_id' => $this->currentUserId(),
                'content' => $content,
                'image' => $this->storeUploadedImage('image', 'posts'),
            ]);

            return redirect()->to('/home')->with('message', lang('App.postCreated'));
        }

        return $this->render('posts/form', [
            'errors' => [],
            'post' => ['content' => ''],
            'title' => lang('App.createPost'),
            'action' => '/post/create',
        ]);
    }

    public function edit(int $id)
    {
        $model = new PostModel();
        $post = $model->find($id);

        if ($post === null || (int) $post['user_id'] !== $this->currentUserId()) {
            return redirect()->to('/home')->with('error', lang('App.notAllowed'));
        }

        if ($this->request->getMethod() === 'POST') {
            $content = trim((string) $this->request->getPost('content'));

            if ($content === '') {
                $post['content'] = $content;

                return $this->render('posts/form', [
                    'errors' => ['content' => lang('App.contentRequired')],
                    'post' => $post,
                    'title' => lang('App.editPost'),
                    'action' => '/post/edit/' . $id,
                ]);
            }

            $update = ['content' => $content];
            $image = $this->storeUploadedImage('image', 'posts');

            if ($image !== null) {
                $update['image'] = $image;
            }

            $model->update($id, $update);

            return redirect()->to('/home')->with('message', lang('App.postUpdated'));
        }

        return $this->render('posts/form', [
            'errors' => [],
            'post' => $post,
            'title' => lang('App.editPost'),
            'action' => '/post/edit/' . $id,
        ]);
    }

    public function delete(int $id)
    {
        $model = new PostModel();
        $post = $model->find($id);

        if ($post !== null && (int) $post['user_id'] === $this->currentUserId()) {
            $model->delete($id);
        }

        return redirect()->to('/home');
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
