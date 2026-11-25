
<div class="sc23-wrapper">
    <style>
        .sc23-wrapper {
            width: 100%;
            max-width: 900px;
            margin: 20px auto;
            color: #333;
            font-size: 14px;
            line-height: 1.6;
        }

        .sc23-wrapper *,
        .sc23-wrapper *:before,
        .sc23-wrapper *:after {
            box-sizing: border-box;
        }

        .sc23-wrapper .calculator-table-form table {
            width: 100%;
            background: #ebf3f4;
            border: 1px solid #eee;
            border-bottom: 2px solid #187681;
            border-collapse: collapse;
            box-shadow: 0 0 20px rgba(0,0,0,.1),
                        0 10px 20px rgba(0,0,0,.05);
        }

        .sc23-wrapper .calculator-table-form td {
            border: 1px solid #fff;
            padding: 10px;
            color: #000;
        }

        .sc23-wrapper .calculator-table-form tr.table-head {
            background: #187681;
            color: #fff;
            text-align: left;
        }

        .sc23-wrapper .calculator-table-form tr.table-head td {
            color: #fff;
            font-weight: bold;
        }

        .sc23-wrapper input[type=number] {
            width: 100%;
            max-width: 250px;
            min-height: 36px;
            padding: 5px 8px;
            background: #fff;
            border: 1px solid #ccc;
            border-radius: 3px;
            outline: none;
            font-size: 14px;
        }

        .sc23-wrapper input[type=number]:focus {
            border-color: #187681;
        }

        .sc23-wrapper input[type=radio] {
            margin-right: 5px;
        }

        .sc23-wrapper .flat-btn {
            cursor: pointer;
            margin: 5px;
            background: #187681;
            border: 0;
            border-radius: 3px;
            color: #fff !important;
            font-size: 14px;
            padding: 10px 20px;
            text-decoration: none !important;
        }

        .sc23-wrapper .flat-btn:hover {
            opacity: .9;
            color: #fff !important;
        }

        .sc23-wrapper .required,
        .sc23-wrapper .mandatory-star {
            color: #c00;
        }

        .sc23-wrapper .red {
            color: red;
            font-weight: bold;
        }

        .sc23-wrapper .calc-result {
            padding-top: 10px;
            display: none;
        }

        .sc23-wrapper .sc23-error {
            display: none;
            margin-top: 12px;
            padding: 10px 12px;
            border: 1px solid #f1cccc;
            border-radius: 5px;
            background: #fff0f0;
            color: #b42318;
        }

        @media(max-width: 600px) {
            .sc23-wrapper .calculator-table-form td {
                padding: 8px 6px;
            }

            .sc23-wrapper input[type=number] {
                max-width: 100%;
            }

            .sc23-wrapper .flat-btn {
                padding: 9px 15px;
                margin: 5px 3px;
            }
        }
    </style>

    <div class="calculator-table-form blue">
        <form class="sc23-form" autocomplete="off">
            <table cellpadding="0" cellspacing="0">
                <tbody>
                    <tr class="table-head">
                        <td colspan="2">Nhập chi tiết của bạn</td>
                    </tr>

                    <tr>
                        <td>
                            Giới tính
                            <span class="mandatory-star">*</span>
                        </td>
                        <td>
                            <label>
                                <input type="radio"
                                       name="sc23_opt_mw"
                                       value="m"
                                       checked>
                                Đàn ông
                            </label>

                            &nbsp;

                            <label>
                                <input type="radio"
                                       name="sc23_opt_mw"
                                       value="w">
                                Phụ nữ
                            </label>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            Tuổi
                            <span class="mandatory-star">*</span>
                        </td>
                        <td>
                            <input type="number"
                                   name="age"
                                   min="18"
                                   max="99"
                                   placeholder="18 - 99"
                                   required>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            Chiều cao
                            <span class="mandatory-star">*</span>
                        </td>
                        <td>
                            <input type="number"
                                   name="height"
                                   min="1"
                                   max="300"
                                   step="any"
                                   placeholder="170"
                                   required>
                            cm
                        </td>
                    </tr>

                    <tr>
                        <td>
                            Trọng lượng
                            <span class="mandatory-star">*</span>
                        </td>
                        <td>
                            <input type="number"
                                   name="pounds"
                                   min="1"
                                   max="500"
                                   step="any"
                                   placeholder="70"
                                   required>
                            kg
                        </td>
                    </tr>

                    <tr>
                        <td colspan="2">
                            <span class="required">* Yêu cầu</span>

                            <button type="submit" class="flat-btn">
                                Tính toán
                            </button>

                            <button type="reset" class="flat-btn">
                                Nhập lại
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>

            <div class="sc23-error" role="alert" aria-live="polite"></div>
        </form>
    </div>

    <div class="calculator-table-form blue calc-result sc23-result"
         style="padding-top:10px;display:none;">

        <table cellpadding="0" cellspacing="0">
            <tbody>
                <tr class="table-head">
                    <td>Kết quả</td>
                </tr>

                <tr>
                    <td>
                        Với độ tuổi, chiều cao và cân nặng của bạn,
                        tỷ lệ trao đổi chất khi nghỉ ngơi hoặc tỷ lệ
                        trao đổi chất cơ bản (BMR) của bạn là

                        <span class="red ketqua1">0</span>
                        calo/ngày.

                        <br><br>

                        Con số này là cơ sở tham khảo cho việc ăn uống
                        và tiêu thụ calo. Bạn có thể lập kế hoạch duy trì
                        cân nặng hiện tại, giảm cân hoặc tăng cân dựa
                        trên số liệu này.
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <script>
    (function() {
        'use strict';

        function initSC23(wrapper) {
            if (!wrapper || wrapper.getAttribute('data-initialized') === '1') {
                return;
            }

            wrapper.setAttribute('data-initialized', '1');

            var form = wrapper.querySelector('.sc23-form');
            var result = wrapper.querySelector('.sc23-result');
            var error = wrapper.querySelector('.sc23-error');
            var resultValue = wrapper.querySelector('.ketqua1');

            if (!form || !result || !error || !resultValue) {
                return;
            }

            function showError(message) {
                error.textContent = message;
                error.style.display = 'block';
                result.style.display = 'none';
            }

            function clearError() {
                error.textContent = '';
                error.style.display = 'none';
            }

            function formatNumber(value) {
                return value.toLocaleString('en-US', {
                    minimumFractionDigits: 0,
                    maximumFractionDigits: 2
                });
            }

            function calculate() {
                clearError();

                var ageInput = form.querySelector('[name="age"]');
                var heightInput = form.querySelector('[name="height"]');
                var weightInput = form.querySelector('[name="pounds"]');

                var age = parseInt(ageInput.value, 10);
                var height = parseFloat(heightInput.value);
                var weight = parseFloat(weightInput.value);

                var genderInput = form.querySelector(
                    'input[name="sc23_opt_mw"]:checked'
                );

                var gender = genderInput ? genderInput.value : '';

                if (
                    ageInput.value.trim() === '' ||
                    heightInput.value.trim() === '' ||
                    weightInput.value.trim() === '' ||
                    !isFinite(age) ||
                    !isFinite(height) ||
                    !isFinite(weight) ||
                    age < 18 ||
                    age > 99 ||
                    height <= 0 ||
                    height > 300 ||
                    weight <= 0 ||
                    weight > 500 ||
                    !gender
                ) {
                    showError('Vui lòng nhập tuổi, chiều cao và cân nặng hợp lệ.');
                    return;
                }

                var ketqua;

                if (gender === 'm') {
                    // Công thức Mifflin-St Jeor dành cho nam
                    ketqua = (10 * weight) +
                             (6.25 * height) -
                             (5 * age) + 5;

                } else {
                    // Công thức Mifflin-St Jeor dành cho nữ
                    ketqua = (10 * weight) +
                             (6.25 * height) -
                             (5 * age) - 161;
                }

                resultValue.textContent = formatNumber(ketqua);

                result.style.display = 'block';

                // Cuộn đến kết quả
                setTimeout(function() {
                    var top = result.getBoundingClientRect().top +
                        window.pageYOffset - 100;

                    try {
                        window.scrollTo({
                            top: top,
                            behavior: 'smooth'
                        });
                    } catch (e) {
                        window.scrollTo(0, top);
                    }
                }, 100);
            }

            // Ngăn form tải lại trang
            form.addEventListener('submit', function(event) {
                event.preventDefault();
                event.stopPropagation();
                calculate();
            });

            // Nhập lại
            form.addEventListener('reset', function() {
                setTimeout(function() {
                    clearError();
                    result.style.display = 'none';
                    resultValue.textContent = '0';
                }, 0);
            });

            // Ẩn kết quả cũ khi thay đổi thông tin
            form.addEventListener('input', function() {
                clearError();
                result.style.display = 'none';
            });

            form.addEventListener('change', function() {
                clearError();
                result.style.display = 'none';
            });
        }

        function startSC23() {
            var wrappers = document.querySelectorAll('.sc23-wrapper');

            for (var i = 0; i < wrappers.length; i++) {
                initSC23(wrappers[i]);
            }
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', startSC23);
        } else {
            startSC23();
        }
    })();
    </script>
</div>
