
<div class="sc47-wrapper">
    <style>
        .sc47-wrapper table {
            border-collapse: collapse;
            width: 100%;
        }

        .sc47-wrapper table td,
        .sc47-wrapper table th {
            border: 1px solid #ddd;
            padding: 8px;
        }

        .sc47-wrapper table tr td:first-child,
        .sc47-wrapper table tr th:first-child {
            width: 1px;
            text-align: left;
            white-space: nowrap;
        }

        .sc47-wrapper table th {
            background-color: #187681;
            color: #fff;
        }

        .sc47-wrapper table td {
            background-color: #ebf3f4;
        }

        .sc47-wrapper input[type="radio"] {
            margin-left: 20px;
            margin-right: 5px;
        }

        .sc47-wrapper .mandatory-star {
            color: #ff0000;
        }

        .sc47-wrapper input[type="number"],
        .sc47-wrapper input[type="date"] {
            max-width: 170px;
            width: 100%;
        }

        .sc47-wrapper .sc47-age,
        .sc47-wrapper .sc47-count {
            max-width: 100px !important;
            margin-right: 15px;
        }

        .sc47-wrapper .sc47-result {
            display: none;
            margin-top: 15px;
            padding: 12px;
            background: #ebf3f4;
            border: 1px solid #187681;
            border-radius: 4px;
        }

        .sc47-wrapper .sc47-actions {
            text-align: center;
        }

        .sc47-wrapper .sc47-reset {
            margin-left: 6px;
        }

        @media (max-width: 575px) {
            .sc47-wrapper table td,
            .sc47-wrapper table th {
                padding: 7px 5px;
            }

            .sc47-wrapper table tr td:first-child {
                white-space: normal;
            }

            .sc47-wrapper input[type="radio"] {
                margin-left: 8px;
            }
        }
    </style>

    <div class="wpt_test fill_form">
        <div class="content">
            <div class="calculator-table-form blue">
                <form class="sc47-form" novalidate>
                    <table>
                        <thead>
                            <tr>
                                <th colspan="2">Nhập các chỉ số</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <td>
                                    <label>
                                        Tuổi <span class="mandatory-star">*</span>
                                    </label>
                                </td>
                                <td>
                                    <input type="number"
                                           max="200"
                                           min="0"
                                           name="age"
                                           required
                                           class="form-control form-control-sm sc47-age">
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    <label>
                                        Giới tính <span class="mandatory-star">*</span>
                                    </label>
                                </td>
                                <td>
                                    <input type="radio"
                                           value="0"
                                           name="sc47_sex"
                                           required>
                                    <label>Nam</label>

                                    <input type="radio"
                                           value="1"
                                           name="sc47_sex">
                                    <label>Nữ</label>
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    <label>
                                        Ngày bắt đầu hút
                                        <span class="mandatory-star">*</span>
                                        <br>(gần đúng)
                                    </label>
                                </td>
                                <td>
                                    <input type="date"
                                           name="date_start"
                                           required
                                           class="form-control form-control-sm">
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    <label>
                                        Bạn đã bỏ thuốc chưa
                                        <span class="mandatory-star">*</span>
                                    </label>
                                </td>
                                <td>
                                    <input type="radio"
                                           value="false"
                                           name="sc47_quit_smoking"
                                           required>
                                    <label>Chưa</label>

                                    <input type="radio"
                                           value="true"
                                           name="sc47_quit_smoking">
                                    <label>Đã bỏ</label>
                                </td>
                            </tr>

                            <tr class="sc47-date-to-row" style="display:none;">
                                <td>
                                    <label>
                                        Ngày bỏ thuốc
                                        <span class="mandatory-star">*</span>
                                        <br>(gần đúng)
                                    </label>
                                </td>
                                <td>
                                    <input type="date"
                                           name="date_to"
                                           disabled
                                           class="form-control form-control-sm">
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    <label>
                                        Số điếu hút mỗi ngày
                                        <span class="mandatory-star">*</span>
                                    </label>
                                </td>
                                <td>
                                    <input type="number"
                                           min="1"
                                           max="200"
                                           name="count"
                                           required
                                           class="form-control form-control-sm sc47-count">
                                </td>
                            </tr>
                        </tbody>

                        <tfoot>
                            <tr>
                                <td colspan="2" class="sc47-actions">
                                    <button type="submit" class="btn btn-primary btn-sm">
                                        Tính toán
                                    </button>

                                    <button type="reset" class="btn btn-secondary btn-sm sc47-reset">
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

    <div class="sc47-result">
        <span>
            <b>Kết quả: </b>
            <i class="sc47-result-text"></i>
        </span>
    </div>

    <script>
        (function () {
            function initSC47() {
                var calculators = document.querySelectorAll('.sc47-wrapper');

                Array.prototype.forEach.call(calculators, function (calculator) {

                    // Tránh khởi tạo sự kiện nhiều lần
                    if (calculator.getAttribute('data-sc47-initialized') === '1') {
                        return;
                    }

                    var form = calculator.querySelector('.sc47-form');

                    if (!form) {
                        return;
                    }

                    var dateToInput = form.querySelector('[name="date_to"]');
                    var dateToRow = calculator.querySelector('.sc47-date-to-row');
                    var resultBox = calculator.querySelector('.sc47-result');
                    var resultText = calculator.querySelector('.sc47-result-text');

                    if (!dateToInput || !dateToRow || !resultBox || !resultText) {
                        return;
                    }

                    calculator.setAttribute('data-sc47-initialized', '1');

                    // Ẩn kết quả
                    function hideResult() {
                        resultBox.style.display = 'none';
                        resultText.textContent = '';
                    }

                    // Hiển thị hoặc ẩn ngày bỏ thuốc
                    function updateQuitDate() {
                        var quitInput = form.querySelector(
                            '[name="sc47_quit_smoking"]:checked'
                        );

                        if (quitInput && quitInput.value === 'true') {
                            dateToRow.style.display = '';
                            dateToInput.disabled = false;
                            dateToInput.required = true;
                        } else {
                            dateToRow.style.display = 'none';
                            dateToInput.disabled = true;
                            dateToInput.required = false;
                            dateToInput.value = '';
                        }
                    }

                    // Chuyển chuỗi ngày thành Date theo giờ địa phương
                    function parseLocalDate(value) {
                        if (!value) {
                            return null;
                        }

                        var parts = value.split('-');

                        if (parts.length !== 3) {
                            return null;
                        }

                        var year = parseInt(parts[0], 10);
                        var month = parseInt(parts[1], 10) - 1;
                        var day = parseInt(parts[2], 10);

                        var date = new Date(year, month, day);

                        if (
                            date.getFullYear() !== year ||
                            date.getMonth() !== month ||
                            date.getDate() !== day
                        ) {
                            return null;
                        }

                        return date;
                    }

                    // Lấy ngày hiện tại, bỏ phần giờ
                    function getToday() {
                        var today = new Date();

                        return new Date(
                            today.getFullYear(),
                            today.getMonth(),
                            today.getDate()
                        );
                    }

                    // Xử lý thay đổi dữ liệu
                    form.addEventListener('change', function (event) {
                        if (event.target.name === 'sc47_quit_smoking') {
                            updateQuitDate();
                        }

                        hideResult();
                    });

                    form.addEventListener('input', function () {
                        hideResult();
                    });

                    // Xử lý tính toán
                    form.addEventListener('submit', function (event) {
                        event.preventDefault();

                        var ageInput = form.querySelector('[name="age"]');
                        var countInput = form.querySelector('[name="count"]');
                        var dateStartInput = form.querySelector('[name="date_start"]');

                        var genderInput = form.querySelector(
                            '[name="sc47_sex"]:checked'
                        );

                        var quitInput = form.querySelector(
                            '[name="sc47_quit_smoking"]:checked'
                        );

                        var age = parseInt(ageInput.value, 10);
                        var count = parseFloat(countInput.value);

                        var dateStartValue = dateStartInput.value;
                        var quitSmoking = quitInput ? quitInput.value : '';

                        // Đọc ngày bỏ thuốc từ input
                        var dateToValue = dateToInput.value;

                        // Kiểm tra thông tin bắt buộc
                        if (
                            !Number.isFinite(age) ||
                            !Number.isFinite(count) ||
                            !dateStartValue ||
                            !quitSmoking ||
                            !genderInput
                        ) {
                            hideResult();
                            alert('Vui lòng nhập đầy đủ thông tin.');
                            return;
                        }

                        // Kiểm tra tuổi và số điếu hút
                        if (
                            age < 0 ||
                            age > 200 ||
                            count < 1 ||
                            count > 200
                        ) {
                            hideResult();
                            alert('Vui lòng kiểm tra lại tuổi và số điếu hút mỗi ngày.');
                            return;
                        }

                        var dateStart = parseLocalDate(dateStartValue);
                        var today = getToday();
                        var endDate;

                        // Nếu đã bỏ thuốc thì lấy ngày bỏ thuốc
                        if (quitSmoking === 'true') {

                            if (!dateToValue) {
                                hideResult();
                                alert('Vui lòng nhập ngày bỏ thuốc.');
                                return;
                            }

                            endDate = parseLocalDate(dateToValue);

                        } else {
                            // Nếu chưa bỏ thuốc thì tính đến ngày hiện tại
                            endDate = today;
                        }

                        // Kiểm tra ngày bắt đầu hút
                        if (!dateStart || dateStart > today) {
                            hideResult();
                            alert('Ngày bắt đầu hút không hợp lệ.');
                            return;
                        }

                        // Kiểm tra ngày kết thúc
                        if (
                            !endDate ||
                            endDate < dateStart ||
                            endDate > today
                        ) {
                            hideResult();
                            alert('Ngày bỏ thuốc phải nằm sau ngày bắt đầu hút và không vượt quá ngày hiện tại.');
                            return;
                        }

                        // Tính số ngày hút thuốc
                        var days = Math.round(
                            (endDate.getTime() - dateStart.getTime()) / 86400000
                        );

                        if (days < 0) {
                            hideResult();
                            alert('Khoảng thời gian hút thuốc không hợp lệ.');
                            return;
                        }

                        // Công thức gốc:
                        // Số ngày mất = Số ngày hút * Số điếu/ngày * 11 / (60 * 24)
                        var badDay = Math.round(
                            days * count * 11 / (60 * 24)
                        );

                        // Hiển thị kết quả
                        resultText.textContent =
                            'Bạn mất khoảng ' +
                            badDay.toLocaleString('vi-VN') +
                            ' ngày trong cuộc đời do hút thuốc.';

                        resultBox.style.display = 'block';
                    });

                    // Xử lý nút làm mới
                    form.addEventListener('reset', function () {
                        setTimeout(function () {
                            updateQuitDate();
                            hideResult();
                        }, 0);
                    });

                    // Khởi tạo trạng thái ban đầu
                    updateQuitDate();
                });
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initSC47);
            } else {
                initSC47();
            }
        })();
    </script>
</div>
