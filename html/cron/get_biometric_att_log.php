<?php
include_once '/home4/loyolabpd/public_html/inc/db/db.php';
include_once '/home4/loyolabpd/public_html/inc/users.inc/users.func.php';

        $url = "https://denobilictps.com/api_biometric_att_log?pwd=api4batt&device=893";

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL      ,$url);
        curl_setopt($ch, CURLOPT_POST      ,0);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION  ,0);
        curl_setopt($ch, CURLOPT_HEADER      ,0);  // DO NOT RETURN HTTP HEADERS
        curl_setopt($ch, CURLOPT_RETURNTRANSFER  ,1);  // RETURN THE CONTENTS OF THE CALL
        curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 6.1) AppleWebKit/535.19 (KHTML, like Gecko) Chrome/18.0.1025.152 Safari/535.19 CoolNovo/2.0.3.55");
        $c_output = curl_exec($ch);
        curl_close($ch);
        
       if(!empty($c_output)) {
 		  mysqli_query($conn, $c_output); 
       }
?>

