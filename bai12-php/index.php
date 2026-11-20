<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <!-- Code php viết ở đây -->
     <?php
     echo "hê lô world <br>";
     // in ra màn hình dùng echo
     // biến $
     $hoTen = "Dang Viet";
     $tuoi = 21;
     // nối chuỗi .
     echo $hoTen . " " . $tuoi . " tuổi <br>";
     $soThuNhat = 10;
     $soThuHai = 5;
     // + - * / %
     $ketQua = $soThuNhat + $soThuHai;
     echo $ketQua . "<br>";
     // += -= *= /= %=
    
     $diem = 7.6 ;
     if($diem < 4){
        echo "trượt";
     }
     elseif( $diem >= 4 && $diem <5){
        echo "D";
     }
     elseif( $diem >= 5 && $diem <7){
        echo "C";
     }
     elseif( $diem >= 7 && $diem <8){
        echo "B";
     }
     else{
        echo "qua môn";
     }
     // switch case
     $color = "red";
     switch($color){
        case "red":
            echo "<br>";
            echo "ít rét";
            break;
        case "blue":
            echo "<br>";
            echo "ít bờ lu";
            break;
        default:
            echo "<br>";
            echo "nâu co lo";
            break;
     }
     //for
     for ($i = 0; $i <= 100;$i++){
        echo $i . "ờ<br>";
     }
     // mảng
     
     ?>
</body>
</html>