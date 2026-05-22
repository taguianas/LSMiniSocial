<?php

namespace App\Controllers;

use App\Models\PostModel;

class FeedController extends BaseController
{
    public function index(): string
    {
        return $this->render('feed/index', [
            'posts' => (new PostModel())->feed(null, $this->currentUserId()),
            'title' => lang('App.home'),
        ]);
    }
}
