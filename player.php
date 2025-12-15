<!DOCTYPE html>
<html lang="ko">
    <head>
        <meta charset="UTF-8">
        <title>선수 정보</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                background-color: #f0f8ff;
                padding: 30px;
                text-align: center;
            }

            .player-card {
                width: 500px;
                margin: 0 auto;
                padding: 20px;
                background-color: white;
                border: 2px solid #0077cc;
                border-radius: 10px;
                box-shadow: 2px 2px 10px rgba(0,0,0,0.2);
            }

            .player-card img {
                width: 150px;
                height: auto;
                border-radius: 10px;
                margin-top: 10px;
                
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
                
                width: 160px;
                height: 33px;
                padding-top: 7px;
                text-align: center;
                font-size: 16px;
                
                border-radius: 8px;
                text-decoration: none;
                transition: background-color 0.3s ease;
                margin-top: 10px;
                
            }
            .go-field-btn:nth-child(1), .go-field-btn:nth-child(2){
                margin-right: 20px;
                
            }
            .go-field-btn:hover {
                background-color: #dedfe1;
                color: black;
                
            }

            .player-table {
                margin: 20px auto;
                border-collapse: collapse;
                width: 500px;
                font-size: 16px;
                box-shadow: 0 0 10px rgba(0,0,0,0.1);
            }
            .player-table th, .player-table td {
                border: 1px solid #ccc;
                padding: 10px 15px;
                text-align: left;
            }
            .player-table th {
                background-color: #f0f8ff;
                color: #003366;
            }

        </style>
    </head>
    <body>

        <?php
        $nameToFind = $_GET["name"] ?? "";

        $file = "myfile/players.txt";
        $found = false;

        if (file_exists($file)) {
            $lines = file($file, FILE_IGNORE_NEW_LINES);
            foreach ($lines as $line) {
                $parts = explode("|", $line);
                if (count($parts) < 8) continue;

                list($name, $number, $birth, $position, $photo, $lineup, $hand, $feature, $awards) = $parts;
                //   $name|$number|$birth|$position|$photo_name|$lineup|$hand|$feature|$awards

                if ($name === $nameToFind) {
                    $found = true;
                    $photo_path = "mydata/" . trim($photo);
                    if (!file_exists($photo_path)) $photo_path = "images/noimage.png";

                    // 한글 포지션 이름 변환
                    $position_kor = [
                        "pitcher" => "선발투수",
                        "catcher" => "포수",
                        "firstbase" => "1루수",
                        "secondbase" => "2루수",
                        "thirdbase" => "3루수",
                        "shortstop" => "유격수",
                        "leftfield" => "좌익수",
                        "centerfield" => "중견수",
                        "rightfield" => "우익수",
                        "DH" => "지명타자",
                        "last_pitcher" => "마무리투수",
                        "bullpen_pitcher" => "불펜투수",
                        "bullpen_catcher" => "불펜포수",
                        "entry" => "대타"
                    ];
                    $position_display = $position_kor[$position] ?? $position;

                    echo "<div class='player-card'>";
                    echo "<h2>&#129409; {$name} 선수 정보 &#129409;</h2>";
                    echo "<a href='$photo_path' download><img src='$photo_path' alt='$name'></a>";  // 사진 누르면 다운
                    

                    echo "<table class='player-table'>";
                    echo "<tr><th>등번호</th><td>$number</td></tr>";
                    echo "<tr><th>생년월일</th><td>$birth</td></tr>";
                    echo "<tr><th>포지션</th><td>$position_display</td></tr>";
                    echo "<tr><th>투타유형</th><td>$hand</td></tr>";
                    echo "<tr><th>특성</th><td>" . ($feature ? $feature : "없음") . "</td></tr>";
                    echo "<tr><th>수상이력</th><td>" . ($awards ? $awards : "없음") . "</td></tr>";
                    echo "</table>";

                    
                    echo "</div>";
                    break;
                }
            }
        }

        if (!$found) {
            echo "<p>해당 선수 정보를 찾을 수 없습니다.</p>";
        }
        ?>

        <div class="fieldbtn">
            <a href="field.php" class="go-field-btn"> 🔙 뒤로가기</a>
            <a href="field.php" class="go-field-btn"> ⚾ 필드보기</a>
            <a href="202308032김은현Finalindex.php" class="go-field-btn"> 🏠 처음으로</a>
        </div>

    </body>
</html>
