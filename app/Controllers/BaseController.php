<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

abstract class BaseController extends Controller
{
    protected $session;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        $this->helpers = ['form', 'url', 'text'];

        parent::initController($request, $response, $logger);

        $this->session = service('session');
    }

    protected function currentUserId(): ?int
    {
        $id = $this->session->get('user_id');

        return $id === null ? null : (int) $id;
    }

    protected function render(string $view, array $data = []): string
    {
        $data['currentUserId'] = $this->currentUserId();

        return view($view, $data);
    }
}
