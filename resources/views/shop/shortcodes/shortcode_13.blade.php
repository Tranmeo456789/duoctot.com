
<div class="sc13-wrapper">
    <style>
        .sc13-wrapper {
            width: 100%;
            max-width: 900px;
            margin: 20px auto;
            color: #333;
            font-size: 14px;
            line-height: 1.6;
        }

        .sc13-wrapper *,
        .sc13-wrapper *:before,
        .sc13-wrapper *:after {
            box-sizing: border-box;
        }

        .sc13-wrapper .sc13-card {
            margin-bottom: 18px;
            overflow: hidden;
            border: 1px solid #dce5ed;
            border-radius: 8px;
            background: #fff;
            box-shadow: 0 2px 8px rgba(0,0,0,.04);
        }

        .sc13-wrapper .sc13-heading {
            padding: 13px 16px;
            background: #1677b8;
            color: #fff;
            font-size: 16px;
            font-weight: 600;
        }

        .sc13-wrapper .sc13-body {
            padding: 16px;
        }

        .sc13-wrapper .sc13-table {
            width: 100%;
            margin: 0;
            border-collapse: collapse;
            border-spacing: 0;
        }

        .sc13-wrapper .sc13-table td,
        .sc13-wrapper .sc13-table th {
            padding: 11px 10px;
            border-bottom: 1px solid #e8edf2;
            text-align: left;
            vertical-align: middle;
        }

        .sc13-wrapper .sc13-table th {
            background: #edf5fb;
            color: #244b66;
            font-weight: 600;
        }

        .sc13-wrapper .sc13-label {
            width: 125px;
            font-weight: 600;
        }

        .sc13-wrapper .sc13-select {
            height: 40px;
            padding: 6px 9px;
            border: 1px solid #ccd5df;
            border-radius: 5px;
            background: #fff;
            color: #333;
            font-size: 14px;
            outline: none;
        }

        .sc13-wrapper .sc13-select:focus {
            border-color: #1677b8;
            box-shadow: 0 0 0 2px rgba(22,119,184,.12);
        }

        .sc13-wrapper .sc13-birthday {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
        }

        .sc13-wrapper .sc13-month {
            width: 115px;
        }

        .sc13-wrapper .sc13-day {
            width: 65px;
        }

        .sc13-wrapper .sc13-year {
            width: 85px;
        }

        .sc13-wrapper .sc13-btn {
            display: inline-block;
            padding: 10px 24px;
            border: 0;
            border-radius: 5px;
            background: #1677b8;
            color: #fff;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
        }

        .sc13-wrapper .sc13-btn:hover {
            background: #105f95;
        }

        .sc13-wrapper .sc13-btn:disabled {
            opacity: .6;
            cursor: not-allowed;
        }

        .sc13-wrapper .sc13-error {
            display: none;
            margin-top: 12px;
            padding: 10px 12px;
            border: 1px solid #f1cccc;
            border-radius: 5px;
            background: #fff0f0;
            color: #b42318;
        }

        .sc13-wrapper .sc13-result {
            display: none;
        }

        .sc13-wrapper .sc13-result-table {
            border: 1px solid #d9e5ef;
            border-radius: 5px;
            overflow: hidden;
        }

        .sc13-wrapper .sc13-result-table td {
            padding: 13px 12px;
        }

        .sc13-wrapper .sc13-result-table td:first-child {
            width: 38%;
            font-weight: 600;
        }

        .sc13-wrapper .sc13-timer {
            width: 100%;
            max-width: 240px;
            height: 43px;
            padding: 8px 12px;
            border: 1px solid #ccd5df;
            border-radius: 5px;
            background: #f5f8fa;
            color: #1677b8;
            font-size: 19px;
            font-weight: 700;
        }

        .sc13-wrapper .sc13-range {
            color: #e53935;
            font-size: 17px;
            font-weight: 700;
        }

        .sc13-wrapper .sc13-unit {
            color: #555;
        }

        .sc13-wrapper .sc13-note {
            margin-top: 14px;
            padding: 11px 13px;
            border-left: 4px solid #e5a000;
            border-radius: 4px;
            background: #fff8e6;
            color: #72530b;
            font-size: 13px;
        }

        @media(max-width: 600px) {
            .sc13-wrapper .sc13-body {
                padding: 12px;
            }

            .sc13-wrapper .sc13-table td,
            .sc13-wrapper .sc13-table th {
                padding: 9px 7px;
            }

            .sc13-wrapper .sc13-label {
                width: 95px;
            }

            .sc13-wrapper .sc13-month {
                width: 105px;
            }

            .sc13-wrapper .sc13-day {
                width: 58px;
            }

            .sc13-wrapper .sc13-year {
                width: 75px;
            }

            .sc13-wrapper .sc13-btn {
                width: 100%;
            }

            .sc13-wrapper .sc13-result-table td:first-child {
                width: 36%;
            }

            .sc13-wrapper .sc13-timer {
                max-width: 100%;
            }
        }
    </style>

    <div class="sc13-card">
        <div class="sc13-heading">
            Máy tính tần số hô hấp và tổng số nhịp thở
        </div>

        <div class="sc13-body">
            <p>
                Chọn ngày sinh để ước tính tổng số nhịp thở từ khi sinh ra
                và xem tần số hô hấp trung bình theo độ tuổi.
            </p>

            <form class="sc13-form" autocomplete="off">
                <table class="sc13-table">
                    <tbody>
                        <tr>
                            <td class="sc13-label">
                                Ngày sinh
                            </td>

                            <td>
                                <div class="sc13-birthday">
                                    <select class="sc13-select sc13-month">
                                        @for ($i = 1; $i <= 12; $i++)
                                            <option value="{{ $i }}" {{ $i == 1 ? 'selected' : '' }}>
                                                Tháng {{ $i }}
                                            </option>
                                        @endfor
                                    </select>

                                    <select class="sc13-select sc13-day">
                                        @for ($i = 1; $i <= 31; $i++)
                                            <option value="{{ $i }}" {{ $i == 1 ? 'selected' : '' }}>
                                                {{ $i }}
                                            </option>
                                        @endfor
                                    </select>

                                    <select class="sc13-select sc13-year">
                                        @for ($i = date('Y') - 60; $i <= date('Y'); $i++)
                                            <option value="{{ $i }}" {{ $i == date('Y') ? 'selected' : '' }}>
                                                {{ $i }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <div class="sc13-error" role="alert" aria-live="polite"></div>

                <div style="margin-top:15px;">
                    <button type="submit" class="sc13-btn">
                        Tính toán
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="sc13-card sc13-result" aria-live="polite">
        <div class="sc13-heading">
            Kết quả tính toán
        </div>

        <div class="sc13-body">
            <table class="sc13-table sc13-result-table">
                <tbody>
                    <tr>
                        <td>Đếm hơi thở</td>
                        <td>
                            <input type="text"
                                   class="sc13-timer"
                                   readonly>
                        </td>
                    </tr>

                    <tr>
                        <td>Tốc độ hô hấp</td>
                        <td>
                            <span class="sc13-range">8-16</span>
                            <span class="sc13-unit">hơi thở mỗi phút</span>
                        </td>
                    </tr>
                </tbody>
            </table>

            <div class="sc13-note">
                <strong>Lưu ý:</strong>
                Tổng số nhịp thở là con số ước tính dựa trên tần số hô hấp
                trung bình của từng nhóm tuổi, không phải số nhịp thở thực tế
                đã được đo.
            </div>
        </div>
    </div>

    <script>
    (function() {
        'use strict';

        function initSC13(wrapper) {
            if (!wrapper || wrapper.getAttribute('data-initialized') === '1') {
                return;
            }

            wrapper.setAttribute('data-initialized', '1');

            var form = wrapper.querySelector('.sc13-form');
            var monthSelect = wrapper.querySelector('.sc13-month');
            var daySelect = wrapper.querySelector('.sc13-day');
            var yearSelect = wrapper.querySelector('.sc13-year');

            var error = wrapper.querySelector('.sc13-error');
            var result = wrapper.querySelector('.sc13-result');
            var timerInput = wrapper.querySelector('.sc13-timer');
            var rangeElement = wrapper.querySelector('.sc13-range');

            if (!form || !monthSelect || !daySelect || !yearSelect ||
                !error || !result || !timerInput || !rangeElement) {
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

                var month = parseInt(monthSelect.value, 10);
                var day = parseInt(daySelect.value, 10);
                var year = parseInt(yearSelect.value, 10);

                var birthDate = new Date(year, month - 1, day);
                var today = new Date();

                // Kiểm tra ngày sinh hợp lệ
                if (
                    birthDate.getFullYear() !== year ||
                    birthDate.getMonth() !== month - 1 ||
                    birthDate.getDate() !== day ||
                    birthDate.getTime() > today.getTime()
                ) {
                    showError('Vui lòng chọn ngày sinh hợp lệ.');
                    return;
                }

                // Tính tuổi theo tháng
                var ageMonths = (today.getFullYear() - year) * 12
                    + (today.getMonth() - (month - 1));

                if (today.getDate() < day) {
                    ageMonths--;
                }

                // Tính số ngày thực tế từ ngày sinh
                var timeDifference = today.getTime() - birthDate.getTime();

                var ageInMonths = timeDifference / 1000 / 60 / 60 / 24 / 30;

                var range = '';
                var average = 0;

                // Giữ nguyên các mức tần số hô hấp ban đầu
                if (ageInMonths < 3) {
                    range = '34-57';
                    average = (34 + 57) / 2;

                } else if (ageInMonths < 6) {
                    range = '33-55';
                    average = (33 + 55) / 2;

                } else if (ageInMonths < 9) {
                    range = '31-52';
                    average = (31 + 52) / 2;

                } else if (ageInMonths < 12) {
                    range = '30-50';
                    average = (30 + 50) / 2;

                } else if (ageInMonths < 18) {
                    range = '28-46';
                    average = (28 + 46) / 2;

                } else if (ageInMonths < 24) {
                    range = '25-40';
                    average = (25 + 40) / 2;

                } else if (ageInMonths < 36) {
                    range = '22-34';
                    average = (22 + 34) / 2;

                } else if (ageInMonths < 48) {
                    range = '21-29';
                    average = (21 + 29) / 2;

                } else if (ageInMonths < 72) {
                    range = '20-27';
                    average = (20 + 27) / 2;

                } else if (ageInMonths < 96) {
                    range = '18-24';
                    average = (18 + 24) / 2;

                } else if (ageMonths < 12 * 12) {
                    range = '16-22';
                    average = (16 + 22) / 2;

                } else if (ageMonths < 15 * 12) {
                    range = '15-21';
                    average = (15 + 21) / 2;

                } else if (ageMonths < 18 * 12) {
                    range = '13-19';
                    average = (13 + 19) / 2;

                } else {
                    range = '8-16';
                    average = (8 + 16) / 2;
                }

                // Thời gian đếm hơi thở theo mức trung bình
                var timer = Math.round(
                    timeDifference / 1000 / 60 * average
                );

                // Hiển thị kết quả
                rangeElement.textContent = range;
                timerInput.value = timer.toLocaleString('en-US');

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

            // Chặn tải lại trang khi submit
            form.addEventListener('submit', function(event) {
                event.preventDefault();
                event.stopPropagation();
                calculate();
            });

            // Khi thay đổi ngày sinh, ẩn kết quả cũ
            form.addEventListener('change', function() {
                clearError();
                result.style.display = 'none';
            });

        }

        function startSC13() {
            var wrappers = document.querySelectorAll('.sc13-wrapper');

            for (var i = 0; i < wrappers.length; i++) {
                initSC13(wrappers[i]);
            }
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', startSC13);
        } else {
            startSC13();
        }

    })();
    </script>
</div>
