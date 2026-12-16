<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    function turkce($metin){
        $metin=strtolower($metin); //dosya adının küçük harflerden oluşması sağlanıyor
        $aranan=array("ç","Ç","ğ","Ğ","ı","İ","ö","Ö","ş","Ş","ü","Ü"," ");
        $yerine=array("c","c","g","g","i","i","o","o","s","s","u","u","_");
        return str_replace($aranan,$yerine,$metin);
      }
  
  //dosya isimlerinin Türkçe karakter içermesini engellemek için yazılan fonksiyon
  
if ($_FILES["resim1"])
{
    echo "<b>Yüklenen dosya ad:</b> ",$_FILES["resim1"]["name"],"<br>";
    echo "<b>Yüklenen dosya geçici ad:</b> ",$_FILES["resim1"]["tmp_name"],"<br>";
    echo "<b>Yüklenen dosya türü:</b> ",$_FILES["resim1"]["type"],"<br>";
    echo "<b>Yüklenen dosya boyutu:</b> ",$_FILES["resim1"]["size"],"<br>";
    echo "<b>Varsa yüklerken oluşan hata:</b> ",$_FILES["resim1"]["error"],"<br>";
    $yol = "resimler"; # Yüklenecek klasör / dizin
    $p1=$_FILES["resim1"]["tmp_name"];
    $p2= __DIR__ . DIRECTORY_SEPARATOR . $yol . DIRECTORY_SEPARATOR . $_FILES["resim1"]["name"];
}
//dosya adı Türkçe karakter içeriyorsa değiştirilecektir
if ( file_exists($p2) ) {
    echo "Bu dosya daha önceden yüklenmişti";
} 
else 
{
    $islem = move_uploaded_file($_FILES["resim1"]["tmp_name"],$p2);
    echo $islem ? "Dosya başarıyla yüklendi" : "Hata oluştu";
}

      

?>




</body>
</html>