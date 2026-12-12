<?php
include "db.php";




if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $std_name = $_POST["std_name"];
    $statuss = $_POST["statuss"];

    if ($std_name != "") {
        $insertSql = "INSERT INTO student (std_name, statuss) VALUES ('$std_name', $statuss)";
       if ($conn->query($insertSql)) { 
            header("Location: studentpage.php"); 
            exit;
       }
    }
}

$sql = "SELECT std_id, std_name, statuss FROM student ORDER BY std_id ASC";

$result = $conn->query($sql);
$students = $result->fetch_all(MYSQLI_ASSOC);

$count = count($students);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>List Student </title>
    <style>
        body {
            background-color: #f5f7fa;
            margin: 40px;
        }
        table {
            width: 65%;
            margin: auto;
            border-collapse: collapse;
            background: #fff;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
        }
        th {
            background-color: #2c3e50;
            color: #fff;
        }
        .pass {
            color: #137333;
            font-weight: bold;
        }
        .fail {
            color: #c5221f;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <table>
        <thead>
            <tr>
                <th> Student ID (std_id)</th>
                <th>Student Name   (std_name)</th>
                <th>Sataus (status)</th>
            </tr>
        </thead>
        <tbody>
<div class="add-box">
        <form method="POST" action=""> 
            <input type="text" name="std_name" placeholder="اسم الطالب" required>
            <select name="statuss">
                <option value="1">Pass</option>
                <option value="0">Fail</option>
            </select>
            <button type="submit">add</button>
        </form>
    </div>

 

<?php 
if ($count > 0) { for ($i = 0; $i < $count; $i++)
 { ?>
                <?php
                $id = $students[$i]["std_id"];
                $name = $students[$i]["std_name"];

                if ($students[$i]["statuss"] == 1) {
                    $statusText = '<span class="pass">Pass</span>';
                } else {
                    $statusText = '<span class="fail">Fail</span>';
                }
                ?>
                <tr>
                    <td><?php echo $id; ?></td>
                    <td><?php echo $name; ?></td>
                    <td><?php echo $statusText; ?></td>
                </tr>
            <?php }
            } else { ?>
                <tr>
                    <td colspan="3">لا توجد سجلات في الجدول حالياً </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>