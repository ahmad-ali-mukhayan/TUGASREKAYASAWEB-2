<?php
function curl($url){
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    $output = curl_exec($ch);
    curl_close($ch);
    return $output;
}

//alamat localhost untuk file getWisata.php, ambil hasil export JSON
$send = curl('http://localhost/rekayasaweb/json/getWisata.php');

//mengubah data JSON menjadi array
$data = json_decode($send, TRUE);

foreach($data as $row){
    echo $row["id_wisata"]."<br>";
    echo $row["kota"]."<br>";
    echo $row["landmark"]."<br>";
    echo $row["tarif"]."<br>";
    
}

echo "<h3>Tugas</h3>";
echo "<table border='1' cellpadding='5' cellspacing='0'>";
echo "<tr><th>KOTA</th><th>LANDMARK</th><th>TARIF</th></tr>";

foreach($data as $row){
    echo "<tr>";
    echo "<td>".$row["kota"]."</td>";
    echo "<td>".$row["landmark"]."</td>";
    echo "<td>".$row["tarif"]."</td>";
    echo "</tr>";
}

echo "</table>";
?>