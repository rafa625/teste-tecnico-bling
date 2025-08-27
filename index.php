<?php

require 'app/bootstrap.php';

setlocale(LC_ALL,'pt_BR.UTF8');
mb_internal_encoding('UTF8'); 
mb_regex_encoding('UTF8');

$apresentacao = new App\Apresentacao();
$apresentacao->run();