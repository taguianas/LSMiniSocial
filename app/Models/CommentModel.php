<?php

namespace App\Models;

use CodeIgniter\Model;

class CommentModel extends Model
{
    protected $table         = 'comments';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['user_id', 'post_id', 'content', 'created_at'];
    protected $useTimestamps = false;

    public function forPost(int $postId): array
    {
        return $this->select('comments.*, users.username')
            ->join('users', 'users.id = comments.user_id')
            ->where('post_id', $postId)
            ->orderBy('comments.created_at', 'ASC')
            ->findAll();
    }
}
