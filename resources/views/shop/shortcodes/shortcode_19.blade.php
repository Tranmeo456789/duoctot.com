
<div class="sc19-wrapper">
    <style>
        .sc19-wrapper {
            width: 100%;
            max-width: 900px;
            margin: 20px auto;
            color: #333;
            font-size: 14px;
            line-height: 1.6;
        }

        .sc19-wrapper *,
        .sc19-wrapper *:before,
        .sc19-wrapper *:after {
            box-sizing: border-box;
        }

        .sc19-wrapper .calculator-table-form {
            margin-bottom: 18px;
        }

        .sc19-wrapper .calculator-table-form tr:last-child td {
            text-align: left;
        }

        .sc19-wrapper .calculator-table-form table {
            width: 100%;
            background: #ebf3f4;
            border: 1px solid #eee;
            border-bottom: 2px solid #187681;
            border-collapse: collapse;
            box-shadow: 0 0 20px rgba(0,0,0,.1),
                        0 10px 20px rgba(0,0,0,.05);
        }

        .sc19-wrapper .calculator-table-form td {
            border: 1px solid #fff;
            padding: 10px;
            color: #000;
        }

        .sc19-wrapper .calculator-table-form tr.table-head {
            background: #187681;
            color: #fff;
            text-align: left;
        }

        .sc19-wrapper .calculator-table-form tr.table-head td {
            color: #fff;
            font-weight: bold;
        }

        .sc19-wrapper input[type=number] {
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

        .sc19-wrapper input[type=number]:focus {
            border-color: #187681;
        }

        .sc19-wrapper .flat-btn {
            display: inline-block;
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

        .sc19-wrapper .flat-btn:hover {
            opacity: .9;
            color: #fff !important;
        }

        .sc19-wrapper .required {
            color: #c00;
        }

        .sc19-wrapper .calc-result {
            padding-top: 20px;
            display: none;
        }

        .sc19-wrapper .sc19-error {
            display: none;
            margin-top: 12px;
            padding: 10px 12px;
            border: 1px solid #f1cccc;
            border-radius: 5px;
            background: #fff0f0;
            color: #b42318;
        }

        .sc19-wrapper .ketqua1,
        .sc19-wrapper .ketqua2 {
            font-weight: 600;
            color: #187681;
        }

        @media(max-width: 600px) {
            .sc19-wrapper .calculator-table-form td {
                padding: 8px 6px;
            }

            .sc19-wrapper input[type=number] {
                max-width: 100%;
            }

            .sc19-wrapper .flat-btn {
                padding: 9px 15px;
                margin: 5px 3px;
            }
        }
    </style>

    <div class="calculator-table-form blue">
        <form class="sc19-form" autocomplete="off">
            <table cellpadding="0" cellspacing="0">
                <tbody>
                    <tr class="table-head">
                        <td colspan="2">Nhập chi tiết của bạn</td>
                    </tr>

                    <tr>
                        <td align="center">
                            Nồng độ Creatinin huyết tương (PCr)* (mg/dL)
                        </td>
                        <td>
                            <input type="number"
                                   name="giatri1"
                                   placeholder="Nhập số"
                                   min="0.01"
                                   step="any"
                                   required>
                        </td>
                    </tr>

                    <tr>
                        <td align="center">
                            Nồng độ Creatinin nước tiểu (UCr)* (mg/dL)
                        </td>
                        <td>
                            <input type="number"
                                   name="giatri2"
                                   placeholder="Nhập số"
                                   min="0.01"
                                   step="any"
                                   required>
                        </td>
                    </tr>

                    <tr>
                        <td align="center">
                            Thể tích nước tiểu toàn bộ* (mL)
                        </td>
                        <td>
                            <input type="number"
                                   name="giatri3"
                                   placeholder="Nhập số"
                                   min="0.01"
                                   step="any"
                                   required>
                        </td>
                    </tr>

                    <tr>
                        <td align="center">
                            Thời gian thu mẫu nước tiểu* (phút)
                        </td>
                        <td>
                            <input type="number"
                                   name="giatri4"
                                   placeholder="Nhập số"
                                   min="0.01"
                                   step="any"
                                   required>
                        </td>
                    </tr>

                    <tr>
                        <td align="center">Chiều cao* (cm)</td>
                        <td>
                            <input type="number"
                                   name="giatri5"
                                   placeholder="Nhập chiều cao"
                                   min="0.01"
                                   step="any"
                                   required>
                        </td>
                    </tr>

                    <tr>
                        <td align="center">Cân nặng* (kg)</td>
                        <td>
                            <input type="number"
                                   name="giatri6"
                                   placeholder="Nhập cân nặng"
                                   min="0.01"
                                   step="any"
                                   required>
                        </td>
                    </tr>

                    <tr>
                        <td colspan="2">
                            <span class="required">* Yêu cầu</span>

                            <button class="flat-btn" type="submit">
                                Tính toán
                            </button>

                            <button class="flat-btn" type="reset">
                                Nhập lại
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>

            <div class="sc19-error" role="alert" aria-live="polite"></div>
        </form>
    </div>

    <div class="calculator-table-form blue calc-result sc19-result"
         style="padding-top:20px;display:none;">

        <table cellpadding="0" cellspacing="0">
            <tbody>
                <tr class="table-head">
                    <td colspan="2">Kết quả</td>
                </tr>

                <tr>
                    <td align="center">
                        Hệ số thanh thải Creatinin
                    </td>
                    <td class="ketqua1"></td>
                </tr>

                <tr>
                    <td align="center">
                        Hệ số thanh thải Creatinin hiệu chỉnh
                    </td>
                    <td class="ketqua2"></td>
                </tr>
            </tbody>
        </table>
    </div>

    <script>
    (function() {
        'use strict';

        function initSC19(wrapper) {
            if (!wrapper || wrapper.getAttribute('data-initialized') === '1') {
                return;
            }

            wrapper.setAttribute('data-initialized', '1');

            var form = wrapper.querySelector('.sc19-form');
            var result = wrapper.querySelector('.sc19-result');
            var error = wrapper.querySelector('.sc19-error');

            var result1 = wrapper.querySelector('.ketqua1');
            var result2 = wrapper.querySelector('.ketqua2');

            if (!form || !result || !error || !result1 || !result2) {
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

            function formatTienTe(data) {
                return data.toLocaleString('en-US', {
                    minimumFractionDigits: 0,
                    maximumFractionDigits: 2
                });
            }

            function calculate() {
                clearError();

                var giatri1 = parseFloat(form.elements['giatri1'].value);
                var giatri2 = parseFloat(form.elements['giatri2'].value);
                var giatri3 = parseFloat(form.elements['giatri3'].value);
                var giatri4 = parseFloat(form.elements['giatri4'].value);
                var giatri5 = parseFloat(form.elements['giatri5'].value);
                var giatri6 = parseFloat(form.elements['giatri6'].value);

                if (
                    !isFinite(giatri1) ||
                    !isFinite(giatri2) ||
                    !isFinite(giatri3) ||
                    !isFinite(giatri4) ||
                    !isFinite(giatri5) ||
                    !isFinite(giatri6) ||
                    giatri1 <= 0 ||
                    giatri2 <= 0 ||
                    giatri3 <= 0 ||
                    giatri4 <= 0 ||
                    giatri5 <= 0 ||
                    giatri6 <= 0
                ) {
                    showError('Vui lòng nhập đầy đủ các giá trị hợp lệ.');
                    return;
                }

                // Diện tích bề mặt cơ thể (BSA) theo công thức Mosteller
                var bsa = Math.sqrt((giatri5 * giatri6) / 3600);

                // Hệ số thanh thải Creatinin theo công thức gốc
                var ketqua1 = (giatri2 * giatri3) / (giatri1 * giatri4);

                // Hiệu chỉnh theo diện tích bề mặt cơ thể 1,73 m2
                var ketqua2 = ketqua1 * 1.73 / bsa;

                result1.textContent = formatTienTe(ketqua1) + ' mL/phút';

                result2.textContent =
                    formatTienTe(ketqua2) + ' mL/phút/1,73 m²';

                result.style.display = 'block';

                // Cuộn đến bảng kết quả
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
                    result1.textContent = '';
                    result2.textContent = '';
                }, 0);
            });

            // Ẩn kết quả cũ khi thay đổi dữ liệu
            form.addEventListener('input', function() {
                clearError();
                result.style.display = 'none';
            });
        }

        function startSC19() {
            var wrappers = document.querySelectorAll('.sc19-wrapper');

            for (var i = 0; i < wrappers.length; i++) {
                initSC19(wrappers[i]);
            }
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', startSC19);
        } else {
            startSC19();
        }
    })();
    </script>
</div>
