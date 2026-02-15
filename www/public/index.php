<?php

use Meum\App\App;
use Meum\Request\RequestMaker;

require_once __DIR__ . '/../meum/autoloader.php';

registerAutoloader(__DIR__ . '/../app');

App::run(RequestMaker::make());
