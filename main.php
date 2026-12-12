<?php 

echo ("hello")."<br>";
echo "world !!"; 

echo "<div style='color:#F00;'>hello world !!</div>"; //  

echo '<div style="color:#F00;">hello world !!</div>'; //  

echo "hello"." world !!" ."<br>";



$var2 = 10;
$var3 = 10.23;
$var4 = null; 
$var5 = false; 
$var6 = "Mahmoud"; 
$var7 = 'aymen'; 
$var1 = $var7; 
$_ = $var6.$var2; 
$_20 = $var1.$var3;
echo $var1.$var2.$var3.$var4.$var5.$var6.$var7.$_.$_20."<br>"; 



$var1 = 10; 
$var2 = 20.23; 
$var3 = $var1*$var2;
$var4 = $var1/$var2; 
$var5 = $var1%$var2; 

echo '$var1+$var2 = '.($var1+$var2).'<br>'; 
echo "$var1+$var2 = ".($var1+$var2)."<br>"; 
echo $var3.'<br>'.$var4."<br>".$var5."<br>"; 


$var1 = 30; 
$var2 = '10user1'; 
$var3 = 'a120'; 
$var4 = true;
$var5 = false; 
$var6 = null; 
$var7 = '20a60'; 
$var8 = '20.13hhr60.12';

echo "$var1+$var4 = ".($var1+$var4).'<br>'; 
echo "$var1+$var5 = ".($var1+$var5).'<br>'; 
echo "$var1+$var6 = ".($var1+$var6).'<br>'.'<hr>';

echo "<br>"."<hr>";


$var1 = 'value1'; 
$var2 = 'value2';
 ?> 
 <!DOCTYPE HTML>
 <html dir="rtl"> 
    <head> 
     <link rel="stylesheet" type="text/css" href="style.css"/>
     <meta charset="utf-8"> 
     </head> 
     <body> 
         <div style="color:#F00;"> 
              <?php echo $var1; ?> 
         </div> 
         <div style="color:#00F; font-size:28px;"> 
             <?php echo $var2; ?>
       </div> 
     </body> 
 </html>




 <?php
 echo "<br>"."<hr>";
 ?>

 <?php
$var1 = 'value1'; 
$var2 = 'value2'; 
echo '  
<!DOCTYPE HTML>  
<html dir="rtl">  
    <head> 
    <link rel="stylesheet" type="text/css" href="style.css"/>
    <meta charset="utf-8">
    <title> </title> 
    </head>
    <body>
         <div style="color:#F00;"> 
              '.$var1.'
         </div> 
         <div style="color:#00F; font-size:28px;"> 
              '.$var2.' 
         </div> 
    </body> 
</html>'."<br>"."<hr>"; 


const CCC = "user1"; 
const AAA = 'user1'; 
define("BBB","user2"); 


echo '<span style="color:#F00;">' . AAA . BBB. '</span><br>';
  


if(true)


if(true) 
{ 

} 
echo  '<hr>';
?>

<?php
$id = "10";
$name = " mohammed alaromy ";
$course = "Web Development  ";
$grade = "95%";
?>
<html  dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>table Student  </title>
    <style>
        table {
            width: 70%;
            margin: 30px auto;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #999;
            padding: 10px;
            text-align: center;
        }
        th {
            background-color: #2c3e50;
            color: #fff;
        }
        tr:nth-child(even) {
            background-color: #f4f6f8;
        }
    </style>
</head>
<body>
    <table>
        <thead>
            <tr>
                <th> campus</th>
                <th>name Student  </th>
                <th>established</th>
                <th>Grade</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><?php echo $id; ?></td>
                <td><?php echo $name; ?></td>
                <td><?php echo $course; ?></td>
                <td><?php echo $grade; ?></td>
            </tr>
            <tr>
                <?php echo "<td>".$id."</td>"?>
                <?php echo "<td>".$name."</td>"?>
                <?php echo "<td>".$course."</td>"?>
                <?php echo "<td>".$grade."</td>"?>
            </tr>
            <tr>
                <td>11</td>
                <td> maher ali </td>
                <td>  DataBase</td>
                <td>88%</td>
            </tr>
            <tr>
                <td>12</td>
                <td> malik alaromy</td>
                <td> Soft Ware Engineering  </td>
                <td>91%</td>
            </tr>
            <tr>
                <td>104</td>
                <td>Reem Salem  </td>
                <td>NetWork Computer  </td>
                <td>84%</td>
            </tr>
        </tbody>
    </table>
</body>
</html>

