<!DOCTYPE html>
<html lang="ko">

<head>
    <meta charset="UTF-8">
    <title>선수 등록</title>
    <link rel="stylesheet" href="202308032김은현Finalindex.css">
    <style>
        
    </style>
</head>

<body>
    <div class="container">
        
        <div class="playerform">
            <form method="post" action="save.php" onsubmit="return validateForm()" enctype="multipart/form-data">
                <h1> ⚾ 선수 등록하기 ⚾</h1>
                <table class="playerchart">
                    <tr>
                        <td>* 이름 :</td>
                        <td><input type="text" name="name" id="name" class="text_name" autocomplete="off" required></td>
                        <td>* 등번호 :</td>
                        <td><input type="text" name="number" class="text_num" id="number" min="0" max="99" autocomplete="off" required></td>
                    </tr>
                    <tr>
                        <td>* 생년월일 :</td>
                        <td colspan="3">
                            <input type="text" name="year" id="year" placeholder="년" class="text_year" autocomplete="off" required>

                            <select name="month" id="month" class="select_month" required>
                                <option value="">월</option>
                                <option value="1">1월</option>
                                <option value="2">2월</option>
                                <option value="3">3월</option>
                                <option value="4">4월</option>
                                <option value="5">5월</option>
                                <option value="6">6월</option>
                                <option value="7">7월</option>
                                <option value="8">8월</option>
                                <option value="9">9월</option>
                                <option value="10">10월</option>
                                <option value="11">11월</option>
                                <option value="12">12월</option>
                            </select>
                            <input type="text" name="day" id="day" placeholder="일" class="text_date" autocomplete="off" required>
                        </td>
                    </tr>
                    <tr>
                        <td>* 포지션 :</td>
                        <td>
                            <select name="position" id="position" class="position" required >
                                <option value="" selected>--- 포지션 선택 ---</option>
                                <option value="pitcher">선발투수</option>
                                <option value="catcher">포수</option>
                                <option value="firstbase">1루수</option>
                                <option value="secondbase">2루수</option>
                                <option value="thirdbase">3루수</option>
                                <option value="shortstop">유격수</option>
                                <option value="leftfield">좌익수</option>
                                <option value="centerfield">중견수</option>
                                <option value="rightfield">우익수</option>
                                <option value="DH">지명타자</option>
                                <option value="last_pitcher">마무리투수</option>
                                <option value="bullpen_pitcher">불펜투수</option>
                                <option value="bullpen_catcher">불펜포수</option>
                                <option value="entry">엔트리</option>
                                

                            </select>
                        </td>
                        <td>* 라인업 번호 :</td>
                        <td>
                            <select name="lineup" id="lineup" class="select_number" required>
                                <option value="">선택</option>
                                <option value="1">1번</option>
                                <option value="2">2번</option>
                                <option value="3">3번</option>
                                <option value="4">4번</option>
                                <option value="5">5번</option>
                                <option value="6">6번</option>
                                <option value="7">7번</option>
                                <option value="8">8번</option>
                                <option value="9">9번</option>
                                <option value="P">P</option>
                                <option value="N">None</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td>* 투타유형 :</td>
                        <td colspan="3">
                            <label><input type="radio" name="hand" value="우투우타" required> 우투우타</label><br>
                            <label><input type="radio" name="hand" value="좌투좌타"> 좌투좌타</label><br>
                            <label><input type="radio" name="hand" value="우투좌타"> 우투좌타</label><br>
                            <label><input type="radio" name="hand" value="좌투우타"> 좌투우타</label>
                        </td>
                    </tr>
                    <tr>
                        <td>특성 :</td>
                        <td colspan="3">
                            <label><input type="checkbox" name="identity[]" value="빠른발"> 빠른발</label><br>
                            <label><input type="checkbox" name="identity[]" value="장타력"> 장타력</label><br>
                            <label><input type="checkbox" name="identity[]" value="도루"> 도루</label><br>
                            <label><input type="checkbox" name="identity[]" value="수비력"> 수비력</label><br>
                            <label><input type="checkbox" name="identity[]" value="정확성"> 정확성</label><br>
                            <label><input type="checkbox" name="identity[]" value="강한어깨"> 강한어깨</label>
                        </td>
                    </tr>
                    <tr>
                        <td>수상이력 :</td>
                        <td colspan="3">
                            <textarea name="awards" placeholder="예) 2023년 신인왕, 2024년 골든글러브 등"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>* 사진 첨부 :</td>
                        <td colspan="3">
                            <div class="file-input-wrapper">
                                <label for="photo" class="file-label">파일 선택</label>
                                <input type="file" id="photo" name="photo" required onchange="updateFileName(this)">
                                <span class="file-name" id="file-name">선택된 파일 없음</span>
                            </div>

                        </td>
                    </tr>
                    <tr>
                        <td colspan="4" class="center">
                            <button type="submit" class="submit-btn">등록</button>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="4" class="fieldbtn">
                            <a href="field.php" class="go-field-btn">필드 둘러보기 &#128064; </a>
                        </td>
                    </tr>
                </table>
            </form>
        </div>
        
    </div>
    <script>
        function updateFileName(input) {
            const fileName = input.files[0] ? input.files[0].name : "선택된 파일 없음";
            document.getElementById("file-name").textContent = fileName;
        }

        window.addEventListener('scroll', function () {
            const scrollY = window.scrollY;
            const photos = document.querySelectorAll('.photo-section');
            const photos1 = document.querySelectorAll('.photo-section1');
            photos.forEach(photo => {
                photo.style.top = scrollY + 'px';
            });
            photos1.forEach(photo1 => {
                photo1.style.top = scrollY + 'px';
            });
        });

        const usedPositions = <?php
            $used = [];
            if (file_exists("myfile/players.txt")) {
                $lines = file("myfile/players.txt", FILE_IGNORE_NEW_LINES);
                foreach ($lines as $line) {
                    $parts = explode("|", $line);
                    if (count($parts) >= 4) {
                        $used[] = $parts[3];
                    }
                }
            }
            echo json_encode($used);
        ?>;

        const usedNumbers = <?php
        $nums = [];
        if (file_exists("myfile/players.txt")) {
            $lines = file("myfile/players.txt", FILE_IGNORE_NEW_LINES);
            foreach ($lines as $line) {
                $parts = explode("|", $line);
                if (count($parts) >= 2) {
                    $nums[] = $parts[1]; // number
                }
            }
        }
        echo json_encode($nums);
        ?>;

        // 포지션 선택 시 이미 사용된 경우 alert
        document.getElementById("position").addEventListener("change", function () {
            const selected = this.value;
            
            // 중복 체크에서 제외할 포지션 목록
            const excluded = ["bullpen_pitcher", "bullpen_catcher", "entry"];

            // 제외 대상이 아니면서 이미 사용된 경우만 alert
            if (!excluded.includes(selected) && usedPositions.includes(selected)) {
                alert("이미 등록된 포지션입니다.");
                this.value = "";
            }
        });


        // 라인업번호 선택 시 이미 사용된 경우 alert
        document.getElementById("lineup").addEventListener("change", function () {
            const selected = this.value;
            const usedLineups = <?php
                $lineups = [];
                if (file_exists("myfile/players.txt")) {
                    $lines = file("myfile/players.txt", FILE_IGNORE_NEW_LINES);
                    foreach ($lines as $line) {
                        $parts = explode("|", $line);
                        if (isset($parts[5])) {
                            $lineups[] = trim($parts[5]);
                        }
                    }
                }
                echo json_encode($lineups);
            ?>;

            // N은 중복 검사 제외
            if (selected !== "N" && usedLineups.includes(selected)) {
                alert("이미 지정된 번호입니다.");
                this.value = "";
            }
        });



        // 등번호 중복 확인
        document.getElementById("number").addEventListener("blur", function () {
            const input = this.value.trim();

            // 범위 검사
            const num = parseInt(input, 10);
            if (isNaN(num) || num < 0 || num > 99) {
                alert("등번호에는 0~99까지의 수만 들어갈 수 있습니다.");
                this.value = "";
                return;
            }

            // 중복 검사
            if (usedNumbers.includes(input)) {
                alert("이미 등록된 번호입니다.");
                this.value = "";
                return;
            }
        });


        // 이름칸에 숫자 들어가면 alert
        document.getElementById("name").addEventListener("input", function () {
            const input = this.value;
            if (/\d/.test(input)) {  // 숫자가 포함되어 있으면
                alert("숫자 입력은 불가능합니다.");
                this.value = input.replace(/\d/g, "");  // 숫자 제거
            }
        });
    

        // 년도에 숫자말고 다른거 들어가면 alert
        document.getElementById("year").addEventListener("input", function () {
            const val = this.value;

            // 숫자 외 문자 제거 하고 alert
            if (/[^0-9]/.test(val)) {
                alert("숫자 외의 문자는 입력할 수 없습니다.");
                this.value = val.replace(/[^0-9]/g, "");
                return;
            }

            // 4자리 넘는 경우 잘라냄
            if (val.length > 4) {
                this.value = val.slice(0, 4);
                return;
            }

            // 4자리일 때만 범위 검사
            if (val.length === 4) {
                const num = parseInt(val);
                if (num < 1950 || num > 2005) {
                    alert("1950년부터 2005년 사이의 숫자만 입력하세요.");
                    this.value = "";
                }
            }
        });


        // 윤년 처리(년도에 따라 2월 일수가 다름)
        function getMaxDayWithoutYear(month) {
            month = parseInt(month, 10);
            if (month === 2) {
                return 28;
            } else if ([4, 6, 9, 11].includes(month)) {
                return 30;
            } else {
                return 31;
            }
        }

        function getMaxDayWithYear(year, month) {
            year = parseInt(year, 10);
            month = parseInt(month, 10);
            const isLeap = (year % 4 === 0 && year % 100 !== 0) || year % 400 === 0;
            if (month === 2) {
                if (isLeap) {
                    return 29;
                } else {
                    return 28;
                }
            } else if ([4, 6, 9, 11].includes(month)) {
                return 30;
            } else {
                return 31;
            }
        }


        // 년도랑 월에 따라 일 수가 달라짐
        document.getElementById("day").addEventListener("input", function () {
            let val = this.value;
            const year = document.getElementById("year").value.trim();
            const month = document.getElementById("month").value;

            // 숫자 외 제거
            if (/[^0-9]/.test(val)) {
                alert("숫자만 입력할 수 있습니다.");
                this.value = val.replace(/[^0-9]/g, "");
                return;
            }

            // 최대 2자리까지만 허용
            if (val.length > 2) {
                this.value = val.slice(0, 2);
                val = this.value;
            }

            const day = parseInt(val, 10);

            // 년과 월 모두 비어 있으면 경고 후 초기화
            if (!year && !month) {
                alert("년과 월을 먼저 입력해주세요.");
                this.value = "";
                return;
            }

            // 월만 없는 경우
            if (!month) {
                alert("월을 먼저 입력해주세요.");
                this.value = "";
                return;
            }

            // 숫자 아닐 경우 종료
            if (isNaN(day)) return;

            // 최대 일수 계산
            let maxDay;
            if (year) {
                const y = parseInt(year, 10);
                const m = parseInt(month, 10);
                const isLeap = (y % 4 === 0 && y % 100 !== 0) || y % 400 === 0;
                maxDay = (m === 2) ? (isLeap ? 29 : 28) :
                        ([4, 6, 9, 11].includes(m) ? 30 : 31);
            } else {
                const m = parseInt(month, 10);
                maxDay = (m === 2) ? 28 :
                        ([4, 6, 9, 11].includes(m) ? 30 : 31);
            }

            // 범위 검사
            if (day < 1 || day > maxDay) {
                alert(`${month}월에는 ${maxDay}일까지 입력 가능합니다.`);
                this.value = "";
            }
        });



    </script>
</body>

</html>