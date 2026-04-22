<?php
$conexion= new mysqli('localhost','root','','');
if($conexion->connect_errno)
   {   
     echo "Error al conectar a la base de datos";
     exit;

   }

 //if(isset($_POST['login'])){
$u=$_POST['usuario'];
$c=$_POST['clave'];
$c=$c;

$sql="SELECT * FROM usuarios WHERE USUARIO  ='$u' AND contrasena='$c'";

if(!$consulta=$conexion->query($sql))  
   echo "Error al realizar la consulta";

        //if consulta
else {
         $filas=mysqli_num_rows($consulta);

        if($filas==0)
           echo  "<script> alert('Error de ususario o contrasena');</script>";

        else
           header('location:bienvenido.html');
}//fin else
  // }//fin del if
?>