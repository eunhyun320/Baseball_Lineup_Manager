<!DOCTYPE html>
<html lang="ko">

<head>
    <meta charset="UTF-8">
    <title>전체 필드</title>
    <style>
        body {
            margin: 0;
            padding: 20px;
            font-family: Arial, sans-serif;
            background-color: #f0f8ff;
        }
        h1{
            text-align:center;
        }
        .container {
            display: flex;
            justify-content: center;
            align-items: flex-start;
            gap: 30px;
        }

        .lineup-table {
            border-collapse: separate; /* ✅ 바꿈 */
            border-spacing: 0;         /* 셀 사이 여백 제거 */
            width: 500px;
            height: 600px;
            table-layout: fixed;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border: 2px solid #0077cc;
            border-radius: 10px;
            overflow: hidden;  
            font-size: 20px;
        }

        .lineup-table th,
        .lineup-table td {
            border: 1px solid #ccc;
            padding: 6px;
            text-align: center;
            overflow: hidden;      /* 내용 넘치면 감추기 */
            text-overflow: ellipsis;  /* 너무 길면 ... 표시 */
            white-space: nowrap;   /* 줄바꿈 방지 */
        }
        .lineup-table th{
            background-color: #f0f8ff;
            color: #003366;
        }
        .lineup-table td {
            background-color: #ffffff;
        }
        .field {
            position: relative;
            width: 1000px;
            height: 925px;
            background-image: url('images/field.png');
            background-size: cover;
            background-position: center 48%;
            /* border: 1px solid black; */
            border: 2px solid #0077cc;
            border-radius: 10px;
            box-shadow: 2px 2px 10px rgba(0,0,0,0.2);
        }

        .player {
            position: absolute;
            width: 70px;
            height: 80px;
            border: 2px solid black;
            border-radius: 5px;
            overflow: hidden;
            transition: border 0.3s ease; 
            
        }

        .player img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border: none;
        }
        .player:hover{
            border-color: #0056b3;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
            outline: none;
        }
        .pitcher {
            top: 56%;   /* 520px / 925px ≈ 0.562 */
            left: 46.5%;
        }

        .catcher {
            top: 75.7%;
            left: 46.5%;
        }

        .firstbase {
            top: 51.9%;
            left: 61%;
        }
        .secondbase {
            top: 34.6%;
            left: 53%;
        }
        .thirdbase {
            top: 51.9%;
            left: 31.0%;
        }
        .shortstop {
            top: 37.8%;
            left: 37.0%;
        }
        .leftfield {
            top: 23.8%;
            left: 18.0%;
        }
        .centerfield {
            top: 14.1%;
            left: 46.5%;
        }
        .rightfield {
            top: 23.8%;
            left: 75.0%;
        }
        .DH {
            top: 75.7%;
            left: 30.0%;
        }

        .last_pitcher{
            top: 700px;
            left: -500px;
        }
        .bullpen_pitcher1{
            top: 700px;
            left: -380px;
        }
        .bullpen_pitcher2{  
            top: 700px;
            left: -260px;
        }
        .bullpen_catcher{
            top: 700px;
            left: -145px;
        }
        .entry1{
            top: 810px;
            left: -500px;
        }
        .entry2{
            top: 810px;
            left: -380px;
        }
        .entry3{
            top: 810px;
            left: -260px;
        }
        .entry4{
            top: 810px;
            left: -145px;
        }
        
        .lineup-table th {
            width: 50px;
        }

        .lineup-table td:nth-child(1) {
            width: 200px;
        }

        .lineup-table td:nth-child(2) {
            width: 70px;
        }

        .lineup-table tr {
            height: 60px;
        }



        .fieldbtn {
            text-align: center;
            padding-top: 20px;
            
        }

        .go-field-btn {
            display: inline-block;
            background-color: #ffffff;
            color: black;
            border: 2px solid #0056b3;
            
            width: 185px;
            height: 33px;
            padding-top: 7px;
            font-size: 16px;
            text-align: center;
            
            border-radius: 8px;
            text-decoration: none;
            transition: background-color 0.3s ease;
            margin-top: 10px;
        }
        .go-field-btn:nth-child(1){
            margin-right: 20px;
        }
        .go-field-btn:hover {
            background-color: #dedfe1;
            color: black;
            
        }
        .left-box {
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .extra-box {
            width: 500px;
            height: 300px;
            margin-top: 20px;
            border: 2px solid #0077cc;
            border-radius: 12px;
            text-align: center;
            line-height: 80px;
            font-size: 20px;
            background-color: #ffffff;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
            
        }


    </style>
</head>

<body>

    <h1>전체 필드</h1>

    <div class="container">
        <div class="leftbox">
            <!-- 왼쪽 라인업 테이블 -->
            <table class="lineup-table">
                <thead>
                    <?php
                    $file = "myfile/players.txt";
                    if (file_exists($file)) {
                        $lines = file($file, FILE_IGNORE_NEW_LINES);

                        // 포지션을 약어로 매핑
                        $position_map = [
                            "pitcher" => "P",
                            "catcher" => "C",
                            "firstbase" => "1B",
                            "secondbase" => "2B",
                            "thirdbase" => "3B",
                            "shortstop" => "SS",
                            "leftfield" => "LF",
                            "centerfield" => "CF",
                            "rightfield" => "RF",
                            "DH" => "DH"
                        ];

                        
                        // 타율 배열 (선수 이름 기준)
                        $battingAvg = [
                            "강민호" => "0.273",
                            "김지찬" => "0.294",
                            "김영웅" => "0.242",
                            "이재현" => "0.229",
                            "박병호" => "0.187",
                            "구자욱" => "0.264",
                            "디아즈" => "0.294",
                            "이성규" => "0.172",
                            "류지혁" => "0.291",
                            "양도근" => "0.338",
                            "박승규" => "0.396",
                            "김재성" => "0.121",
                            "심재훈" => "0.172",
                            "전병우" => "0.256"
                        ];

                        foreach ($lines as $line) {
                            $parts = explode("|", $line);
                            if (count($parts) >= 9) {  // 라인업까지 포함되어야 하므로 9개 이상
                                $name = $parts[0];
                                $position = $parts[3];
                                $lineup = $parts[5];  // 라인업 번호

                                if (!empty($lineup)) {
                                    $abbr = $position_map[$position] ?? $position;
                                    $avg = $battingAvg[$name] ?? "-";
                                    $lineupData[$lineup] = [$abbr, $name, $avg];
                                }
                            }
                        }
                    }

                    // 1번 ~ 9번 라인업
                    for ($i = 1; $i <= 9; $i++) {
                        $pos = isset($lineupData[$i]) ? $lineupData[$i][0] : "";
                        $name = isset($lineupData[$i]) ? $lineupData[$i][1] : "";
                        $avg = isset($lineupData[$i]) ? $lineupData[$i][2] : "";
                        echo "<tr>
                                <th>$i</th>
                                <td>$pos</td>
                                <td>$name</td>
                                <td>$avg</td>
                            </tr>";
                    }
                    ?>
                </thead>
                <tbody>
                    <?php
                    // P (Pitcher) 라인업
                    $pos = isset($lineupData['P']) ? $lineupData['P'][0] : "";
                    $name = isset($lineupData['P']) ? $lineupData['P'][1] : "";
                    $avg = $lineupData['P'][2] ?? "";

                    echo "<tr>
                            <th>P</th>
                            <td>$pos</td>
                            <td>$name</td>
                            <td></td>
                        </tr>";
                    ?>
                </tbody>
            </table>
            
            <div class="extra-box">
                ⚾ 예비 선수 명단 ⚾ 
            </div>
        </div>

        <!-- 오른쪽 야구장 필드 -->
        <div class="field">
            <?php
                $file = "myfile/players.txt";
                if (file_exists($file)) {
                    $lines = file($file, FILE_IGNORE_NEW_LINES);
                    $bullpen_index = 1;
                    $entry_index = 1;

                    foreach ($lines as $line) {
                        $parts = explode("|", $line);
                        if (count($parts) < 8) continue;

                        $name = $parts[0];
                        $position = $parts[3];
                        $photo = $parts[4];

                        $photo_path = "mydata/" . trim($photo);
                        if (!file_exists($photo_path)) {
                            $photo_path = "images/noimage.png";
                        }

                        // 추가 클래스 처리
                        $extra_class = "";
                        if ($position == "bullpen_pitcher") {
                            $extra_class = "bullpen_pitcher" . $bullpen_index;
                            $bullpen_index++;
                        } elseif ($position == "entry") {
                            $extra_class = "entry" . $entry_index;
                            $entry_index++;
                        }

                        echo "<a href='player.php?name=" . urlencode($name) . "'>
                                <div class='player $position $extra_class'>   
                                    <img src='$photo_path' alt='$name'>
                                </div>
                            </a>";
                    }
                }
            ?>
        </div>
    </div>

    <!-- 하단 버튼 -->
    <div class="fieldbtn">
        <a href="save.php" class="go-field-btn"> 🔙 뒤로가기</a>
        <a href="202308032김은현Finalindex.php" class="go-field-btn"> 🏠 처음으로</a>
    </div>

</body>

</html>