<?php
//  session_start();
if($_SERVER['SERVER_NAME']=="localhost")
{
$hostname = "localhost";
$dbusername = "root";
$dbpassword = "";
$dbname="rivaado_db";
@define('SITE_NAME', 'Rivaado');
@define('SITE_URL', 'http://localhost/rivaado/');
}
else
{
$hostname = "localhost";
$dbusername = "rivaado_user";
$dbpassword = "a#Ma0bj=ucB8";
$dbname="rivaado_db";
@define('SITE_NAME', 'Rivaado');
@define('SITE_URL', 'https://websitedesigningcompanyindia.in/rivaado/cms/');
}

$conn = mysqli_connect($hostname, $dbusername, $dbpassword,$dbname);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
} 

?>