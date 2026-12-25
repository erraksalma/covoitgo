<?php
require_once __DIR__.'/../includes/functions.php';
require_post();
$_SESSION=[];
session_destroy();
go('/');
