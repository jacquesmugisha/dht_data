<?php
$servername="localhost";
$username="root";
$password="";
$dbname="dht_db";
$conn=mysqli_connect($servername,$username,$password,$dbname);
if(!$conn){
    die("Connection failed: ".mysqli_connect_error());
}   
$temperature = $_GET['temperature'];
$humidity = $_GET['humidity'];
$sql = "INSERT INTO dht_data(temperature, humidity)
        VALUES('$temperature', '$humidity')";
if(mysqli_query($conn,$sql)){
    echo "Inserted";
}else{
    echo mysqli_error($conn);
}