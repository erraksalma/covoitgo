<?php
$envPath=dirname(__DIR__).'/.env';
if(!is_file($envPath)){
    http_response_code(500);
    exit('Fichier .env absent.');
}

$env=parse_ini_file($envPath,false,INI_SCANNER_RAW);
if($env===false){
    http_response_code(500);
    exit('Le fichier .env est illisible.');
}

// Cette variable permet de choisir la base au lancement sans modifier .env.
$databaseOverride=getenv('COVOITGO_DATABASE');
$databaseName=$databaseOverride!==false&&$databaseOverride!==''
    ? $databaseOverride
    : ($env['MYSQL_DATABASE']??'covoitgo');

mysqli_report(MYSQLI_REPORT_ERROR|MYSQLI_REPORT_STRICT);
try{
    $conn=new mysqli(
        $env['MYSQL_HOST']??'127.0.0.1',
        $env['MYSQL_USER']??'',
        $env['MYSQL_PASSWORD']??'',
        $databaseName,
        (int)($env['MYSQL_PORT']??3306)
    );
    $conn->set_charset('utf8mb4');
}catch(mysqli_sql_exception $error){
    http_response_code(500);
    exit('Connexion MySQL impossible. Vérifiez que MySQL est démarré et que la configuration locale est correcte.');
}
