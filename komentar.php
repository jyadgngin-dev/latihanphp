<html>
    <head>
        <title>Menghitung luas Lingkaran</title>
</head>
<body>
    <?php
//konstanta unutk nilai judul 
define ("judul","hitung luas lingkaran");
//konstanata untuk nilai phi 
define ("PHI",3.14);
echo judul;
$r = 10;
echo "<br>jari jari:$r<br>";
$luas= PHI *$r *$r;
echo"luas Lingkaran=$luas";
?>
</body>
</html>