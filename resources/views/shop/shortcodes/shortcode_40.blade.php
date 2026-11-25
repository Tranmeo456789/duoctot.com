
<div class="sc40-wrapper">
    <style>
        .sc40-wrapper table {
            border-collapse: collapse;
            width: 100%;
        }

        .sc40-wrapper table td,
        .sc40-wrapper table th {
            border: 1px solid #ddd;
            padding: 8px;
        }

        .sc40-wrapper table tr td:first-child {
            width: 1px;
            text-align: right;
            white-space: nowrap;
        }

        .sc40-wrapper table th {
            background-color: #187681;
            color: #fff;
        }

        .sc40-wrapper table td {
            background-color: #ebf3f4;
        }

        .sc40-wrapper input[type="radio"] {
            margin-left: 20px;
            margin-right: 5px;
        }

        .sc40-wrapper input[type="number"] {
            max-width: 100px;
            width: 100%;
            margin-right: 15px;
        }

        .sc40-wrapper .mandatory-star {
            color: #ff0000;
        }

        .sc40-wrapper .sc40-result {
            display: none;
            margin-top: 12px;
        }

        .sc40-wrapper .text-success {
            color: #198754;
            font-weight: bold;
        }

        .sc40-wrapper .text-warning {
            color: #d69e00;
            font-weight: bold;
        }

        .sc40-wrapper .text-danger {
            color: #dc3545;
            font-weight: bold;
        }

        .sc40-wrapper .sc40-actions {
            text-align: center;
        }

        .sc40-wrapper .sc40-reset {
            margin-left: 6px;
        }

        @media (max-width: 575px) {
            .sc40-wrapper table td,
            .sc40-wrapper table th {
                padding: 7px 5px;
            }

            .sc40-wrapper table tr td:first-child {
                white-space: normal;
            }

            .sc40-wrapper input[type="number"] {
                max-width: 110px;
                margin-right: 3px;
            }

            .sc40-wrapper input[type="radio"] {
                margin-left: 8px;
            }
        }
    </style>

    <div class="wpt_test fill_form">
        <div class="content">
            <div class="calculator-table-form blue">
                <form class="sc40-form" novalidate>
                    <table>
                        <thead>
                            <tr>
                                <th colspan="2">Nhập các chỉ số</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <td>
                                    <label>Giới tính <span class="mandatory-star">*</span></label>
                                </td>
                                <td>
                                    <input type="radio"
                                           value="0"
                                           name="sc40_sex"
                                           required>
                                    <label>Nam</label>

                                    <input type="radio"
                                           value="1"
                                           name="sc40_sex">
                                    <label>Nữ</label>
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    <label>Chiều cao <span class="mandatory-star">*</span></label>
                                </td>
                                <td>
                                    <input type="number"
                                           max="250"
                                           min="120"
                                           step="any"
                                           name="height"
                                           required> cm
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    <label>Cân nặng <span class="mandatory-star">*</span></label>
                                </td>
                                <td>
                                    <input type="number"
                                           max="200"
                                           min="30"
                                           step="any"
                                           name="weight"
                                           required> kg
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    <label>Vòng eo <span class="mandatory-star">*</span></label>
                                </td>
                                <td>
                                    <input type="number"
                                           max="200"
                                           min="30"
                                           step="any"
                                           name="waist"
                                           required> cm
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    <label>Vòng hông <span class="mandatory-star">*</span></label>
                                </td>
                                <td>
                                    <input type="number"
                                           max="200"
                                           min="30"
                                           step="any"
                                           name="hips"
                                           required> cm
                                </td>
                            </tr>
                        </tbody>

                        <tfoot>
                            <tr>
                                <td colspan="2" class="sc40-actions">
                                    <button type="submit" class="btn btn-primary btn-sm">
                                        Tính toán (WHR)
                                    </button>

                                    <button type="reset" class="btn btn-secondary btn-sm sc40-reset">
                                        Làm mới
                                    </button>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </form>

                <i>
                    * Công cụ tính này không dùng cho vận động viên thể hình vì có nhiều mô cơ,
                    làm cho kết quả chẩn đoán nhầm là thừa cân, mặc dù họ có rất ít mỡ.
                </i>
            </div>
        </div>
    </div>

    <div class="sc40-result">
        <p>
            <b>Tỷ số WHR: </b>
            <span class="sc40-whr-value"></span>
        </p>

        <p>
            <b>Nguy cơ sức khỏe: </b>
            <span class="sc40-whr-result"></span>
        </p>
    </div>

    <script>
        (function () {
            function initSC40() {
                var scripts = document.querySelectorAll('.sc40-wrapper');

                Array.prototype.forEach.call(scripts, function (calculator) {
                    if (calculator.getAttribute('data-sc40-initialized') === '1') {
                        return;
                    }

                    calculator.setAttribute('data-sc40-initialized', '1');

                    var form = calculator.querySelector('.sc40-form');
                    var resultBox = calculator.querySelector('.sc40-result');
                    var whrValue = calculator.querySelector('.sc40-whr-value');
                    var whrResult = calculator.querySelector('.sc40-whr-result');

                    if (!form) {
                        return;
                    }

                    function hideResult() {
                        resultBox.style.display = 'none';
                        whrValue.textContent = '';
                        whrResult.innerHTML = '';
                    }

                    form.addEventListener('submit', function (event) {
                        event.preventDefault();

                        var genderInput = form.querySelector('[name="sc40_sex"]:checked');

                        var height = parseFloat(form.querySelector('[name="height"]').value);
                        var weight = parseFloat(form.querySelector('[name="weight"]').value);
                        var waist = parseFloat(form.querySelector('[name="waist"]').value);
                        var hips = parseFloat(form.querySelector('[name="hips"]').value);

                        var gender = genderInput ? genderInput.value : undefined;

                        if (
                            gender === undefined ||
                            !Number.isFinite(height) ||
                            !Number.isFinite(weight) ||
                            !Number.isFinite(waist) ||
                            !Number.isFinite(hips) ||
                            height < 120 || height > 250 ||
                            weight < 30 || weight > 200 ||
                            waist < 30 || waist > 200 ||
                            hips < 30 || hips > 200
                        ) {
                            hideResult();
                            alert('Vui lòng nhập đầy đủ các chỉ số hợp lệ.');
                            return;
                        }

                        if (hips <= 0) {
                            hideResult();
                            alert('Vòng hông phải lớn hơn 0.');
                            return;
                        }

                        // Công thức WHR = Vòng eo / Vòng hông
                        var whr = waist / hips;
                        var result = '';

                        if (gender === '0') {
                            if (whr < 0.96) {
                                result = '<span class="text-success">THẤP</span>';
                            } else if (whr <= 1) {
                                result = '<span class="text-warning">TRUNG BÌNH</span>';
                            } else {
                                result = '<span class="text-danger">CAO</span>';
                            }
                        } else {
                            if (whr < 0.81) {
                                result = '<span class="text-success">THẤP</span>';
                            } else if (whr <= 0.85) {
                                result = '<span class="text-warning">TRUNG BÌNH</span>';
                            } else {
                                result = '<span class="text-danger">CAO</span>';
                            }
                        }

                        whrValue.textContent = whr.toFixed(2);
                        whrResult.innerHTML = result;
                        resultBox.style.display = 'block';
                    });

                    form.addEventListener('reset', function () {
                        hideResult();
                    });

                    form.addEventListener('input', function () {
                        hideResult();
                    });

                    form.addEventListener('change', function () {
                        hideResult();
                    });
                });
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initSC40);
            } else {
                initSC40();
            }
        })();
    </script>
</div>
