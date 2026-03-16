<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>O'qituvchilar Ro'yxati</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        h1 {
            text-align: center;
            color: #4CAF50;
            margin-bottom: 30px;
        }
        table {
            width: 100%;
            max-width: 800px;
            margin: 0 auto;
            border-collapse: collapse;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            background-color: white;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
        tr:hover {
            background-color: #f5f5f5;
        }
        @media (max-width: 600px) {
            table {
                font-size: 14px;
            }
            th, td {
                padding: 8px;
            }
        }
    </style>
</head>

<?php
$teachers = [
"Ali Karimov","Bekzod Rahimov","Sardor Tursunov","Jasur Abdullayev","Azizbek Yoqubov",
"Dilshod Islomov","Akmal Raxmonov","Jamshid Qodirov","Shahzod Mamatov","Ulugbek Xasanov",
"Olimjon Rasulov","Rustam Ergashev","Farrux Niyozov","Sarvar Kadirov","Temur Saidov",
"Baxtiyor Ganiyev","Zafar Yuldashev","Kamoliddin Sobirov","Nodirbek Sultonov","Anvar Hakimov",
"Shavkat Karimov","Islom Tohirov","Murod Qosimov","Beknazar Qodirov","Suhrob Raxmatov",
"Shuhrat Aliyev","Doniyor Raxmonov","Sherzod Qobilov","Ilhom Nazarov","Farhod Eshonov",
"Bobur Mirzayev","Abbos Yoqubov","Abdulaziz Qodirov","Azamat Sodiqov","Saidbek Rahimov",
"Xurshid Jo'rayev","Shahriyor Axmedov","Akbar Qodirov","Alisher Ruziev","Davron Umarov",
"Shamsiddin Ganiyev","Bekpolat Tursunov","Mirjalol Rasulov","Sardorbek Yusupov","Javohir Normatov",
"Abdulloh Karimov","Jahongir Oripov","Samandar Xasanov","Baxtiyor Matkarimov","Aziz Rahmatov"
];

$classes = [
"1-A","1-B","1-C","1-D","1-E",
"2-A","2-B","2-C","2-D","2-E",
"3-A","3-B","3-C","3-D","3-E",
"4-A","4-B","4-C","4-D","4-E",
"5-A","5-B","5-C","5-D","5-E",
"6-A","6-B","6-C","6-D","6-E",
"7-A","7-B","7-C","7-D","7-E",
"8-A","8-B","8-C","8-D","8-E",
"9-A","9-B","9-C","9-D","9-E",
"10-A","10-B","10-C","10-D","10-E"
];
?>

<body>

<h1>O'qituvchilar Ro'yxati</h1>

<table border="1">
<tr>
    <th>Ism Familya</th>
    <th>Sinf</th>
</tr>

<?php foreach ($teachers as $x => $teacher) { ?>
<tr>
    <td><?php echo $teacher; ?></td>
    <td><?php echo $classes[$x]; ?></td>
</tr>
<?php } ?>

</table>

</body>
</html>