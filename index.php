<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>O'qituvchilar Ro'yxati</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0;
            padding: 40px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        h1 {
            text-align: center;
            color: white;
            font-size: 2.5em;
            margin-bottom: 30px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        table {
            width: 80%;
            max-width: 800px;
            border-collapse: collapse;
            margin: 20px 0;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
        }
        th, td {
            padding: 15px;
            text-align: center;
            border-bottom: 1px solid #eee;
        }
        th {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
            font-weight: bold;
            font-size: 1.1em;
        }
        tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        tr:hover {
            background-color: #e3f2fd;
            transition: background-color 0.3s ease;
        }
        td {
            color: #333;
        }
    </style>
</head>
<?
$teachers = [
"Ali Karimov",
"Bekzod Rahimov",
"Sardor Tursunov",
"Jasur Abdullayev",
"Azizbek Yoqubov",
"Dilshod Islomov",
"Akmal Raxmonov",
"Jamshid Qodirov",
"Shahzod Mamatov",
"Ulugbek Xasanov",
"Olimjon Rasulov",
"Rustam Ergashev",
"Farrux Niyozov",
"Sarvar Kadirov",
"Temur Saidov",
"Baxtiyor Ganiyev",
"Zafar Yuldashev",
"Kamoliddin Sobirov",
"Nodirbek Sultonov",
"Anvar Hakimov",
"Shavkat Karimov",
"Islom Tohirov",
"Murod Qosimov",
"Beknazar Qodirov",
"Suhrob Raxmatov",
"Shuhrat Aliyev",
"Doniyor Raxmonov",
"Sherzod Qobilov",
"Ilhom Nazarov",
"Farhod Eshonov",
"Bobur Mirzayev",
"Abbos Yoqubov",
"Abdulaziz Qodirov",
"Azamat Sodiqov",
"Saidbek Rahimov",
"Xurshid Jo'rayev",
"Shahriyor Axmedov",
"Akbar Qodirov",
"Alisher Ruziev",
"Davron Umarov",
"Shamsiddin Ganiyev",
"Bekpolat Tursunov",
"Mirjalol Rasulov",
"Sardorbek Yusupov",
"Javohir Normatov",
"Abdulloh Karimov",
"Jahongir Oripov",
"Samandar Xasanov",
"Baxtiyor Matkarimov",
"Aziz Rahmatov"
];
$classes = [
"1-A",
"1-B",
"1-C",
"1-D",
"1-E",
"2-A",
"2-B",
"2-C",
"2-D",
"2-E",
"3-A",
"3-B",
"3-C",
"3-D",
"3-E",
"4-A",
"4-B",
"4-C",
"4-D",
"4-E",
"5-A",
"5-B",
"5-C",
"5-D",
"5-E",
"6-A",
"6-B",
"6-C",
"6-D",
"6-E",
"7-A",
"7-B",
"7-C",
"7-D",
"7-E",
"8-A",
"8-B",
"8-C",
"8-D",
"8-E",
"9-A",
"9-B",
"9-C",
"9-D",
"9-E",
"10-A",
"10-B",
"10-C",
"10-D",
"10-E"
];
?>
<body>
    <h1>O'qituvchilar Ro'yxati</h1>
    <table>
        <thead>
            <tr>
                <th>Ism Familya</th>
                <th>Sinf</th>
            </tr>
        </thead>
        <tbody>
            <?for ($i = 0; $i < count($teachers); $i++) { ?>
            <tr>
                <td><?echo $teachers[$i]?></td>
                <td><?echo $classes[$i]?></td>
            </tr>
            <?}?>
        </tbody>
    </table>
</body>
</html>
      