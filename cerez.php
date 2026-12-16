<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php
 $cerez_adi="kullanici";
 if(isset($_COOKIE[$cerez_adi])){
 $cerez_degeri=$_COOKIE[$cerez_adi]+1;  
setcookie($cerez_adi,$cerez_degeri,time()+(60*60*24)); 
echo $_COOKIE[$cerez_adi];
 }
 else {
 $cerez_degeri=0;
 setcookie($cerez_adi, $cerez_degeri,time() + (60*60*24));   
}    
?>
</body>
</html>