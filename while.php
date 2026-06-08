<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สูตรคูณ</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            background: #eef2f7;
            text-align: center;
        }

        h1{
            color: red;
            margin-top: 20px;
        }

        a{
            display: inline-block;
            margin-top: 10px;
            text-decoration: none;
            background: #3498db;
            color: white;
            padding: 8px 15px;
            border-radius: 6px;
        }

        a:hover{
            background: #2980b9;
        }

        form{
            margin-top: 20px;
        }

        input[type="number"]{
            padding: 8px;
            width: 150px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        input[type="submit"]{
            padding: 8px 15px;
            background: #2ecc71;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        input[type="submit"]:hover{
            background: #27ae60;
        }

        h2{
            margin-top: 20px;
            color: #333;
        }

        p{
            background: white;
            display: inline-block;
            padding: 6px 15px;
            margin: 5px;
            border-radius: 6px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
    </style>

</head>
<body>

<?php
    echo "<h1>w1 - teeraphat meesang BIT.2/3 No.41</h1>";
?>



<form action="" method="GET">
    <label>เลขแม่สูตรคูณ</label><br><br>
    <input type="number" name="num" required>
    <input type="submit" value="คำนวณ">
</form>

<?php
if(isset($_GET["num"])){
    $num = $_GET["num"];

    echo "<h2>สูตรคูณแม่ " . $num . "</h2>";

    $i = 1;
    while($i <= 12){
        echo "<p>" . $num . " x " . $i . " = " . ($num * $i) . "</p>";
        $i++;
    }
}
?>

</body>
</html>