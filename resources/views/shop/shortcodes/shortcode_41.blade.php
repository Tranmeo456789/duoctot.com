
<div class="sc41-wrapper">
    <style>
        .sc41-wrapper table {
            border-collapse: collapse;
            width: 100%;
        }

        .sc41-wrapper table td,
        .sc41-wrapper table th {
            border: 1px solid #ddd;
            padding: 8px;
        }

        .sc41-wrapper table tr td:first-child,
        .sc41-wrapper table tr th:first-child {
            width: 1px;
            text-align: left;
            white-space: nowrap;
        }

        .sc41-wrapper table th {
            background-color: #187681;
            color: #fff;
        }

        .sc41-wrapper input[type="radio"],
        .sc41-wrapper input[type="checkbox"] {
            margin-left: 20px;
            margin-right: 5px;
        }

        .sc41-wrapper input[type="number"],
        .sc41-wrapper select {
            max-width: 200px;
            width: 100%;
        }

        .sc41-wrapper .mandatory-star {
            color: #ff0000;
        }

        .sc41-wrapper .sc41-result {
            display: none;
            margin-top: 15px;
            padding: 12px;
            background: #ebf3f4;
            border: 1px solid #ddd;
        }

        .sc41-wrapper .sc41-result p {
            margin-bottom: 8px;
        }

        .sc41-wrapper .sc41-actions {
            text-align: center;
        }

        .sc41-wrapper .sc41-reset {
            margin-left: 6px;
        }

        @media (max-width: 575px) {
            .sc41-wrapper table td,
            .sc41-wrapper table th {
                padding: 7px 5px;
            }

            .sc41-wrapper table tr td:first-child {
                white-space: normal;
            }

            .sc41-wrapper input[type="radio"] {
                margin-left: 8px;
            }
        }
    </style>

    <div class="wpt_test fill_form">
        <div class="content">
            <div class="calculator-table-form blue">
                <form class="sc41-form" novalidate>
                    <table>
                        <thead>
                            <tr>
                                <th colspan="2">Tính giảm cân</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <td>
                                    <label>Giới tính <span class="mandatory-star">*</span></label>
                                </td>
                                <td>
                                    <input type="radio"
                                           value="sex_male"
                                           name="sc41_sex"
                                           required>
                                    <label>Nam</label>

                                    <input type="radio"
                                           value="sex_female"
                                           name="sc41_sex">
                                    <label>Nữ</label>
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    <label>Tuổi <span class="mandatory-star">*</span></label>
                                </td>
                                <td>
                                    <input type="number"
                                           min="1"
                                           max="150"
                                           name="age"
                                           class="form-control form-control-sm"
                                           required>
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    <label>Chiều cao (cm) <span class="mandatory-star">*</span></label>
                                </td>
                                <td>
                                    <input type="number"
                                           min="50"
                                           max="250"
                                           step="any"
                                           name="height"
                                           class="form-control form-control-sm"
                                           required>
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    <label>Cân nặng hiện tại (kg) <span class="mandatory-star">*</span></label>
                                </td>
                                <td>
                                    <input type="number"
                                           min="10"
                                           max="200"
                                           step="any"
                                           name="weight"
                                           class="form-control form-control-sm"
                                           required>
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    <label>Mục tiêu <span class="mandatory-star">*</span></label>
                                </td>
                                <td>
                                    <select name="target"
                                            class="form-control form-control-sm"
                                            required>
                                        <option selected disabled value="">--Hãy chọn--</option>
                                        <option value="tc">Tăng cân</option>
                                        <option value="gc">Giảm cân</option>
                                        <option value="dt">Duy trì cân nặng</option>
                                    </select>
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    <label>Cân nặng mục tiêu (kg) <span class="mandatory-star">*</span></label>
                                </td>
                                <td>
                                    <input type="number"
                                           min="10"
                                           max="200"
                                           step="any"
                                           name="target_weight"
                                           class="form-control form-control-sm"
                                           required>
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    <label>Lối sống <span class="mandatory-star">*</span></label>
                                </td>
                                <td>
                                    <select name="life_style"
                                            class="form-control form-control-sm"
                                            required>
                                        <option selected disabled value="">--Hãy chọn--</option>
                                        <option value="1.375">Hoạt động nhẹ</option>
                                        <option value="1.55">Hoạt động vừa phải</option>
                                        <option value="1.725">Hoạt động mạnh</option>
                                        <option value="1.9">Rất tích cực</option>
                                    </select>
                                </td>
                            </tr>
                        </tbody>

                        <tfoot>
                            <tr>
                                <td colspan="2" class="sc41-actions">
                                    <button type="submit" class="btn btn-primary btn-sm">
                                        Xác nhận
                                    </button>

                                    <button type="reset" class="btn btn-secondary btn-sm sc41-reset">
                                        Làm mới
                                    </button>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </form>
            </div>
        </div>
    </div>

    <div class="sc41-result">
        <div><b>Kết quả:</b></div>
        <p class="sc41-bmr-result"></p>
        <p class="sc41-tdee-result"></p>
        <p class="sc41-calorie-result"></p>
    </div>

    <script>
        (function () {
            function initSC41() {
                var calculators = document.querySelectorAll('.sc41-wrapper');

                Array.prototype.forEach.call(calculators, function (calculator) {
                    if (calculator.getAttribute('data-sc41-initialized') === '1') {
                        return;
                    }

                    calculator.setAttribute('data-sc41-initialized', '1');

                    var form = calculator.querySelector('.sc41-form');
                    var resultBox = calculator.querySelector('.sc41-result');

                    var bmrResult = calculator.querySelector('.sc41-bmr-result');
                    var tdeeResult = calculator.querySelector('.sc41-tdee-result');
                    var calorieResult = calculator.querySelector('.sc41-calorie-result');

                    if (!form) {
                        return;
                    }

                    function hideResult() {
                        resultBox.style.display = 'none';
                        bmrResult.innerHTML = '';
                        tdeeResult.innerHTML = '';
                        calorieResult.innerHTML = '';
                    }

                    function formatNumber(number) {
                        return Math.round(number).toLocaleString('vi-VN');
                    }

                    form.addEventListener('submit', function (event) {
                        // Ngăn form tải lại trang
                        event.preventDefault();

                        var genderInput = form.querySelector('[name="sc41_sex"]:checked');

                        var age = parseFloat(form.querySelector('[name="age"]').value);
                        var height = parseFloat(form.querySelector('[name="height"]').value);
                        var weight = parseFloat(form.querySelector('[name="weight"]').value);

                        var target = form.querySelector('[name="target"]').value;

                        var targetWeight = parseFloat(
                            form.querySelector('[name="target_weight"]').value
                        );

                        var activity = parseFloat(
                            form.querySelector('[name="life_style"]').value
                        );

                        var gender = genderInput ? genderInput.value : '';

                        if (
                            !gender ||
                            !Number.isFinite(age) ||
                            !Number.isFinite(height) ||
                            !Number.isFinite(weight) ||
                            !Number.isFinite(targetWeight) ||
                            !target ||
                            !Number.isFinite(activity)
                        ) {
                            hideResult();
                            alert('Vui lòng nhập đầy đủ thông tin.');
                            return;
                        }

                        if (
                            age < 1 || age > 150 ||
                            height < 50 || height > 250 ||
                            weight < 10 || weight > 200 ||
                            targetWeight < 10 || targetWeight > 200
                        ) {
                            hideResult();
                            alert('Vui lòng kiểm tra lại tuổi, chiều cao và cân nặng.');
                            return;
                        }

                        if (target === 'tc' && targetWeight <= weight) {
                            hideResult();
                            alert('Cân nặng mục tiêu phải lớn hơn cân nặng hiện tại khi chọn tăng cân.');
                            return;
                        }

                        if (target === 'gc' && targetWeight >= weight) {
                            hideResult();
                            alert('Cân nặng mục tiêu phải nhỏ hơn cân nặng hiện tại khi chọn giảm cân.');
                            return;
                        }

                        if (target === 'dt' && targetWeight !== weight) {
                            hideResult();
                            alert('Khi chọn duy trì cân nặng, cân nặng mục tiêu nên bằng cân nặng hiện tại.');
                            return;
                        }

                        // Tính BMR theo công thức gốc
                        var bmr;

                        if (gender === 'sex_female') {
                            bmr = (9.247 * weight) +
                                  (3.098 * height) -
                                  (4.330 * age) +
                                  447.593;
                        } else {
                            bmr = (13.397 * weight) +
                                  (4.799 * height) -
                                  (5.677 * age) +
                                  88.362;
                        }

                        // Tính TDEE
                        var tdee = bmr * activity;

                        var result = '';

                        if (target === 'tc') {
                            result = 'Bạn nên nạp vào cơ thể khoảng <b>' +
                                formatNumber(tdee * 1.1) +
                                ' đến ' +
                                formatNumber(tdee * 1.2) +
                                ' calo/ngày</b> để tăng cân.';

                        } else if (target === 'gc') {
                            result = 'Theo công thức gốc, bạn nên nạp ít hơn mức duy trì là <b>' +
                                formatNumber(tdee) +
                                ' calo/ngày</b> để giảm cân.';

                        } else {
                            result = 'Bạn nên nạp khoảng <b>' +
                                formatNumber(tdee) +
                                ' calo/ngày</b> để duy trì cân nặng.';
                        }

                        bmrResult.innerHTML =
                            'BMR (chuyển hóa cơ bản): <b>' +
                            formatNumber(bmr) +
                            ' calo/ngày</b>.';

                        tdeeResult.innerHTML =
                            'TDEE (năng lượng tiêu hao mỗi ngày): <b>' +
                            formatNumber(tdee) +
                            ' calo/ngày</b>.';

                        calorieResult.innerHTML = result;

                        resultBox.style.display = 'block';
                    });

                    // Xóa kết quả khi nhấn Làm mới
                    form.addEventListener('reset', function () {
                        hideResult();
                    });

                    // Ẩn kết quả cũ khi người dùng thay đổi dữ liệu
                    form.addEventListener('input', function () {
                        hideResult();
                    });

                    form.addEventListener('change', function () {
                        hideResult();
                    });
                });
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initSC41);
            } else {
                initSC41();
            }
        })();
    </script>
</div>
