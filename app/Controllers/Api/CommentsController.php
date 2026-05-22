<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\CommentModel;
use App\Models\PostModel;

class CommentsController extends BaseController
{
    public function index(int $postId)
    {
        return $this->response->setJSON([
            'comments' => (new CommentModel())->forPost($postId),
        ]);
    }

    public function create(int $postId)
    {
        if ((new PostModel())->find($postId) === null) {
            return $this->response->setStatusCode(404)->setJSON(['error' => lang('App.postNotFound')]);
        }

        $content = trim((string) ($this->request->getPost('content') ?? $this->jsonInput('content')));

        if ($content === '') {
            return $this->response->setStatusCode(422)->setJSON(['error' => lang('App.contentRequired')]);
        }

        $model = new CommentModel();
        $id = $model->insert([
            'post_id' => $postId,
            'user_id' => $this->currentUserId(),
            'content' => $content,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return $this->response->setStatusCode(201)->setJSON([
            'comment' => $model->select('comments.*, users.username')
                ->join('users', 'users.id = comments.user_id')
                ->find((int) $id),
            'comments_count' => $model->where('post_id', $postId)->countAllResults(),
        ]);
    }

    public function delete(int $id)
    {
        $model = new CommentModel();
        $comment = $model->find($id);

        if ($comment === null) {
            return $this->response->setStatusCode(404)->setJSON(['error' => lang('App.commentNotFound')]);
        }

        if ((int) $comment['user_id'] !== $this->currentUserId()) {
            return $this->response->setStatusCode(403)->setJSON(['error' => lang('App.notAllowed')]);
        }

        $postId = (int) $comment['post_id'];
        $model->delete($id);

        return $this->response->setJSON([
            'deleted' => true,
            'comments_count' => $model->where('post_id', $postId)->countAllResults(),
        ]);
    }

    private function jsonInput(string $key): mixed
    {
        $json = $this->request->getJSON(true);

        return is_array($json) ? ($json[$key] ?? null) : null;
    }
}
