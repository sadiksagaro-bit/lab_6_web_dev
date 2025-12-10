<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lab 6 - Q3 Area Calculator</title>

    <style>
        body{
            margin: 0;
            font-family: "Segoe UI", Arial, sans-serif;
            background: radial-gradient(circle at top, #1f2937, #020617);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #e5e7eb;
        }

        .wrapper{
            background: #020617;
            border-radius: 16px;
            padding: 20px 24px;
            border: 2px solid #1d4ed8;
            box-shadow: 0 16px 40px rgba(0,0,0,0.65);
            width: 450px;
        }

        h2{
            text-align: center;
            margin: 0 0 16px;
            font-size: 20px;
            color: #60a5fa;
        }

        label{
            display: block;
            margin-top: 10px;
            font-weight: bold;
        }

        input{
            width: 95%;
            padding: 8px;
            border-radius: 6px;
            border: none;
            background: #111827;
            color: white;
            margin-top: 6px;
        }

        button{
            width: 100%;
            margin-top: 14px;
            padding: 10px;
            border: none;
            background: #1d4ed8;
            color: white;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            border-radius: 8px;
        }

        button:hover{
            background: #2563eb;
        }

        .result-box{
            background: #111827;
            margin-top: 18px;
            padding: 14px;
            border-radius: 10px;
            font-size: 16px;
            text-align: center;
            border-left: 4px solid #1d4ed8;
        }
    </style>
</head>
<body>

<?php

function calculateArea($length, $width) {
    return $length * $width;
}

$length = $width = $area = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $length = $_POST["length"];
    $width  = $_POST["width"];
    $area   = calculateArea($length, $width);
}
?>

<div class="wrapper">
    <h2>Rectangle Area Calculator</h2>

    <form method="post">
        <label>Length:</label>
        <input type="number" name="length" value="<?php echo $length; ?>" required>

        <label>Width:</label>
        <input type="number" name="width" value="<?php echo $width; ?>" required>

        <button type="submit">Calculate</button>
    </form>

    <?php if($area !== ""): ?>
        <div class="result-box">
            Length: <?php echo $length; ?> units <br>
            Width: <?php echo $width; ?> units <br><br>
            <strong>Area = <?php echo $area; ?> square units</strong>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
