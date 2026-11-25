
<div class="sc119-wrapper">
    <style>
        .sc119-wrapper {
            width: 100%;
            font-size: 14px;
            color: #222;
        }

        .sc119-wrapper * {
            box-sizing: border-box;
        }

        .sc119-wrapper .sc119-form {
            background: #ebf3f4;
            border: 1px solid #eee;
            border-bottom: 3px solid #187681;
            box-shadow: 0 0 20px rgba(0,0,0,.08);
            padding: 12px;
            border-radius: 4px;
        }

        .sc119-wrapper .sc119-form table {
            width: 100%;
            border-collapse: collapse;
            margin: 0;
        }

        .sc119-wrapper .sc119-form td {
            border: 1px solid #fff;
            padding: 10px;
            vertical-align: middle;
        }

        .sc119-wrapper .sc119-heading {
            background: #187681;
            color: #fff;
            font-weight: 600;
            text-align: left;
        }

        .sc119-wrapper input[type="text"],
        .sc119-wrapper select {
            min-height: 36px;
            max-width: 100%;
            padding: 5px 8px;
            border: 1px solid #ccc;
            background: #fff;
            border-radius: 3px;
            outline: none;
        }

        .sc119-wrapper input[type="text"] {
            width: 100%;
        }

        .sc119-wrapper input[type="text"]:focus,
        .sc119-wrapper select:focus {
            border-color: #187681;
        }

        .sc119-wrapper .sc119-date-select {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
        }

        .sc119-wrapper .sc119-date-select select {
            min-width: 75px;
        }

        .sc119-wrapper .sc119-required {
            color: #c00;
        }

        .sc119-wrapper .sc119-btn {
            display: inline-block;
            border: 0;
            border-radius: 4px;
            background: #187681;
            color: #fff !important;
            padding: 11px 22px;
            margin: 8px 0;
            font-size: 14px;
            line-height: 1.3;
            cursor: pointer;
            text-decoration: none !important;
        }

        .sc119-wrapper .sc119-btn:hover {
            background: #125d65;
            color: #fff !important;
        }

        .sc119-wrapper .sc119-result {
            display: none;
            margin-top: 20px;
            padding: 15px;
            background: #ebf3f4;
            border-radius: 4px;
            border-top: 3px solid #187681;
        }

        .sc119-wrapper .sc119-result h3 {
            text-align: center;
            margin: 0 0 15px;
        }

        .sc119-wrapper .sc119-info {
            margin: 8px 0;
            overflow-wrap: anywhere;
        }

        .sc119-wrapper .sc119-table-wrap {
            width: 100%;
            overflow-x: auto;
            margin-top: 15px;
            -webkit-overflow-scrolling: touch;
        }

        .sc119-wrapper .sc119-vaccine-table {
            width: 100%;
            min-width: 560px;
            border-collapse: collapse;
            background: #fff;
            margin: 0;
        }

        .sc119-wrapper .sc119-vaccine-table th,
        .sc119-wrapper .sc119-vaccine-table td {
            border: 1px solid #187681;
            padding: 9px;
            text-align: left;
            vertical-align: top;
        }

        .sc119-wrapper .sc119-vaccine-table th {
            background: #187681;
            color: #fff;
        }

        .sc119-wrapper .sc119-note {
            font-size: 13px;
            font-style: italic;
            margin-top: 15px;
            line-height: 1.6;
        }

        .sc119-wrapper .sc119-error {
            display: none;
            color: #c00;
            margin: 10px 0;
        }

        @media (max-width: 600px) {
            .sc119-wrapper .sc119-form {
                padding: 8px;
            }

            .sc119-wrapper .sc119-form td {
                padding: 8px 6px;
            }

            .sc119-wrapper .sc119-form td:first-child {
                width: 32%;
            }

            .sc119-wrapper .sc119-date-select select {
                flex: 1;
                min-width: 65px;
            }

            .sc119-wrapper .sc119-result {
                padding: 10px;
            }
        }
    </style>

    <div class="sc119-form">
        <form class="sc119-input-form" autocomplete="off">
            <table>
                <tbody>
                    <tr class="sc119-heading">
                        <td colspan="2">Lịch tiêm chủng</td>
                    </tr>

                    <tr>
                        <td>Tên của bé <span class="sc119-required">*</span></td>
                        <td>
                            <input
                                type="text"
                                class="sc119-babyname"
                                maxlength="50"
                                placeholder="Nhập tên của bé"
                            >
                        </td>
                    </tr>

                    <tr>
                        <td>Giới tính <span class="sc119-required">*</span></td>
                        <td>
                            <label>
                                <input type="radio" name="sc119_gender" value="male" checked>
                                Nam
                            </label>
                            &nbsp;&nbsp;
                            <label>
                                <input type="radio" name="sc119_gender" value="female">
                                Nữ
                            </label>
                        </td>
                    </tr>

                    <tr>
                        <td>Ngày sinh <span class="sc119-required">*</span></td>
                        <td>
                            <div class="sc119-date-select">
                                <select class="sc119-day">
                                    <option value="">Ngày</option>
                                </select>

                                <select class="sc119-month">
                                    <option value="">Tháng</option>
                                    @for ($i = 1; $i <= 12; $i++)
                                        <option value="{{ $i }}">{{ $i }}</option>
                                    @endfor
                                </select>

                                <select class="sc119-year">
                                    <option value="">Năm</option>
                                    @for ($i = date('Y'); $i >= date('Y') - 10; $i--)
                                        <option value="{{ $i }}">{{ $i }}</option>
                                    @endfor
                                </select>
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td colspan="2" style="text-align:center;">
                            <span class="sc119-required">* Yêu cầu nhập đầy đủ thông tin</span>
                            <br>
                            <button type="submit" class="sc119-btn">Xác nhận</button>
                        </td>
                    </tr>
                </tbody>
            </table>

            <div class="sc119-error"></div>
        </form>
    </div>

    <div class="sc119-result">
        <h3>Kết quả</h3>

        <div class="sc119-info">
            <strong>Tên em bé:</strong>
            <strong class="sc119-result-name"></strong>
        </div>

        <div class="sc119-info">
            <strong>Giới tính:</strong>
            <strong class="sc119-result-gender"></strong>
        </div>

        <div class="sc119-info">
            <strong>Ngày sinh:</strong>
            <strong class="sc119-result-birthday"></strong>
        </div>

        <div class="sc119-table-wrap">
            <table class="sc119-vaccine-table">
                <thead>
                    <tr>
                        <th>Thời gian</th>
                        <th>Loại vắc xin</th>
                        <th>Hạn ngày tiêm dự kiến</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Sơ sinh</td>
                        <td>
                            Tiêm vắc xin Viêm gan B mũi 0<br>
                            Lao (BCG)
                        </td>
                        <td class="sc119-newborn-date">24 giờ sau sinh</td>
                    </tr>

                    <tr>
                        <td>2 tháng</td>
                        <td>
                            Tiêm vắc xin Bạch hầu - Ho gà - Uốn ván - Viêm gan B - Hib mũi 1<br>
                            Uống vắc xin bại liệt lần 1
                        </td>
                        <td class="sc119-due-2"></td>
                    </tr>

                    <tr>
                        <td>3 tháng</td>
                        <td>
                            Tiêm vắc xin Bạch hầu - Ho gà - Uốn ván - Viêm gan B - Hib mũi 2<br>
                            Uống vắc xin bại liệt lần 2
                        </td>
                        <td class="sc119-due-3"></td>
                    </tr>

                    <tr>
                        <td>4 tháng</td>
                        <td>
                            Tiêm vắc xin Bạch hầu - Ho gà - Uốn ván - Viêm gan B - Hib mũi 3<br>
                            Uống vắc xin bại liệt lần 3
                        </td>
                        <td class="sc119-due-4"></td>
                    </tr>

                    <tr>
                        <td>5 tháng</td>
                        <td>Tiêm vắc xin bại liệt đa giá (IPV)</td>
                        <td class="sc119-due-5"></td>
                    </tr>

                    <tr>
                        <td>9 tháng</td>
                        <td>Tiêm vắc xin sởi mũi 1</td>
                        <td class="sc119-due-9"></td>
                    </tr>

                    <tr>
                        <td>18 tháng</td>
                        <td>
                            Tiêm vắc xin bạch hầu - ho gà - uốn ván mũi 4<br>
                            Tiêm vắc xin sởi - rubella
                        </td>
                        <td class="sc119-due-18"></td>
                    </tr>

                    <tr>
                        <td>Từ 12 tháng tuổi</td>
                        <td>
                            Tiêm vắc xin viêm não Nhật Bản mũi 1<br>
                            Tiêm vắc xin viêm não Nhật Bản mũi 2 (1–2 tuần sau mũi 1)<br>
                            Tiêm vắc xin viêm não Nhật Bản mũi 3 (1 năm sau mũi 2)
                        </td>
                        <td>Từ khi trẻ đủ 12 tháng tuổi</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="sc119-note">
            <strong>Lưu ý:</strong>
            Lịch tiêm chủng trên là thông tin tham khảo được giữ theo nội dung lịch gốc.
            Thời điểm tiêm thực tế có thể thay đổi tùy tình trạng sức khỏe, tiền sử tiêm chủng
            và hướng dẫn của cơ sở tiêm chủng. Phụ huynh nên đưa trẻ đến cơ sở y tế để được
            tư vấn lịch tiêm phù hợp.
        </div>
    </div>

    <script>
    (function () {
        var script = document.currentScript;
        var container = script ? script.closest('.sc119-wrapper') : null;

        if (!container) {
            return;
        }

        var form = container.querySelector('.sc119-input-form');
        var daySelect = container.querySelector('.sc119-day');
        var monthSelect = container.querySelector('.sc119-month');
        var yearSelect = container.querySelector('.sc119-year');
        var errorBox = container.querySelector('.sc119-error');
        var resultBox = container.querySelector('.sc119-result');

        if (!form || !daySelect || !monthSelect || !yearSelect) {
            return;
        }

        // Cập nhật danh sách ngày theo tháng và năm
        function updateDays() {
            var month = parseInt(monthSelect.value, 10);
            var year = parseInt(yearSelect.value, 10);
            var previousDay = daySelect.value;

            if (!month || !year) {
                return;
            }

            var maxDay = new Date(year, month, 0).getDate();

            daySelect.innerHTML = '<option value="">Ngày</option>';

            for (var i = 1; i <= maxDay; i++) {
                var option = document.createElement('option');
                option.value = i;
                option.textContent = i;
                daySelect.appendChild(option);
            }

            if (previousDay && parseInt(previousDay, 10) <= maxDay) {
                daySelect.value = previousDay;
            }
        }

        monthSelect.addEventListener('change', updateDays);
        yearSelect.addEventListener('change', updateDays);

        // Cộng tháng, xử lý trường hợp ngày cuối tháng
        function addMonths(date, months) {
            var result = new Date(
                date.getFullYear(),
                date.getMonth() + months,
                1
            );

            var lastDay = new Date(
                result.getFullYear(),
                result.getMonth() + 1,
                0
            ).getDate();

            result.setDate(Math.min(date.getDate(), lastDay));

            return result;
        }

        function formatDate(date) {
            var day = ('0' + date.getDate()).slice(-2);
            var month = ('0' + (date.getMonth() + 1)).slice(-2);
            var year = date.getFullYear();

            return day + '/' + month + '/' + year;
        }

        function showError(message) {
            errorBox.textContent = message;
            errorBox.style.display = 'block';
            resultBox.style.display = 'none';
        }

        function hideError() {
            errorBox.textContent = '';
            errorBox.style.display = 'none';
        }

        // Xử lý xác nhận
        form.addEventListener('submit', function (event) {
            event.preventDefault();

            hideError();
            resultBox.style.display = 'none';

            var babyNameInput = container.querySelector('.sc119-babyname');
            var babyName = babyNameInput.value.trim();

            var genderInput = form.querySelector(
                'input[name="sc119_gender"]:checked'
            );

            var day = parseInt(daySelect.value, 10);
            var month = parseInt(monthSelect.value, 10);
            var year = parseInt(yearSelect.value, 10);

            // Kiểm tra tên
            if (!babyName) {
                showError('Bạn chưa nhập tên của bé!');
                babyNameInput.focus();
                return;
            }

            if (babyName.length > 50) {
                showError('Tên bé không được vượt quá 50 ký tự!');
                babyNameInput.focus();
                return;
            }

            // Kiểm tra giới tính
            if (!genderInput) {
                showError('Bạn chưa chọn giới tính!');
                return;
            }

            // Kiểm tra ngày sinh
            if (!day || !month || !year) {
                showError('Vui lòng chọn đầy đủ ngày, tháng và năm sinh!');
                return;
            }

            var birthDate = new Date(year, month - 1, day);

            if (
                birthDate.getFullYear() !== year ||
                birthDate.getMonth() !== month - 1 ||
                birthDate.getDate() !== day
            ) {
                showError('Ngày sinh không hợp lệ!');
                return;
            }

            var today = new Date();
            today.setHours(23, 59, 59, 999);

            if (birthDate > today) {
                showError('Ngày sinh không được lớn hơn ngày hiện tại!');
                return;
            }

            // Hiển thị thông tin em bé
            container.querySelector('.sc119-result-name').textContent = babyName;

            container.querySelector('.sc119-result-gender').textContent =
                genderInput.value === 'male' ? 'Nam' : 'Nữ';

            container.querySelector('.sc119-result-birthday').textContent =
                'Ngày ' + day + ', tháng ' + month + ', năm ' + year;

            // Tính ngày tiêm dự kiến
            var vaccineMonths = [2, 3, 4, 5, 9, 18];

            vaccineMonths.forEach(function (months) {
                var dueDate = addMonths(birthDate, months);

                container.querySelector(
                    '.sc119-due-' + months
                ).textContent = formatDate(dueDate);
            });

            // Mốc sơ sinh: giữ nội dung 24 giờ sau sinh như lịch gốc
            container.querySelector('.sc119-newborn-date').textContent =
                '24 giờ sau sinh';

            // Đổi màu giao diện theo giới tính
            var formBox = container.querySelector('.sc119-form');

            if (genderInput.value === 'female') {
                formBox.style.background = '#fff0f5';
                formBox.style.borderBottomColor = '#d66b91';

                resultBox.style.background = '#fff0f5';
                resultBox.style.borderTopColor = '#d66b91';
            } else {
                formBox.style.background = '#ebf3f4';
                formBox.style.borderBottomColor = '#187681';

                resultBox.style.background = '#ebf3f4';
                resultBox.style.borderTopColor = '#187681';
            }

            resultBox.style.display = 'block';
        });

        // Ẩn kết quả cũ khi thay đổi thông tin
        form.addEventListener('input', function () {
            resultBox.style.display = 'none';
            hideError();
        });

        form.addEventListener('change', function () {
            resultBox.style.display = 'none';
            hideError();
        });

    })();
    </script>
</div>
