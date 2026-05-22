<?php

namespace App\Models;

use CodeIgniter\Model;

class PostModel extends Model
{
    protected $table          = 'posts';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = true;
    protected $allowedFields  = ['user_id', 'content', 'image'];
    protected $useTimestamps  = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deletedField   = 'deleted_at';

    public function feed(?int $postId = null, ?int $viewerId = null): array
    {
        $builder = $this->select('posts.*, users.username, users.email, users.profile_pic')
            ->select('(SELECT COUNT(*) FROM likes WHERE likes.post_id = posts.id) AS likes_count', false)
            ->select('(SELECT COUNT(*) FROM comments WHERE comments.post_id = posts.id) AS comments_count', false)
            ->join('users', 'users.id = posts.user_id')
            ->orderBy('posts.created_at', 'DESC');

        if ($viewerId !== null) {
            $viewerId = (int) $viewerId;
            $builder->select("(SELECT COUNT(*) FROM likes WHERE likes.post_id = posts.id AND likes.user_id = {$viewerId}) AS liked_by_current", false);
        }

        if ($postId !== null) {
            $builder->where('posts.id', $postId);
        }

        return $builder->findAll();
    }
}
