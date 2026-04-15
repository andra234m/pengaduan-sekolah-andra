<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

abstract class BaseController extends Controller
{
    protected $request;
    protected $helpers = ['url', 'form', 'session'];
    protected $session;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->session = \Config\Services::session();
    }

    protected function isLoggedIn()
    {
        return $this->session->get('logged_in') === true;
    }

    protected function getUser()
    {
        return [
            'id' => $this->session->get('user_id'),
            'nama' => $this->session->get('user_nama'),
            'email' => $this->session->get('user_email'),
            'role' => $this->session->get('user_role'),
        ];
    }
}
