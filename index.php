<?php
$num = isset($_GET["num"]) ? $_GET["num"] : "";
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>สูตรคูณ</title>
    <style>
        body{
            font-family: Tahoma, sans-serif;
            background-color: #f4f6f9;
            text-align: center;
        }

        .box{
            width: 500px;
            margin: 30px auto;
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 0 10px gray;
        }

        h1{
            color: red;
        }

        a{
            text-decoration: none;
            background: blue;
            color: white;
            padding: 8px 15px;
            border-radius: 5px;
        }

        input[type=number]{
            padding: 8px;
            width: 150px;
        }

        input[type=submit]{
            padding: 8px 15px;
            background: green;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        table{
            margin: 20px auto;
            border-collapse: collapse;
            width: 300px;
        }

        table, th, td{
            border: 1px solid black;
        }

        th{
            background: #3498db;
            color: white;
        }

        td{
            padding: 8px;
        }

        tr:nth-child(even){
            background: #f2f2f2;
        }
    </style>
</head>
<body>

<div class="box">

    <?php
        echo "<h1>W1 - Teeraphat Meesang BIT.2/3 No.41</h1>";
    ?>

    <a href="while.php">While Loop</a>

    <br><br>

    <form method="GET">
        <label>เลขแม่สูตรคูณ</label><br><br>
        <input type="number" name="num" required>
        <input type="submit" value="คำนวณ">
    </form>

    <?php
    if($num != ""){
        echo "<h2>สูตรคูณแม่ $num</h2>";

        echo "<table>";
        echo "<tr><th>โจทย์</th><th>ผลลัพธ์</th></tr>";

        for($i = 1; $i <= 13; $i++){
            echo "<tr>";
            echo "<td>$num × $i</td>";
            echo "<td>" . ($num * $i) . "</td>";
            echo "</tr>";
        }

        echo "</table>";
    }
    ?>

</div>

</body>
</html>