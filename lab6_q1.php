<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lab 6 - Q1 Student Info (Table)</title>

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
            min-width: 460px;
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

        .label-cell{
            width: 140px;
            font-weight: 600;
            color: #e5e7eb;
            background: #020617;
        }

        .value-cell{
            color: #e5e7eb;
            background: #020617;
        }

        .photo-cell{
            width: 130px;
            text-align: center;
            background: #020617;
        }

        .photo-wrapper{
            width: 110px;
            height: 110px;
            margin: 4px auto;
            border-radius: 50%;
            overflow: hidden;
            border: 3px solid #1d4ed8;
            box-shadow: 0 0 12px rgba(29,78,216,0.7);
        }

        .photo-wrapper img{
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .badge{
            margin-top: 8px;
            display: inline-block;
            font-size: 10px;
            padding: 3px 10px;
            border-radius: 999px;
            border: 1px solid #f97316;
            color: #fed7aa;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }
    </style>
</head>
<body>

<?php
    $name    = "Sadik Mohamud Ibrahim";
    $matric  = "BI230053";
    $course  = "BIC21203 WEB DEV";
    $year    = "Year 2";
    $address = "86400 Parit Raja, Batu Pahat, Johor";
?>

<div class="wrapper">
    <h2>Student Information</h2>

    <table>
        <tr>
            <th>Field</th>
            <th>Detail</th>
            <th>Photo</th>
        </tr>

        <tr>
            <td class="label-cell">Name</td>
            <td class="value-cell"><?php echo $name; ?></td>
            <td class="photo-cell" rowspan="5">
                <div class="photo-wrapper">
                    <img src="profile.jpg" alt="Student Photo">
                </div>
                <span class="badge">Student</span>
            </td>
        </tr>
        <tr>
            <td class="label-cell">Matric No</td>
            <td class="value-cell"><?php echo $matric; ?></td>
        </tr>
        <tr>
            <td class="label-cell">Course</td>
            <td class="value-cell"><?php echo $course; ?></td>
        </tr>
        <tr>
            <td class="label-cell">Year</td>
            <td class="value-cell"><?php echo $year; ?></td>
        </tr>
        <tr>
            <td class="label-cell">Address</td>
            <td class="value-cell"><?php echo $address; ?></td>
        </tr>
    </table>
</div>

</body>
</html>
