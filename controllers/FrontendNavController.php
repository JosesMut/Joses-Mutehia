<?php

namespace Merudairy\Newsite\controllers;

use sigawa\mvccore\Request;
use sigawa\mvccore\Response;
use sigawa\mvccore\Controller;

class FrontendNavController extends Controller
{
    public function index(Request $request, Response $response) {
        $this->setLayout('main');
        return $this->render('frontend/home');
    }
    public function about(Request $request, Response $response) {
        $this->setLayout('main');
        return $this->render('frontend/about');
    }

}