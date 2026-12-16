<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    function bolme($a, $b) {
        try 
        {
            if ($b==0){ throw new Exception("sıfıra bölme hatası gerçekleşti",1);}
            return $a / $b;
        }
        catch(Exception $e) {
                echo $e->getMessage()."<br>";
                echo $e->getLine()."<br>";
                echo $e->getCode()."<br>";
                echo $e->getFile()."<br>";
        }
        /*finally{
            echo "bölme işlemi yapıldı";
        }*/
    }
    $say1=5;
    $say2= 0;
    echo "sonuç:".bolme($say1,$say2);

?>
</body>
</html>