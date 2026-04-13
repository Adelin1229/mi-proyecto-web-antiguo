<?php
session_start();

if(Session::getUID()=="") {

    $user = $_POST['mail'];
    $pass = sha1(md5($_POST['password'])); // 🔥 CORREGIDO

    $base = new Database();
    $con = $base->connect();

    $sql = "SELECT * FROM user 
            WHERE (email='$user' OR username='$user') 
            AND password='$pass' 
            AND is_active=1";

    $query = $con->query($sql);

    $found = false;
    $userid = null;

    while($r = $query->fetch_array()){
        $found = true;
        $userid = $r['id'];
    }

    if($found == true) {
        Session::setUID($userid); // 🔥 CORREGIDO

        echo "Cargando...";
        echo "<script>window.location='index.php?view=home';</script>";

    } else {
        echo "<script>alert('Usuario o contraseña incorrectos');</script>";
        echo "<script>window.location='index.php?view=login';</script>";
    }

} else {
    echo "<script>window.location='index.php?view=home';</script>";
}
?>