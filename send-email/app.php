#!/usr/bin/env php
<?php 

require "./vendor/autoload.php";

use Symfony\Component\Console\Application;


$app = new Application();

$app->add(new App\Console\MailCommand());

$app->run();