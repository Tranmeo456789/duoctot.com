
<div class="sc17-wrapper">
    <style>
        .sc17-wrapper {
            width: 100%;
            max-width: 900px;
            margin: 20px auto;
            color: #333;
            font-size: 14px;
            line-height: 1.6;
        }

        .sc17-wrapper *,
        .sc17-wrapper *:before,
        .sc17-wrapper *:after {
            box-sizing: border-box;
        }

        .sc17-wrapper .sc17-card {
            margin-bottom: 18px;
            overflow: hidden;
            border: 1px solid #dce5ed;
            border-radius: 8px;
            background: #fff;
            box-shadow: 0 2px 8px rgba(0,0,0,.04);
        }

        .sc17-wrapper .sc17-heading {
            padding: 13px 16px;
            background: #1677b8;
            color: #fff;
            font-size: 16px;
            font-weight: 600;
        }

        .sc17-wrapper .sc17-body {
            padding: 16px;
        }

        .sc17-wrapper .sc17-table {
            width: 100%;
            margin: 0;
            border-collapse: collapse;
            border-spacing: 0;
        }

        .sc17-wrapper .sc17-table td,
        .sc17-wrapper .sc17-table th {
            padding: 11px 10px;
            border-bottom: 1px solid #e8edf2;
            text-align: left;
            vertical-align: middle;
        }

        .sc17-wrapper .sc17-table th {
            background: #edf5fb;
            color: #244b66;
            font-weight: 600;
        }

        .sc17-wrapper .sc17-label {
            width: 38%;
            font-weight: 600;
        }

        .sc17-wrapper .sc17-input {
            width: 100%;
            max-width: 350px;
            height: 43px;
            padding: 8px 11px;
            border: 1px solid #ccd5df;
            border-radius: 6px;
            background: #fff;
            color: #333;
            font-size: 14px;
            outline: none;
        }

        .sc17-wrapper .sc17-input:focus {
            border-color: #1677b8;
            box-shadow: 0 0 0 2px rgba(22,119,184,.12);
        }

        .sc17-wrapper .sc17-required {
            color: #dc3545;
            font-size: 13px;
        }

        .sc17-wrapper .sc17-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 16px;
        }

        .sc17-wrapper .sc17-btn {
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

        .sc17-wrapper .sc17-btn:hover {
            background: #105f95;
        }

        .sc17-wrapper .sc17-btn-reset {
            background: #edf0f3;
            color: #444;
        }

        .sc17-wrapper .sc17-btn-reset:hover {
            background: #dfe4e9;
        }

        .sc17-wrapper .sc17-error {
            display: none;
            margin-top: 12px;
            padding: 10px 12px;
            border: 1px solid #f1cccc;
            border-radius: 5px;
            background: #fff0f0;
            color: #b42318;
        }

        .sc17-wrapper .sc17-result {
            display: none;
        }

        .sc17-wrapper .sc17-result-text {
            padding: 18px 12px;
            text-align: center;
            font-size: 15px;
        }

        .sc17-wrapper .sc17-value {
            display: inline-block;
            margin: 8px 0;
            color: #e53935;
            font-size: 26px;
            font-weight: 700;
        }

        .sc17-wrapper .sc17-unit {
            color: #333;
            font-size: 16px;
            font-weight: 600;
        }

        .sc17-wrapper .sc17-note {
            margin-top: 14px;
            padding: 11px 13px;
            border-left: 4px solid #e5a000;
            border-radius: 4px;
            background: #fff8e6;
            color: #72530b;
            font-size: 13px;
        }

        @media(max-width: 600px) {
            .sc17-wrapper .sc17-body {
                padding: 12px;
            }

            .sc17-wrapper .sc17-table td,
            .sc17-wrapper .sc17-table th {
                padding: 9px 7px;
            }

            .sc17-wrapper .sc17-label {
                width: 38%;
            }

            .sc17-wrapper .sc17-input {
                max-width: 100%;
            }

            .sc17-wrapper .sc17-btn {
                flex: 1;
            }

            .sc17-wrapper .sc17-result-text {
                padding: 14px 8px;
            }
        }
    </style>

    <div class="sc17-card">
        <div class="sc17-heading">
            Máy tính diện tích bề mặt cơ thể (BSA)
        </div>

        <div class="sc17-body">
            <p>
                Nhập cân nặng và chiều cao của bạn để tính diện tích
                bề mặt cơ thể (BSA).
            </p>

            <form class="sc17-form" autocomplete="off">
                <table class="sc17-table">
                    <tbody>
                        <tr>
                            <td class="sc17-label">
                                Cân nặng (kg)
                            </td>
                            <td>
                                <input
                                    type="number"
                                    class="sc17-input sc17-weight"
                                    name="cannang"
                                    placeholder="Nhập cân nặng"
                                    min="1"
                                    max="500"
                                    step="0.1"
                                    required
                                >
                            </td>
                        </tr>

                        <tr>
                            <td class="sc17-label">
                                Chiều cao (cm)
                            </td>
                            <td>
                                <input
                                    type="number"
                                    class="sc17-input sc17-height"
                                    name="chieucao"
                                    placeholder="Nhập chiều cao"
                                    min="1"
                                    max="300"
                                    step="0.1"
                                    required
                                >
                            </td>
                        </tr>
                    </tbody>
                </table>

                <div class="sc17-error" role="alert" aria-live="polite"></div>

                <div class="sc17-required" style="margin-top:12px;">
                    * Yêu cầu nhập đầy đủ cân nặng và chiều cao.
                </div>

                <div class="sc17-actions">
                    <button type="submit" class="sc17-btn">
                        Tính toán
                    </button>

                    <button type="reset" class="sc17-btn sc17-btn-reset">
                        Nhập lại
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="sc17-card sc17-result" aria-live="polite">
        <div class="sc17-heading">
            Kết quả
        </div>

        <div class="sc17-body">
            <div class="sc17-result-text">
                Với chiều cao và cân nặng đã cho, diện tích bề mặt cơ thể
                của bạn là:

                <div>
                    <span class="sc17-value">0.00</span>
                    <span class="sc17-unit">m<sup>2</sup></span>
                </div>
            </div>

            <div class="sc17-note">
                <strong>Lưu ý:</strong>
                Kết quả được tính theo công thức Mosteller và chỉ mang
                tính chất tham khảo. BSA không thay thế việc đánh giá
                và tư vấn của nhân viên y tế.
            </div>
        </div>
    </div>

    <script>
    (function() {
        'use strict';

        function initSC17(wrapper) {
            if (!wrapper || wrapper.getAttribute('data-initialized') === '1') {
                return;
            }

            wrapper.setAttribute('data-initialized', '1');

            var form = wrapper.querySelector('.sc17-form');
            var weightInput = wrapper.querySelector('.sc17-weight');
            var heightInput = wrapper.querySelector('.sc17-height');
            var error = wrapper.querySelector('.sc17-error');
            var result = wrapper.querySelector('.sc17-result');
            var resultValue = wrapper.querySelector('.sc17-value');

            if (!form || !weightInput || !heightInput ||
                !error || !result || !resultValue) {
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

                var weight = parseFloat(weightInput.value);
                var height = parseFloat(heightInput.value);

                if (
                    weightInput.value.trim() === '' ||
                    heightInput.value.trim() === '' ||
                    isNaN(weight) ||
                    isNaN(height) ||
                    weight <= 0 ||
                    height <= 0 ||
                    weight > 500 ||
                    height > 300
                ) {
                    showError('Vui lòng nhập cân nặng và chiều cao hợp lệ.');
                    return;
                }

                // Công thức Mosteller tính diện tích bề mặt cơ thể
                var bsa = Math.sqrt((weight * height) / 3600);

                resultValue.textContent = bsa.toFixed(2).replace(
                    /\B(?=(\d{3})+(?!\d))/g,
                    ','
                );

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

            // Ngăn form gửi đi và tải lại trang
            form.addEventListener('submit', function(event) {
                event.preventDefault();
                event.stopPropagation();
                calculate();
            });

            // Nhập lại và xóa kết quả
            form.addEventListener('reset', function() {
                setTimeout(function() {
                    clearError();
                    result.style.display = 'none';
                    resultValue.textContent = '0.00';
                }, 0);
            });

            // Ẩn kết quả cũ khi thay đổi dữ liệu
            form.addEventListener('input', function() {
                clearError();
                result.style.display = 'none';
            });
        }

        function startSC17() {
            var wrappers = document.querySelectorAll('.sc17-wrapper');

            for (var i = 0; i < wrappers.length; i++) {
                initSC17(wrappers[i]);
            }
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', startSC17);
        } else {
            startSC17();
        }
    })();
    </script>
</div>
