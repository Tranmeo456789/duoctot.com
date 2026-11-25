
<div class="sc79-wrapper">
    <style>
        .sc79-wrapper .calculator-table-form {
            margin: 0 auto 20px;
            color: #000;
            width: 90%;
            line-height: 130%;
        }

        .sc79-wrapper .calculator-table-form table {
            width: 100%;
            color: #000;
        }

        .sc79-wrapper .calculator-table-form td {
            border-left: 1px solid #fff;
            border-right: 0;
            border-bottom: 1px solid #fff;
            padding: 10px 5px;
            vertical-align: top;
            text-align: left;
        }

        .sc79-wrapper .calculator-table-form td:first-child {
            border-left: none;
        }

        .sc79-wrapper .calculator-table-form tr:last-child td {
            border-bottom: none;
        }

        .sc79-wrapper .calculator-table-form.blue table {
            background: #E6F4FE;
            border: 1px solid #0F5885;
        }

        .sc79-wrapper .calculator-table-form.pink table {
            background: #FBE4FD;
            border: 1px solid #AD0054;
        }

        .sc79-wrapper .calculator-table-form.blue td:first-child {
            background: #CFEAFC;
        }

        .sc79-wrapper .calculator-table-form.pink td:first-child {
            background: #FFD6EB;
        }

        .sc79-wrapper .calculator-table-form tr.table-head td {
            color: #fff;
            font-weight: bold;
            font-size: 14px;
        }

        .sc79-wrapper .calculator-table-form.blue tr.table-head td {
            background: #0F5885;
        }

        .sc79-wrapper .calculator-table-form.pink tr.table-head td {
            background: #AD0054;
        }

        .sc79-wrapper .calculator-table-form input[type="radio"] {
            margin: 0;
            cursor: pointer;
        }

        .sc79-wrapper .mandatory-star {
            color: #f00;
        }

        .sc79-wrapper .flat-btn {
            border: 0;
            color: #fff;
            margin-left: 5px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            padding: 8px 15px;
            display: inline-block;
        }

        .sc79-wrapper .calculator-table-form.blue .flat-btn {
            background: #0F5885;
        }

        .sc79-wrapper .calculator-table-form.pink .flat-btn {
            background: #AD0054;
        }

        .sc79-wrapper .calculator-table-form.blue .flat-btn:hover {
            background: #0779A3;
        }

        .sc79-wrapper .calculator-table-form.pink .flat-btn:hover {
            background: #D62060;
        }

        .sc79-wrapper .calculator-table-form .form-control {
            font-size: 18px !important;
        }

        .sc79-wrapper .sc79-question-table {
            border-collapse: collapse;
            table-layout: fixed;
        }

        .sc79-wrapper .sc79-question-table td {
            border: 1px solid #ddd;
            padding: 8px 5px;
            text-align: center;
            vertical-align: middle;
        }

        .sc79-wrapper .sc79-question-table td:first-child {
            text-align: left;
        }

        .sc79-wrapper .sc79-question-table input[type="radio"] {
            margin: 0;
            cursor: pointer;
        }

        .sc79-wrapper .sc79-question-title {
            width: 30%;
        }

        .sc79-wrapper .sc79-answer-heading {
            font-size: 12px;
            font-weight: bold;
            text-align: center !important;
            vertical-align: middle !important;
        }

        .sc79-wrapper .sc79-answer-heading span {
            display: block;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 4px;
        }

        .sc79-wrapper .sc79-answer-heading small {
            display: block;
            font-size: 11px;
            line-height: 1.3;
            font-weight: normal;
        }

        .sc79-wrapper .sc79-result {
            padding-top: 20px;
            display: none;
        }

        .sc79-wrapper .sc79-result p {
            margin: 0 5px;
            text-align: center;
            padding: 15px 5px;
            background: #CFEAFC;
        }

        @media (max-width: 768px) {
            .sc79-wrapper .calculator-table-form {
                width: 100%;
            }

            .sc79-wrapper .calculator-table-form td {
                font-size: 13px;
                padding: 8px 4px;
            }

            .sc79-wrapper .sc79-question-scroll {
                overflow-x: auto;
                width: 100%;
            }

            .sc79-wrapper .sc79-question-table {
                min-width: 650px;
            }
        }
    </style>

    <div class="wpt_test fill_form">
        <div class="content">

            <!-- THÔNG TIN CÁ NHÂN -->
            <div class="calculator-table-form blue sc79-personal">
                <form class="sc79-form">
                    <table cellpadding="5" width="100%" class="bluebox2 tv12blue">
                        <tbody>
                            <tr class="table-head">
                                <td colspan="2">
                                    Tự đánh giá triệu chứng mệt mỏi mãn tính
                                </td>
                            </tr>

                            <tr>
                                <td width="50%" class="tbold">Giới tính</td>
                                <td>
                                    <input type="radio" name="sc79_sex"
                                           value="male" required>
                                    Nam

                                    <input type="radio" name="sc79_sex"
                                           value="female">
                                    Nữ
                                </td>
                            </tr>

                            <tr>
                                <td width="50%" class="tbold">
                                    Chọn tuổi của bạn
                                </td>
                                <td width="50%">
                                    <select name="age" class="form-control" required>
                                        <option value="-1">Chọn</option>
                                        @for ($i = 10; $i <= 80; $i++)
                                            <option value="{{ $i }}">{{ $i }}</option>
                                        @endfor
                                    </select>
                                </td>
                            </tr>

                            <tr>
                                <td colspan="2"></td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- 9 CÂU HỎI -->
                    <div class="sc79-question-scroll">
                        <table cellspacing="0" cellpadding="5" border="0"
                               class="bluebox2 sc79-question-table">
                            <tbody>

                                <!-- TIÊU ĐỀ THANG ĐIỂM -->
                                <tr>
                                    <td class="sc79-question-title sc79-answer-heading">
                                        Trả lời tất cả các câu hỏi
                                    </td>

                                    <td class="sc79-answer-heading">
                                        <span>1</span>
                                        <small>Hoàn toàn không đồng ý</small>
                                    </td>

                                    @for ($i = 2; $i <= 6; $i++)
                                        <td class="sc79-answer-heading">
                                            <span>{{ $i }}</span>
                                        </td>
                                    @endfor

                                    <td class="sc79-answer-heading">
                                        <span>7</span>
                                        <small>Hoàn toàn đồng ý</small>
                                    </td>
                                </tr>

                                <!-- CÂU 1 -->
                                <tr>
                                    <td class="sc79-question-title">
                                        1. Động lực của tôi thấp hơn khi tôi mệt mỏi
                                        <span class="mandatory-star">*</span>
                                    </td>
                                    @for ($i = 1; $i <= 7; $i++)
                                        <td>
                                            <input type="radio"
                                                   name="sc79_rd1"
                                                   value="{{ $i }}">
                                        </td>
                                    @endfor
                                </tr>

                                <!-- CÂU 2 -->
                                <tr>
                                    <td class="sc79-question-title">
                                        2. Tập thể dục khiến tôi mệt mỏi
                                        <span class="mandatory-star">*</span>
                                    </td>
                                    @for ($i = 1; $i <= 7; $i++)
                                        <td>
                                            <input type="radio"
                                                   name="sc79_rd2"
                                                   value="{{ $i }}">
                                        </td>
                                    @endfor
                                </tr>

                                <!-- CÂU 3 -->
                                <tr>
                                    <td class="sc79-question-title">
                                        3. Tôi dễ bị mệt mỏi
                                        <span class="mandatory-star">*</span>
                                    </td>
                                    @for ($i = 1; $i <= 7; $i++)
                                        <td>
                                            <input type="radio"
                                                   name="sc79_rd3"
                                                   value="{{ $i }}">
                                        </td>
                                    @endfor
                                </tr>

                                <!-- CÂU 4 -->
                                <tr>
                                    <td class="sc79-question-title">
                                        4. Mệt mỏi đan xen vào các hoạt động thể chất của tôi
                                        <span class="mandatory-star">*</span>
                                    </td>
                                    @for ($i = 1; $i <= 7; $i++)
                                        <td>
                                            <input type="radio"
                                                   name="sc79_rd4"
                                                   value="{{ $i }}">
                                        </td>
                                    @endfor
                                </tr>

                                <!-- CÂU 5 -->
                                <tr>
                                    <td class="sc79-question-title">
                                        5. Mệt mỏi gây ra các vấn đề thường xuyên của tôi
                                        <span class="mandatory-star">*</span>
                                    </td>
                                    @for ($i = 1; $i <= 7; $i++)
                                        <td>
                                            <input type="radio"
                                                   name="sc79_rd5"
                                                   value="{{ $i }}">
                                        </td>
                                    @endfor
                                </tr>

                                <!-- CÂU 6 -->
                                <tr>
                                    <td class="sc79-question-title">
                                        6. Sự mệt mỏi ngăn cản duy trì các hoạt động thể chất chức năng
                                        <span class="mandatory-star">*</span>
                                    </td>
                                    @for ($i = 1; $i <= 7; $i++)
                                        <td>
                                            <input type="radio"
                                                   name="sc79_rd6"
                                                   value="{{ $i }}">
                                        </td>
                                    @endfor
                                </tr>

                                <!-- CÂU 7 -->
                                <tr>
                                    <td class="sc79-question-title">
                                        7. Mệt mỏi xen lẫn trong khi tôi thực hiện các nghĩa vụ và trách nhiệm của mình
                                        <span class="mandatory-star">*</span>
                                    </td>
                                    @for ($i = 1; $i <= 7; $i++)
                                        <td>
                                            <input type="radio"
                                                   name="sc79_rd7"
                                                   value="{{ $i }}">
                                        </td>
                                    @endfor
                                </tr>

                                <!-- CÂU 8 -->
                                <tr>
                                    <td class="sc79-question-title">
                                        8. Mệt mỏi là một trong 3 triệu chứng làm tôi kiệt sức nhất
                                        <span class="mandatory-star">*</span>
                                    </td>
                                    @for ($i = 1; $i <= 7; $i++)
                                        <td>
                                            <input type="radio"
                                                   name="sc79_rd8"
                                                   value="{{ $i }}">
                                        </td>
                                    @endfor
                                </tr>

                                <!-- CÂU 9 -->
                                <tr>
                                    <td class="sc79-question-title">
                                        9. Mệt mỏi xen lẫn trong công việc, gia đình và đời sống xã hội của tôi
                                        <span class="mandatory-star">*</span>
                                    </td>
                                    @for ($i = 1; $i <= 7; $i++)
                                        <td>
                                            <input type="radio"
                                                   name="sc79_rd9"
                                                   value="{{ $i }}">
                                        </td>
                                    @endfor
                                </tr>

                                <tr>
                                    <td colspan="8" align="center" height="50">
                                        <button type="submit" class="flat-btn">
                                            Nộp
                                        </button>
                                    </td>
                                </tr>

                            </tbody>
                        </table>
                    </div>
                </form>
            </div>

            <!-- KẾT QUẢ -->
            <div class="calculator-table-form blue sc79-result">
                <table width="100%" cellpadding="0" cellspacing="0">
                    <tbody>
                        <tr class="table-head">
                            <td style="text-align: center;">
                                Thang điểm Fatigue Severity scale
                            </td>
                        </tr>

                        <tr>
                            <td class="content14" bgcolor="#CFEAFC">
                                <p>
                                    <b class="sc79-total"></b>
                                    <br><br>
                                    <b class="sc79-content"></b>
                                </p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <script>
    (function () {
        var script = document.currentScript;
        var container = script ? script.closest('.sc79-wrapper') : null;

        if (!container) {
            return;
        }

        var form = container.querySelector('.sc79-form');
        var personalBox = container.querySelector('.sc79-personal');
        var resultBox = container.querySelector('.sc79-result');

        if (!form || !personalBox || !resultBox) {
            return;
        }

        var totalElement = container.querySelector('.sc79-total');
        var contentElement = container.querySelector('.sc79-content');

        // Đổi màu giao diện theo giới tính
        var genderInputs = form.querySelectorAll('[name="sc79_sex"]');

        genderInputs.forEach(function (input) {
            input.addEventListener('change', function () {
                if (this.value === 'male') {
                    personalBox.classList.remove('pink');
                    personalBox.classList.add('blue');

                    resultBox.classList.remove('pink');
                    resultBox.classList.add('blue');
                } else {
                    personalBox.classList.remove('blue');
                    personalBox.classList.add('pink');

                    resultBox.classList.remove('blue');
                    resultBox.classList.add('pink');
                }

                resultBox.style.display = 'none';
            });
        });

        // Ẩn kết quả khi thay đổi câu trả lời
        form.addEventListener('change', function () {
            resultBox.style.display = 'none';
        });

        // Xử lý nộp khảo sát
        form.addEventListener('submit', function (event) {
            event.preventDefault();

            resultBox.style.display = 'none';

            // Kiểm tra giới tính
            var sex = form.querySelector(
                '[name="sc79_sex"]:checked'
            );

            if (!sex) {
                alert('Bạn chưa chọn giới tính');
                return;
            }

            // Kiểm tra tuổi
            var age = form.querySelector('[name="age"]').value;

            if (age === '-1' || age === '') {
                alert('Vui lòng chọn tuổi của bạn!');
                form.querySelector('[name="age"]').focus();
                return;
            }

            // Kiểm tra đủ 9 câu hỏi
            for (var i = 1; i <= 9; i++) {
                var answer = form.querySelector(
                    '[name="sc79_rd' + i + '"]:checked'
                );

                if (!answer) {
                    alert('Bạn chưa trả lời câu hỏi số ' + i + '!');
                    return;
                }
            }

            // Tính tổng điểm
            var total = 0;

            for (var j = 1; j <= 9; j++) {
                var selected = form.querySelector(
                    '[name="sc79_rd' + j + '"]:checked'
                );

                total += parseInt(selected.value, 10);
            }

            // Phân loại theo logic shortcode gốc
            var result = '';

            if (total >= 9 && total <= 35) {
                result = 'Bình thường';
            } else if (total > 35) {
                result = 'Độ mệt mỏi cao';
            }

            totalElement.textContent = 'Tổng điểm: ' + total;
            contentElement.textContent = result;

            resultBox.style.display = 'block';
        });

    })();
    </script>
</div>
