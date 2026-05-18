<?php
$servername="localhost";
$username="root";   
$password="";
$dbname="dht_db";
$conn=mysqli_connect($servername,$username,$password,$dbname,3307);
if(!$conn){
    die("Connection failed: ".mysqli_connect_error());
}
$select=mysqli_query($conn, "SELECT * FROM dht_data");
if(mysqli_num_rows($select)>0){
    ?>
    <table border="2">
        <tr>
            <th>ID</th>
            <th>Temperature</th>
            <th>Humidity</th>
            <th>Time</th>
        </tr>
    <?php
    while($row=mysqli_fetch_assoc($select)){
        ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['Temperature']; ?></td>
            <td><?php echo $row['Humidity']; ?></td>
            <td><?php echo $row['time']; ?></td>
        </tr>
        <?php
        
    }
}
