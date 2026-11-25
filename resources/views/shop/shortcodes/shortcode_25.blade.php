
<div class="sc25-wrapper">
    <style>
        .sc25-wrapper {
            width: 100%;
            max-width: 900px;
            margin: 20px auto;
            color: #333;
            font-size: 14px;
            line-height: 1.6;
        }

        .sc25-wrapper *,
        .sc25-wrapper *:before,
        .sc25-wrapper *:after {
            box-sizing: border-box;
        }

        .sc25-wrapper .calculator-table-form {
            max-width: 100%;
            margin: 0 auto 18px;
        }

        .sc25-wrapper table {
            width: 100%;
            border-collapse: collapse;
        }

        .sc25-wrapper td {
            padding: 10px;
            border: 1px solid #ddd;
            vertical-align: middle;
        }

        .sc25-wrapper .table-head {
            background: #1677b8;
            color: #fff;
            font-weight: bold;
        }

        .sc25-wrapper .table-head td {
            color: #fff;
        }

        .sc25-wrapper input[type="number"] {
            max-width: 150px;
            width: 100%;
            min-height: 38px;
            padding: 7px;
            border: 1px solid #ccc;
            border-radius: 3px;
            background: #fff;
            font-size: 14px;
            outline: none;
        }

        .sc25-wrapper input[type="number"]:focus {
            border-color: #1677b8;
        }

        .sc25-wrapper input[type="radio"] {
            margin-right: 5px;
        }

        .sc25-wrapper .sc25-gender {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }

        .sc25-wrapper .sc25-gender label {
            display: inline-flex;
            align-items: center;
            cursor: pointer;
            margin: 0;
        }

        .sc25-wrapper .mandatory-star,
        .sc25-wrapper .required {
            color: red;
        }

        .sc25-wrapper .flat-btn {
            display: inline-block;
            padding: 9px 20px;
            margin: 5px;
            border: 0;
            background: #1677b8;
            color: #fff !important;
            cursor: pointer;
            border-radius: 3px;
            font-size: 14px;
        }

        .sc25-wrapper .flat-btn:hover {
            background: #105d91;
        }

        .sc25-wrapper .report-content {
            padding-top: 10px;
            display: none;
        }

        .sc25-wrapper .red {
            color: #d00;
            font-weight: bold;
            font-size: 18px;
        }

        .sc25-wrapper .sc25-error {
            display: none;
            margin-top: 12px;
            padding: 10px 12px;
            border: 1px solid #f1cccc;
            border-radius: 5px;
            background: #fff0f0;
            color: #b42318;
        }

        @media(max-width: 600px) {
            .sc25-wrapper td {
                padding: 8px 6px;
            }

            .sc25-wrapper input[type="number"] {
                max-width: 100%;
            }

            .sc25-wrapper .flat-btn {
                padding: 9px 15px;
            }
        }
    </style>

    <div class="calculator-table-form blue">
        <form class="sc25-form" autocomplete="off">
            <table cellpadding="0" cellspacing="0" class="tv12black">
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
                            <div class="sc25-gender">
                                <label>
                                    <input type="radio"
                                           name="sc25_opt_mw"
                                           value="m"
                                           checked>
                                    Đàn ông
                                </label>

                                <label>
                                    <input type="radio"
                                           name="sc25_opt_mw"
                                           value="w">
                                    Phụ nữ
                                </label>
                            </div>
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
                                   step="1"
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
                                   max="250"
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
                                   name="weight"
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

            <div class="sc25-error" role="alert" aria-live="polite"></div>
        </form>
    </div>

    <div class="report-content sc25-result">
        <div class="calculator-table-form blue">
            <table cellpadding="0" cellspacing="0" class="tv12black">
                <tbody>
                    <tr class="table-head">
                        <td>Kết quả</td>
                    </tr>

                    <tr>
                        <td>
                            Theo công thức Watson, tổng lượng nước trong
                            cơ thể của bạn là:

                            <span class="red sc25-watson-result"></span>
                            lít
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <script>
    (function() {
        'use strict';

        function initSC25(wrapper) {
            if (!wrapper || wrapper.getAttribute('data-initialized') === '1') {
                return;
            }

            wrapper.setAttribute('data-initialized', '1');

            var form = wrapper.querySelector('.sc25-form');
            var result = wrapper.querySelector('.sc25-result');
            var error = wrapper.querySelector('.sc25-error');
            var resultValue = wrapper.querySelector('.sc25-watson-result');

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

            function calculate() {
                clearError();

                var ageInput = form.querySelector('[name="age"]');
                var heightInput = form.querySelector('[name="height"]');
                var weightInput = form.querySelector('[name="weight"]');

                var age = parseInt(ageInput.value, 10);
                var height = parseFloat(heightInput.value);
                var weight = parseFloat(weightInput.value);

                var genderInput = form.querySelector(
                    'input[name="sc25_opt_mw"]:checked'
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
                    height > 250 ||
                    weight <= 0 ||
                    weight > 500 ||
                    !gender
                ) {
                    showError(
                        'Vui lòng nhập thông tin hợp lệ. Tuổi từ 18 đến 99, chiều cao từ 1 đến 250 cm và cân nặng từ 1 đến 500 kg.'
                    );
                    return;
                }

                var watsonResult;

                if (gender === 'm') {
                    // Công thức Watson dành cho nam
                    watsonResult =
                        2.447 -
                        (0.09156 * age) +
                        (0.1074 * height) +
                        (0.3362 * weight);

                } else {
                    // Công thức Watson dành cho nữ
                    watsonResult =
                        -2.097 +
                        (0.1069 * height) +
                        (0.2466 * weight);
                }

                resultValue.textContent = watsonResult.toFixed(2);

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

            // Chặn submit mặc định để không tải lại trang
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
                    resultValue.textContent = '';
                }, 0);
            });

            // Ẩn kết quả cũ khi thay đổi dữ liệu
            form.addEventListener('input', function() {
                clearError();
                result.style.display = 'none';
            });

            form.addEventListener('change', function() {
                clearError();
                result.style.display = 'none';
            });
        }

        function startSC25() {
            var wrappers = document.querySelectorAll('.sc25-wrapper');

            for (var i = 0; i < wrappers.length; i++) {
                initSC25(wrappers[i]);
            }
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', startSC25);
        } else {
            startSC25();
        }
    })();
    </script>
</div>
