<?php 

if ( !session_id() ) {
	session_start();
}
// status_vote: gk, blh, uda
require_once '../app/init.php';
$app = new App;
// http://localhost/phpmyadmin/index.php?route=/sql&db=db_vote&table=mahasiswa&pos=0