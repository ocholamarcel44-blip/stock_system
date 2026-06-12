<?php

if(!function_exists('getSetting')){

    function getSetting($conn, $key){
        $res = mysqli_query($conn,
            "SELECT setting_value FROM settings WHERE setting_key='$key'"
        );

        $row = mysqli_fetch_assoc($res);
        return $row['setting_value'] ?? null;
    }

}
?>