<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $mesaj1="Bugün 'Ramazan' ayının 27.günü";
    $mesaj2="<u><i><b> Sınav Günü </b></i></u>";
    $mesaj3= "<h3>BAŞLIK</h3>";
    #tek tırnakları geçersiz kılmak için
    echo addslashes($mesaj1)."</br>";
   
    #html etiketlerini geçersiz kılmak için
    echo htmlspecialchars($mesaj2)."</br>";
    echo htmlentities($mesaj2)."</br>";

    #html etiketlerini silmek için
    echo strip_tags($mesaj3)."</br>";



?>
</body>
</html>