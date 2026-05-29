<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reverse Shift Array</title>

    <style>

        body{
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
        }

        .container{
            width: 500px;
            margin: 50px auto;
            background-color: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
        }

        h2{
            text-align: center;
        }

        input[type=text]{
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button{
            background-color: #4CAF50;
            color: white;
            padding: 10px 18px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover{
            background-color: #45a049;
        }

        .hasil{
            margin-top: 20px;
            background-color: #f9f9f9;
            padding: 15px;
            border-radius: 5px;
        }

    </style>

</head>
<body>

<div class="container">
    <h2>Kriptografi Reverse Shift Array</h2>
    <form method="post">
        <label>Masukkan Kalimat :</label>
        <input type="text" name="teks" placeholder="">
        <button type="submit">Proses</button>
    </form>

<?php
function encrypt($text, $shift = 3)
{
    $hurufBesar = range('A', 'Z');
    $hurufKecil = range('a', 'z');
    $hasil = "";
    for ($i = 0; $i < strlen($text); $i++) {
        $char = $text[$i];
        // Huruf besar
        if (ctype_upper($char)) {
            $index = array_search($char, $hurufBesar);
            $baru = ($index + $shift) % 26;
            $hasil .= $hurufBesar[$baru];
        }
        // Huruf kecil
        elseif (ctype_lower($char)) {
            $index = array_search($char, $hurufKecil);
            $baru = ($index + $shift) % 26;
            $hasil .= $hurufKecil[$baru];
        }

        // selain huruf
        else {
            $hasil .= $char;
        }
    }
    // Reverse text
    $hasil = strrev($hasil);
    return $hasil;
}

function decrypt($text, $shift = 3)
{
    $hurufBesar = range('A', 'Z');
    $hurufKecil = range('a', 'z');
    // Balik teks
    $text = strrev($text);
    $hasil = "";
    for ($i = 0; $i < strlen($text); $i++) {
        $char = $text[$i];
        // Huruf besar
        if (ctype_upper($char)) {
            $index = array_search($char, $hurufBesar);
            $baru = ($index - $shift + 26) % 26;
            $hasil .= $hurufBesar[$baru];
        }
        // Huruf kecil
        elseif (ctype_lower($char)) {
            $index = array_search($char, $hurufKecil);
            $baru = ($index - $shift + 26) % 26;
            $hasil .= $hurufKecil[$baru];
        }
        // selain huruf
        else {
            $hasil .= $char;
        }
    }
    return $hasil;
}

if (isset($_POST['teks'])) {
    $plaintext = $_POST['teks'];
    $ciphertext = encrypt($plaintext);
    $dekripsi = decrypt($ciphertext);
?>

    <div class="hasil">

        <p><strong>Kalimat Asli :</strong><br>
        <?php echo $plaintext; ?></p>

        <p><strong>Hasil Enkripsi :</strong><br>
        <?php echo $ciphertext; ?></p>

        <p><strong>Hasil Dekripsi :</strong><br>
        <?php echo $dekripsi; ?></p>

    </div>

<?php
}
?>

</div>

</body>
</html>
