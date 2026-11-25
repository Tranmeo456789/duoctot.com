
<div class="sc57-wrapper">
    <style>
        .sc57-wrapper table {
            border-collapse: collapse;
            width: 100%;
        }

        .sc57-wrapper table td,
        .sc57-wrapper table th {
            border: 1px solid #ddd;
            padding: 8px;
        }

        .sc57-wrapper table tr td:first-child,
        .sc57-wrapper table tr th:first-child {
            text-align: left;
        }

        .sc57-wrapper table tr td:last-child {
            text-align: left;
            min-width: 150px;
        }

        .sc57-wrapper table th {
            background-color: #187681;
            color: #fff;
        }

        .sc57-wrapper table td {
            background-color: #ebf3f4;
            text-align: left;
        }

        .sc57-wrapper input[type="radio"],
        .sc57-wrapper input[type="checkbox"] {
            margin: 5px 5px 10px;
            display: inline !important;
        }

        .sc57-wrapper .mandatory-star {
            color: #ff0000;
        }

        .sc57-wrapper .result-container {
            display: none;
            margin-top: 15px;
            padding: 12px;
            background: #ebf3f4;
            border-left: 4px solid #187681;
        }

        .sc57-wrapper .result-container b {
            color: #187681;
        }

        .sc57-wrapper button[type="submit"] {
            cursor: pointer;
        }

        .sc57-wrapper input:disabled {
            cursor: not-allowed;
        }

        @media (max-width: 576px) {
            .sc57-wrapper table td,
            .sc57-wrapper table th {
                padding: 6px;
                font-size: 13px;
            }

            .sc57-wrapper table tr td:last-child {
                min-width: 120px;
            }
        }
    </style>

    <div class="content">
        <div class="calculator-table-form blue">
            <form class="sc57-form">
                <table>
                    <thead>
                        <tr>
                            <th colspan="2">Nhập các thông tin chi tiết</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>
                                <label>Giới tính <span class="mandatory-star">*</span></label>
                            </td>
                            <td>
                                <span>
                                    <input type="radio" value="0" required name="sc57_sex">
                                    <label>Nam</label>

                                    <input type="radio" value="1" name="sc57_sex">
                                    <label>Nữ</label>
                                </span>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <label>Tuổi <span class="mandatory-star">*</span></label>
                            </td>
                            <td>
                                <select name="age" class="form-control form-control-sm"
                                        required style="max-width: 200px; margin-right: 15px;">
                                    <option value="" selected disabled>--Hãy chọn--</option>
                                    <option value="60">Dưới 65</option>
                                    <option value="65">65</option>
                                    <option value="70">70</option>
                                    <option value="75">75</option>
                                    <option value="80">80</option>
                                    <option value="85">85</option>
                                </select>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <label>
                                    Tiền sử sa sút trí tuệ trong gia đình
                                    <span class="mandatory-star">*</span>
                                </label>
                            </td>
                            <td>
                                <div>
                                    <input type="checkbox" class="sc57-history no"
                                           name="history[]" value="0">
                                    <label>Không có</label>
                                </div>
                                <div>
                                    <input type="checkbox" class="sc57-history yes"
                                           name="history[]" value="1">
                                    <label>Bố</label>
                                </div>
                                <div>
                                    <input type="checkbox" class="sc57-history yes"
                                           name="history[]" value="1">
                                    <label>Mẹ</label>
                                </div>
                                <div>
                                    <input type="checkbox" class="sc57-history yes"
                                           name="history[]" value="1">
                                    <label>Anh</label>
                                </div>
                                <div>
                                    <input type="checkbox" class="sc57-history yes"
                                           name="history[]" value="1">
                                    <label>Chị</label>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <label>
                                    Nguy cơ bệnh mạch máu
                                    <span class="mandatory-star">*</span>
                                </label>
                            </td>
                            <td>
                                <div>
                                    <input type="checkbox" class="sc57-blood-risk no"
                                           name="blood_risk[]" value="0">
                                    <label>Không có</label>
                                </div>
                                <div>
                                    <input type="checkbox" class="sc57-blood-risk yes"
                                           name="blood_risk[]" value="1">
                                    <label>Bệnh huyết áp</label>
                                </div>
                                <div>
                                    <input type="checkbox" class="sc57-blood-risk yes"
                                           name="blood_risk[]" value="1">
                                    <label>Đái tháo đường</label>
                                </div>
                                <div>
                                    <input type="checkbox" class="sc57-blood-risk yes"
                                           name="blood_risk[]" value="1">
                                    <label>Bệnh tim</label>
                                </div>
                                <div>
                                    <input type="checkbox" class="sc57-blood-risk yes"
                                           name="blood_risk[]" value="1">
                                    <label>Cholesterol</label>
                                </div>
                                <div>
                                    <input type="checkbox" class="sc57-blood-risk yes"
                                           name="blood_risk[]" value="1">
                                    <label>Hút thuốc</label>
                                </div>
                                <div>
                                    <input type="checkbox" class="sc57-blood-risk yes"
                                           name="blood_risk[]" value="1">
                                    <label>Đột quỵ não</label>
                                </div>
                                <div>
                                    <input type="checkbox" class="sc57-blood-risk yes"
                                           name="blood_risk[]" value="1">
                                    <label>Béo phì</label>
                                </div>
                            </td>
                        </tr>
                    </tbody>

                    <tfoot>
                        <tr>
                            <td colspan="2" style="text-align: center;">
                                <button type="submit" class="btn btn-primary btn-sm">
                                    Kiểm tra
                                </button>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </form>
        </div>
    </div>

    <div class="result-container">
        <span>
            <b>Kết quả: </b>
            <i class="result-text"></i>
        </span>
    </div>

    <script>
    (function () {
        var scripts = document.currentScript;
        var container = scripts ? scripts.closest('.sc57-wrapper') : null;

        if (!container) {
            return;
        }

        var form = container.querySelector('.sc57-form');
        var resultContainer = container.querySelector('.result-container');
        var resultText = container.querySelector('.result-text');

        if (!form) {
            return;
        }

        function updateCheckboxGroup(selector) {
            var group = container.querySelectorAll(selector);
            var noneCheckbox = null;
            var yesCheckboxes = [];

            group.forEach(function (checkbox) {
                if (checkbox.classList.contains('no')) {
                    noneCheckbox = checkbox;
                }

                if (checkbox.classList.contains('yes')) {
                    yesCheckboxes.push(checkbox);
                }
            });

            if (!noneCheckbox) {
                return;
            }

            noneCheckbox.addEventListener('change', function () {
                if (this.checked) {
                    yesCheckboxes.forEach(function (checkbox) {
                        checkbox.checked = false;
                        checkbox.disabled = true;
                    });
                } else {
                    yesCheckboxes.forEach(function (checkbox) {
                        checkbox.disabled = false;
                    });
                }
            });

            yesCheckboxes.forEach(function (checkbox) {
                checkbox.addEventListener('change', function () {
                    if (this.checked) {
                        noneCheckbox.checked = false;

                        yesCheckboxes.forEach(function (item) {
                            item.disabled = false;
                        });
                    }
                });
            });
        }

        updateCheckboxGroup('.sc57-blood-risk');
        updateCheckboxGroup('.sc57-history');

        form.addEventListener('submit', function (event) {
            event.preventDefault();

            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            var ageSelect = form.querySelector('[name="age"]');
            var age = parseInt(ageSelect.value, 10);

            var historySelected = form.querySelectorAll(
                '.sc57-history:checked'
            ).length;

            var bloodRiskSelected = form.querySelectorAll(
                '.sc57-blood-risk:checked'
            ).length;

            if (historySelected === 0 || bloodRiskSelected === 0) {
                alert('Vui lòng chọn thông tin cho cả hai nhóm nguy cơ.');
                return;
            }

            var yesCount = container.querySelectorAll('.yes:checked').length;
            var highRisk = false;

            if (age >= 80) {
                highRisk = true;
            } else if (age === 75 && yesCount > 0) {
                highRisk = true;
            } else if (age === 70 && yesCount > 2) {
                highRisk = true;
            } else if (age === 65 && yesCount > 3) {
                highRisk = true;
            } else if (age === 60 && yesCount > 4) {
                highRisk = true;
            }

            var result = highRisk
                ? 'Bạn có nguy cơ cao mắc sa sút trí tuệ'
                : 'Bạn có nguy cơ thấp mắc sa sút trí tuệ';

            resultText.textContent = result;
            resultContainer.style.display = 'block';
        });

        form.addEventListener('change', function () {
            resultContainer.style.display = 'none';
        });
    })();
    </script>
</div>
