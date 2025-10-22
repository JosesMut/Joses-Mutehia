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
    public function about (Request $request, Response $response) {
        $this->setLayout('main');
        return $this->render('frontend/about');
    }
        public function products(Request $request, Response $response) {
        $this->setLayout('main');
        return $this->render('frontend/products');
    }
       public function CSR(Request $request, Response $response) {
        $this->setLayout('main');
        return $this->render('frontend/CSR');
    }
          public function Features(Request $request, Response $response) {
        $this->setLayout('main');
        return $this->render('frontend/Features');
    }
          public function contact(Request $request, Response $response) {
        $this->setLayout('main');
        return $this->render('frontend/contact');
    }
         public function careers(Request $request, Response $response) {
        $this->setLayout('main');
        return $this->render('frontend/careers');
    }
    public function BirthdayNominations(Request $request, Response $response) {
        $this->setLayout('main');
        return $this->render('frontend/Birthday Nominations');
    }
    }

