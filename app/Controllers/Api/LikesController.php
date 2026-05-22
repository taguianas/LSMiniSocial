<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\LikeModel;
use App\Models\PostModel;

class LikesController extends BaseController
{
    public function create(int $postId)
    {
        if ((new PostModel())->find($postId) === null) {
            return $this->response->setStatusCode(404)->setJSON(['error' => lang('App.postNotFound')]);
        }

        $model = new LikeModel();
        $existing = $model->where('post_id', $postId)->where('user_id', $this->currentUserId())->first();

        if ($existing === null) {
            $model->insert([
                'post_id' => $postId,
                'user_id' => $this->currentUserId(),
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        }

        return $this->response->setJSON([
            'liked' => true,
            'likes_count' => $model->where('post_id', $postId)->countAllResults(),
        ]);
    }

    public function delete(int $postId)
    {
        $model = new LikeModel();
        $existing = $model->where('post_id', $postId)->where('user_id', $this->currentUserId())->first();

        if ($existing !== null) {
            $model->delete((int) $existing['id']);
        }

        return $this->response->setJSON([
            'liked' => false,
            'likes_count' => $model->where('post_id', $postId)->countAllResults(),
        ]);
    }
}
