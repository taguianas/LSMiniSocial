<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\PostModel;

class PostsController extends BaseController
{
    public function index()
    {
        return $this->response->setJSON([
            'posts' => (new PostModel())->feed(null, $this->currentUserId()),
        ]);
    }

    public function show(int $id)
    {
        $posts = (new PostModel())->feed($id, $this->currentUserId());

        if ($posts === []) {
            return $this->response->setStatusCode(404)->setJSON(['error' => lang('App.postNotFound')]);
        }

        return $this->response->setJSON(['post' => $posts[0]]);
    }

    public function create()
    {
        $content = trim((string) ($this->request->getPost('content') ?? $this->jsonInput('content')));

        if ($content === '') {
            return $this->response->setStatusCode(422)->setJSON(['error' => lang('App.contentRequired')]);
        }

        $model = new PostModel();
        $id = $model->insert([
            'user_id' => $this->currentUserId(),
            'content' => $content,
            'image' => $this->storeUploadedImage('image', 'posts'),
        ]);

        return $this->response->setStatusCode(201)->setJSON([
            'post' => $model->feed((int) $id, $this->currentUserId())[0] ?? null,
        ]);
    }

    public function update(int $id)
    {
        $model = new PostModel();
        $post = $model->find($id);

        if ($post === null) {
            return $this->response->setStatusCode(404)->setJSON(['error' => lang('App.postNotFound')]);
        }

        if ((int) $post['user_id'] !== $this->currentUserId()) {
            return $this->response->setStatusCode(403)->setJSON(['error' => lang('App.notAllowed')]);
        }

        $content = trim((string) $this->jsonInput('content'));

        if ($content === '') {
            return $this->response->setStatusCode(422)->setJSON(['error' => lang('App.contentRequired')]);
        }

        $model->update($id, ['content' => $content]);

        return $this->response->setJSON(['post' => $model->feed($id, $this->currentUserId())[0] ?? null]);
    }

    public function delete(int $id)
    {
        $model = new PostModel();
        $post = $model->find($id);

        if ($post === null) {
            return $this->response->setStatusCode(404)->setJSON(['error' => lang('App.postNotFound')]);
        }

        if ((int) $post['user_id'] !== $this->currentUserId()) {
            return $this->response->setStatusCode(403)->setJSON(['error' => lang('App.notAllowed')]);
        }

        $model->delete($id);

        return $this->response->setJSON(['deleted' => true]);
    }

    private function jsonInput(string $key): mixed
    {
        $json = $this->request->getJSON(true);

        return is_array($json) ? ($json[$key] ?? null) : null;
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
