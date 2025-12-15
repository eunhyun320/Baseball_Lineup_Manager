<!DOCTYPE html>
<html lang="ko">
    <head>
        <meta charset="UTF-8">
        <title>선수 등록 완료</title>
        <style>
            body{
                text-align: center;
                padding-top: 50px;
                background-color: #f0f8ff;
            }

            .result{
                display: block;
                margin-bottom: 30px;
                width: 600px;
                margin: 0 auto;
                padding: 20px;
                background-color: white;
                border: 2px solid #0077cc;
                border-radius: 10px;
                box-shadow: 2px 2px 10px rgba(0,0,0,0.2);
            }

            
            p{
                font-size: 20px;
            }
            .fieldbtn {
                text-align: center;
                padding-top: 20px;
            
            }

            /*버튼 */
            .go-field-btn {
                display: inline-block;
                background-color: #ffffff;
                color: black;
                border: 2px solid #0056b3;
                text-align: center;
                width: 185px;
                height: 33px;
                padding-top: 7px;
                font-size: 16px;
                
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

            /*표 */
            .fileinfo {
                margin: 30px auto; /* 가로 중앙 정렬 */
                border-collapse: collapse;
                width: 600px;
                font-size: 16px;
                text-align: left;
                box-shadow: 0 0 10px rgba(0,0,0,0.1);
            }

            .fileinfo th, .fileinfo td {
                border: 1px solid #ccc;
                padding: 10px 15px;
            }

            .fileinfo th {
                background-color: #f0f8ff;
                color: #003366;
            }

        </style>
    </head>
    <body>
        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {  // POST 방식으로 전송되었을때만 실행
            
            if (isset($_FILES["photo"]) && $_FILES["photo"]["error"] == 0) {
                $allowed = array("jpg" => "image/jpg", "jpeg" => "image/jpeg", "gif" => "image/gif", "png" => "image/png");
                $filename = $_FILES["photo"]["name"];
                $filetype = $_FILES["photo"]["type"];
                $filesize = $_FILES["photo"]["size"];
                $ext = pathinfo($filename, PATHINFO_EXTENSION);

                if (!array_key_exists(strtolower($ext), $allowed)) {
                    die("오류: 올바른 파일 형식만 업로드하세요. (jpg, jpeg, gif, png)");
                }

                if (!in_array($filetype, $allowed)) {
                    die("오류: 잘못된 파일 유형입니다.");
                }

                if ($filesize > 5 * 1024 * 1024) {
                    die("오류: 파일 크기가 5MB를 초과했습니다.");
                }

                // 여기는 통과한 경우 → 나중에 move_uploaded_file() 실행
            } else {
                die("오류: 파일이 정상적으로 업로드되지 않았습니다.");
            }


            $name = $_POST["name"];
            $number = $_POST["number"];
            $year = $_POST["year"];
            $month = $_POST["month"];
            $day = $_POST["day"];
            $birth = "{$year}년 {$month}월 {$day}일";   // 생년월일 통합
            $position = $_POST["position"];
            $position_kor = [   // 폼에서 받은 value 값을 한글로 바꿈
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
            
            $lineup = $_POST["lineup"];
            
            // 배열에 없는 포지션 들어오면 그냥 그대로 출력
            if (isset($position_kor[$position])) {
                $position_display = $position_kor[$position];
            } else {
                $position_display = $position;
            }


            // 투타유형
            $hand = "";
            if (isset($_POST["hand"])) {
                $hand = $_POST["hand"];
            }


            // 특성
            $feature = "";
            if (isset($_POST["identity"]) && is_array($_POST["identity"])) {
                foreach ($_POST["identity"] as $item) {
                    $feature .= $item . ",";
                }
                $feature = rtrim($feature, ",");  // 마지막 쉼표 제거
            }

            
            // 수상이력 공백이면 빈 문자열로 처리
            $awards = "";
            if (isset($_POST["awards"])) {
                $awards = $_POST["awards"];
            }


            // 사진
            $photo_name = "";
            if (isset($_FILES["photo"]) && $_FILES["photo"]["error"] == 0) {
                $photo_name = basename($_FILES["photo"]["name"]);
                $target_path = "mydata/" . $photo_name;

                if (file_exists($target_path)) {
                    $photo_name = time() . "_" . $photo_name;  // 중복 방지용 고유한 이름 생성
                    $target_path = "mydata/" . $photo_name;
                }


                
                move_uploaded_file($_FILES["photo"]["tmp_name"], $target_path);
            } else {
                $photo_name = "noimage.png";
            }


            // 텍스트파일에 저장할 줄
            //        0                      3                     5
            $line = "$name|$number|$birth|$position|$photo_name|$lineup|$hand|$feature|$awards\n";   // |로 구분
            file_put_contents("myfile/players.txt", $line, FILE_APPEND);   // 텍스트파일에 한줄씩 추가


            // 등록완료 메세지
            echo "<div class='result'>";
            echo "<h1>선수 등록 완료</h1>";
            echo "<p><strong>$name</strong> 선수 <strong>$position_display</strong> 포지션에 등록되었습니다.</p>";
            echo "<div class='links'>";
            echo "</div>";
            

            if (isset($_FILES["photo"]) && $_FILES["photo"]["error"] == 0) {
                echo "<table class='fileinfo'>";
                echo "<tr><th>파일이름</th><td>" . htmlspecialchars($_FILES["photo"]["name"]) . "</td></tr>";
                echo "<tr><th>파일유형</th><td>" . htmlspecialchars($_FILES["photo"]["type"]) . "</td></tr>";
                echo "<tr><th>파일크기</th><td>" . round($_FILES["photo"]["size"] / 1024, 2) . " KB</td></tr>";
                echo "<tr><th>저장위치</th><td>" . htmlspecialchars($_FILES["photo"]["tmp_name"]) . "</td></tr>";
                echo "</table>";
            }
            echo "</div>";
        }
        ?>
        
        <div class="fieldbtn">
            <a href="202308032김은현Finalindex.php" class="go-field-btn">🔙 뒤로가기</a>
            <a href="field.php" class="go-field-btn"> ⚾ 필드보기</a>
        </div>
            
        
    </body>
</html>
