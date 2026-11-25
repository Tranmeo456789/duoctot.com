
<div class="sc72-wrapper">
    <style>
        .sc72-wrapper .calculator-table,
        .sc72-wrapper .calculator-table-form {
            margin: 0 0 20px 0;
            color: #000;
            width: 90%;
            margin-left: auto;
            margin-right: auto;
            line-height: 130%;
        }

        .sc72-wrapper .calculator-table-form table,
        .sc72-wrapper .calculator-table table {
            width: 100%;
            color: #000;
        }

        .sc72-wrapper .calculator-table-form td,
        .sc72-wrapper .calculator-table td {
            border-left: 1px solid #fff;
        }

        .sc72-wrapper .calculator-table-form td:nth-child(1),
        .sc72-wrapper .calculator-table td:nth-child(1) {
            border-left: none;
        }

        .sc72-wrapper .calculator-table-form.pink table {
            background: #FBE4FD;
            border: 1px solid #AD0054;
        }

        .sc72-wrapper .calculator-table-form.pink td:first-child {
            background: #FFD6EB;
        }

        .sc72-wrapper .calculator-table-form tr.table-head td {
            color: #fff;
            font-weight: bold;
            font-size: 14px;
            background: #AD0054;
        }

        .sc72-wrapper .calculator-table-form input[type="radio"],
        .sc72-wrapper .calculator-table-form input[type="checkbox"] {
            margin-right: 5px;
        }

        .sc72-wrapper .calculator-table-form tr:last-child td {
            text-align: center;
        }

        .sc72-wrapper .calculator-table-form tr.leftalign td {
            text-align: left !important;
        }

        .sc72-wrapper .calculator-table-form td {
            border-right: 0;
            border-bottom: 1px solid #fff;
            padding: 10px 5px;
            vertical-align: top;
            text-align: left;
        }

        .sc72-wrapper .calculator-table-form tr:last-child td {
            border-bottom: none;
        }

        .sc72-wrapper .mandatory-star {
            color: #f00;
        }

        .sc72-wrapper .required {
            color: #B30000;
            text-align: left;
            float: left;
            padding-top: 15px;
        }

        .sc72-wrapper .flat-btn {
            border: 0;
            color: #fff;
            margin-left: 5px;
            cursor: pointer;
            background: #AD0054;
            font-weight: 600;
            font-size: 13px;
            padding: 8px 15px;
            display: inline-block;
        }

        .sc72-wrapper .flat-btn:hover {
            background: #D62060;
            color: #fff;
        }

        .sc72-wrapper .form-control {
            font-size: 18px !important;
        }

        .sc72-wrapper .sc72-result {
            padding-top: 20px;
            display: none;
        }

        .sc72-wrapper .sc72-result table {
            width: 100%;
            border-collapse: collapse;
        }

        .sc72-wrapper .sc72-result td {
            padding: 10px;
            vertical-align: top;
        }

        .sc72-wrapper .sc72-result .tv12red {
            color: #B30035;
        }

        .sc72-wrapper input[type="text"] {
            max-width: 100%;
        }

        @media (max-width: 576px) {
            .sc72-wrapper .calculator-table-form {
                width: 100%;
            }

            .sc72-wrapper .calculator-table-form td {
                font-size: 13px;
                padding: 8px 5px;
            }
        }
    </style>

    <div class="wpt_test fill_form">
        <div class="content">

            <div class="calculator-table-form pink">
                <form class="sc72-form" novalidate>
                    <table class="content16" border="0" width="100%"
                           cellpadding="5" cellspacing="1">
                        <tbody>
                            <tr class="table-head">
                                <td colspan="2">Nhập các thông tin chi tiết</td>
                            </tr>

                            <tr>
                                <td width="50%">
                                    Tuổi <span class="mandatory-star">*</span>
                                </td>
                                <td width="50%">
                                    <input type="text"
                                           name="age"
                                           size="3"
                                           maxlength="2"
                                           inputmode="numeric"
                                           placeholder=""
                                           style="color: #ccc;">
                                </td>
                            </tr>

                            <tr>
                                <td width="50%">
                                    Hiện đang mang thai bao nhiêu tháng
                                    <span class="mandatory-star">*</span>
                                </td>
                                <td width="50%">
                                    <select name="month" class="form-control">
                                        @for ($i = 2; $i <= 9; $i++)
                                            <option value="{{ $i }}">{{ $i }}</option>
                                        @endfor
                                    </select>
                                </td>
                            </tr>

                            <tr>
                                <td width="50%">
                                    Chiều cao
                                    <span class="mandatory-star">*</span>
                                </td>
                                <td width="50%">
                                    <select name="cm" class="form-control">
                                        @for ($i = 121; $i <= 212; $i++)
                                            <option value="{{ $i }}" {{ $i == 170 ? 'selected' : '' }}>
                                                {{ $i }}
                                            </option>
                                        @endfor
                                    </select>
                                    cm
                                </td>
                            </tr>

                            <tr>
                                <td width="50%">
                                    Cân nặng trước khi mang thai
                                    <span class="mandatory-star">*</span>
                                </td>
                                <td width="50%">
                                    <input type="text"
                                           name="bkilos"
                                           size="3"
                                           maxlength="3"
                                           inputmode="decimal"
                                           style="color: #ccc;">
                                    Kg
                                </td>
                            </tr>

                            <tr>
                                <td width="50%">
                                    Cân nặng hiện tại
                                    <span class="mandatory-star">*</span>
                                </td>
                                <td width="50%">
                                    <input type="text"
                                           name="kilos"
                                           size="3"
                                           maxlength="3"
                                           inputmode="decimal"
                                           style="color: #ccc;">
                                    Kg
                                </td>
                            </tr>

                            <tr>
                                <td colspan="2" align="center" width="100%">
                                    <span class="mandatory-star">*</span>
                                    Yêu cầu

                                    <button type="submit" class="flat-btn">
                                        Tính toán
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </form>
            </div>

            <!-- KẾT QUẢ -->
            <div class="calculator-table-form pink sc72-result">
                <table width="100%" cellpadding="7" cellspacing="0">
                    <tbody>
                        <tr class="table-head">
                            <td colspan="2">Kết quả</td>
                        </tr>

                        <tr>
                            <td>Cân nặng hiện tại của bạn</td>
                            <td>
                                <b class="tv12red sc72-kilo-ht"></b>
                            </td>
                        </tr>

                        <tr>
                            <td>Cân nặng của bạn trước khi mang thai</td>
                            <td>
                                <b class="tv12red sc72-kilo-mt"></b>
                            </td>
                        </tr>

                        <tr>
                            <td colspan="2" align="center">
                                <table width="100%" cellpadding="10">
                                    <tbody>
                                        <tr>
                                            <td>
                                                <center>
                                                    Bạn đã tăng được:
                                                    <font color="red">
                                                        <b class="sc72-so-sanh"></b>
                                                    </font>
                                                    <br><br>
                                                </center>

                                                Cân nặng lý tưởng của bạn ở tháng thứ
                                                <font color="red">
                                                    <b class="sc72-month"></b>
                                                </font>
                                                của thai kỳ là từ
                                                <font color="red">
                                                    <b class="sc72-weight-to"></b>
                                                </font>
                                                đến
                                                <font color="red">
                                                    <b class="sc72-weight-from"></b>
                                                </font>
                                                kg
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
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
        var container = script ? script.closest('.sc72-wrapper') : null;

        if (!container) {
            return;
        }

        var form = container.querySelector('.sc72-form');
        var resultBox = container.querySelector('.sc72-result');

        if (!form || !resultBox) {
            return;
        }

        var ageInput = form.querySelector('[name="age"]');
        var monthInput = form.querySelector('[name="month"]');
        var heightInput = form.querySelector('[name="cm"]');
        var beforeWeightInput = form.querySelector('[name="bkilos"]');
        var currentWeightInput = form.querySelector('[name="kilos"]');

        // Đổi màu chữ input giống giao diện cũ
        [ageInput, beforeWeightInput, currentWeightInput].forEach(function (input) {
            var defaultValue = input.value;

            input.style.color = '#ccc';

            input.addEventListener('focus', function () {
                input.style.color = '#000';
            });

            input.addEventListener('blur', function () {
                input.style.color = input.value !== defaultValue ? '#000' : '#ccc';
            });

            input.addEventListener('input', function () {
                resultBox.style.display = 'none';
            });
        });

        // Chỉ cho phép nhập số và dấu thập phân
        [beforeWeightInput, currentWeightInput].forEach(function (input) {
            input.addEventListener('input', function () {
                input.value = input.value.replace(/[^0-9.]/g, '');

                var parts = input.value.split('.');
                if (parts.length > 2) {
                    input.value = parts[0] + '.' + parts.slice(1).join('');
                }
            });
        });

        ageInput.addEventListener('input', function () {
            ageInput.value = ageInput.value.replace(/[^0-9]/g, '');
        });

        // Ẩn kết quả cũ khi thay đổi lựa chọn
        [monthInput, heightInput].forEach(function (input) {
            input.addEventListener('change', function () {
                resultBox.style.display = 'none';
            });
        });

        form.addEventListener('submit', function (event) {
            event.preventDefault();

            resultBox.style.display = 'none';

            var age = parseInt(ageInput.value, 10);
            var cm = parseFloat(heightInput.value);
            var beforeWeight = parseFloat(beforeWeightInput.value);
            var currentWeight = parseFloat(currentWeightInput.value);
            var month = monthInput.value;

            // Kiểm tra tuổi
            if (ageInput.value.trim() === '') {
                alert('Vui lòng nhập tuổi của bạn!');
                ageInput.focus();
                return;
            }

            if (age < 16 || age > 50) {
                alert('Vui lòng nhập độ tuổi hợp lệ từ 16 đến 50 tuổi!');
                ageInput.focus();
                return;
            }

            // Kiểm tra chiều cao
            if (!cm || cm <= 0) {
                alert('Vui lòng nhập chiều cao của bạn!');
                heightInput.focus();
                return;
            }

            // Kiểm tra cân nặng trước khi mang thai
            if (beforeWeightInput.value.trim() === '' || !Number.isFinite(beforeWeight)) {
                alert('Vui lòng nhập cân nặng của bạn trước khi mang thai!');
                beforeWeightInput.focus();
                return;
            }

            if (beforeWeight <= 30 || beforeWeight > 130) {
                alert('Vui lòng nhập cân nặng trước khi mang thai của bạn từ 31 đến 130 kg!');
                beforeWeightInput.focus();
                return;
            }

            // Kiểm tra cân nặng hiện tại
            if (currentWeightInput.value.trim() === '' || !Number.isFinite(currentWeight)) {
                alert('Vui lòng nhập cân nặng hiện tại của bạn!');
                currentWeightInput.focus();
                return;
            }

            if (currentWeight <= 30 || currentWeight > 130) {
                alert('Vui lòng nhập cân nặng hiện tại của bạn từ 31 đến 130 kg!');
                currentWeightInput.focus();
                return;
            }

            if (beforeWeight >= currentWeight) {
                alert('Vui lòng kiểm tra cân nặng hiện tại của bạn! Cân nặng hiện tại của bạn không được nhỏ hơn cân nặng trước khi mang thai!');
                currentWeightInput.focus();
                return;
            }

            // Tính toán
            var weightDifference = currentWeight - beforeWeight;

            var bmi = beforeWeight / ((cm / 100) * (cm / 100));

            var weightTo = 0;
            var weightFrom = 0;

            if (bmi < 18.5) {
                weightTo = beforeWeight + 1.4;
                weightFrom = beforeWeight + 2;
            } else if (bmi >= 18.5 && bmi <= 24.9) {
                weightTo = beforeWeight + 1.3;
                weightFrom = beforeWeight + 1.78;
            } else if (bmi >= 25 && bmi <= 29.9) {
                weightTo = beforeWeight + 0.76;
                weightFrom = beforeWeight + 1.26;
            } else if (bmi >= 30) {
                weightTo = beforeWeight + 0.56;
                weightFrom = beforeWeight + 1;
            }

            // Hiển thị kết quả
            container.querySelector('.sc72-kilo-ht').textContent =
                currentWeight + ' kg';

            container.querySelector('.sc72-kilo-mt').textContent =
                beforeWeight + ' kg';

            container.querySelector('.sc72-so-sanh').textContent =
                weightDifference.toFixed(2) + ' kg';

            container.querySelector('.sc72-month').textContent = month;

            container.querySelector('.sc72-weight-to').textContent =
                weightTo.toFixed(2);

            container.querySelector('.sc72-weight-from').textContent =
                weightFrom.toFixed(2);

            resultBox.style.display = 'block';
        });

    })();
    </script>
</div>
