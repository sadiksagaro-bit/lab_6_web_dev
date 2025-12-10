<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lab 6 - Q2 Students Table</title>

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
            min-width: 700px;
        }

        h2{
            text-align: center;
            margin: 0 0 16px;
            font-size: 20px;
            color: #60a5fa;
        }

        table{
            width: 100%;
            border-collapse: collapse;
            background: #020617;
        }

        th, td{
            padding: 10px 12px;
            border: 1px solid #1f2937;
            font-size: 14px;
        }

        th{
            background: #1d4ed8;
            text-align: left;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            font-size: 11px;
        }

        tr:nth-child(even) td{
            background: #020617;
        }

        tr:nth-child(odd) td{
            background: #030712;
        }
    </style>
</head>
<body>

<?php

$students = [
    "AI25002" => ["name" => "John Walker",            "age" => 20, "program" => "BIC", "year" => "Year 1"],
    "BI23003" => ["name" => "Zainab Ali",             "age" => 23, "program" => "BIT", "year" => "Year 3"],
    "AI24004" => ["name" => "Fatimah Idris",          "age" => 21, "program" => "BIM", "year" => "Year 2"],
    "BI24001" => ["name" => "Sadik Mohamud Ibrahim",  "age" => 21, "program" => "BIC", "year" => "Year 2"],
    "BI25001" => ["name" => "Aisha Mohamed",          "age" => 19, "program" => "BIT", "year" => "Year 1"],
    "AI23004" => ["name" => "Mohamed Abdi",           "age" => 25, "program" => "BIC", "year" => "Year 3"],
    "AI24002" => ["name" => "Siti Nur",               "age" => 22, "program" => "BIS", "year" => "Year 2"],
    "BI25003" => ["name" => "Michael Chen",           "age" => 20, "program" => "BIM", "year" => "Year 1"],
    "BI23001" => ["name" => "Ali Ahmad",              "age" => 23, "program" => "BIT", "year" => "Year 3"],
    "AI23002" => ["name" => "Kumar Raj",              "age" => 24, "program" => "BIM", "year" => "Year 3"],
    "BI24003" => ["name" => "Mary Lee",               "age" => 22, "program" => "BIS", "year" => "Year 2"],
    "AI25004" => ["name" => "Ahmed Yusuf",            "age" => 19, "program" => "BIT", "year" => "Year 1"]
];
?>

<div class="wrapper">
    <h2>Students List</h2>

    <table>
        <tr>
            <th>Matric No</th>
            <th>Name</th>
            <th>Age</th>
            <th>Program</th>
            <th>Year</th>
        </tr>

        <?php foreach ($students as $matric => $info): ?>
            <tr>
                <td><?php echo $matric; ?></td>
                <td><?php echo $info['name']; ?></td>
                <td><?php echo $info['age']; ?></td>
                <td><?php echo $info['program']; ?></td>
                <td><?php echo $info['year']; ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>

</body>
</html>
