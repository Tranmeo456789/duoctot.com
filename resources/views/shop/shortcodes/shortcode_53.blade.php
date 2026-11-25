
<div class="sc53-wrapper">
    <style>
        .sc53-wrapper table {
            border-collapse: collapse;
            width: 100%;
        }

        .sc53-wrapper table td,
        .sc53-wrapper table th {
            border: 1px solid #ddd;
            padding: 8px;
        }

        .sc53-wrapper table tr td:first-child,
        .sc53-wrapper table tr th:first-child {
            max-width: 400px;
        }

        .sc53-wrapper table th {
            background-color: #187681;
            color: #fff;
        }

        .sc53-wrapper table td {
            background-color: #ebf3f4;
            text-align: left;
        }

        .sc53-wrapper table td:last-child {
            min-width: 150px;
        }

        .sc53-wrapper input[type="radio"] {
            margin-left: 10px;
            margin-right: 5px;
        }

        .sc53-wrapper .mandatory-star {
            color: #ff0000;
        }

        .sc53-wrapper .sc53-result {
            display: none;
            margin-top: 15px;
            padding: 12px;
            background: #ebf3f4;
            border: 1px solid #187681;
            border-radius: 4px;
        }

        .sc53-wrapper .sc53-result ul {
            margin: 8px 0 8px 20px;
        }

        .sc53-wrapper .sc53-actions {
            text-align: center !important;
        }

        .sc53-wrapper .sc53-reset {
            margin-left: 6px;
        }

        @media (max-width: 575px) {
            .sc53-wrapper table td,
            .sc53-wrapper table th {
                padding: 7px 5px;
            }

            .sc53-wrapper table td:last-child {
                min-width: 120px;
            }

            .sc53-wrapper input[type="radio"] {
                margin-left: 5px;
            }
        }
    </style>

    <div class="wpt_test fill_form">
        <div class="content">
            <div class="calculator-table-form blue">
                <form class="sc53-form" novalidate>
                    <table>
                        <thead>
                            <tr>
                                <th colspan="2">Chọn chi tiết</th>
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
                                    <div>
                                        <input type="radio" name="sc53_age" value="under_17" class="risk-yes" required>
                                        <label>Dưới 17</label>
                                    </div>
                                    <div>
                                        <input type="radio" name="sc53_age" value="17_35" class="risk-no">
                                        <label>Từ 17 đến 35</label>
                                    </div>
                                    <div>
                                        <input type="radio" name="sc53_age" value="over_35" class="risk-yes">
                                        <label>Trên 35</label>
                                    </div>
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    <label>
                                        Chiều cao <span class="mandatory-star">*</span>
                                    </label>
                                </td>
                                <td>
                                    <span style="display:flex;align-items:center">
                                        <input type="number"
                                               max="200"
                                               min="50"
                                               name="height"
                                               step="any"
                                               required
                                               class="form-control form-control-sm"
                                               style="max-width:100px;margin-right:15px">
                                        cm
                                    </span>
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    <label>
                                        Cân nặng trước khi sinh
                                        <span class="mandatory-star">*</span>
                                    </label>
                                </td>
                                <td>
                                    <span style="display:flex;align-items:center">
                                        <input type="number"
                                               max="200"
                                               min="20"
                                               name="weight"
                                               step="any"
                                               required
                                               class="form-control form-control-sm"
                                               style="max-width:100px;margin-right:15px">
                                        kg
                                    </span>
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    <label>
                                        Số lần mang thai
                                        <span class="mandatory-star">*</span>
                                    </label>
                                </td>
                                <td>
                                    <div>
                                        <input type="radio" name="sc53_pregnancy_count" value="one" class="risk-no" required>
                                        <label>1 lần</label>
                                    </div>
                                    <div>
                                        <input type="radio" name="sc53_pregnancy_count" value="over_two" class="risk-yes">
                                        <label>Trên 2 lần</label>
                                    </div>
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    <label>
                                        Phương pháp sinh lần trước?
                                        <span class="mandatory-star">*</span>
                                    </label>
                                </td>
                                <td>
                                    <div>
                                        <input type="radio" name="sc53_delivery" value="normal" class="risk-no" required>
                                        <label>Sinh thường</label>
                                    </div>
                                    <div>
                                        <input type="radio" name="sc53_delivery" value="cesarean" class="risk-yes">
                                        <label>Sinh mổ</label>
                                    </div>
                                    <div>
                                        <input type="radio" name="sc53_delivery" value="forceps" class="risk-neutral">
                                        <label>Sinh bằng forceps</label>
                                    </div>
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    <label>
                                        Bạn có nghiện thuốc lá, rượu hoặc cả hai trong lần mang thai này hoặc trước khi mang thai không?
                                        <span class="mandatory-star">*</span>
                                    </label>
                                </td>
                                <td>
                                    <div>
                                        <input type="radio" name="sc53_substance" value="yes" class="risk-yes" required>
                                        <label>Có</label>
                                    </div>
                                    <div>
                                        <input type="radio" name="sc53_substance" value="no" class="risk-no">
                                        <label>Không</label>
                                    </div>
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    <label>
                                        Bạn có đang bị cao huyết áp, đái tháo đường thai kỳ, thiếu máu, HIV hoặc các bệnh liên quan không?
                                        <span class="mandatory-star">*</span>
                                    </label>
                                </td>
                                <td>
                                    <div>
                                        <input type="radio" name="sc53_disease" value="yes" class="risk-yes" required>
                                        <label>Có</label>
                                    </div>
                                    <div>
                                        <input type="radio" name="sc53_disease" value="no" class="risk-no">
                                        <label>Không</label>
                                    </div>
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    <label>
                                        Trong lần thai kỳ này, bạn có đang mang nhiều hơn 1 em bé không?
                                        <span class="mandatory-star">*</span>
                                    </label>
                                </td>
                                <td>
                                    <div>
                                        <input type="radio" name="sc53_multiple" value="yes" class="risk-yes" required>
                                        <label>Có</label>
                                    </div>
                                    <div>
                                        <input type="radio" name="sc53_multiple" value="no" class="risk-no">
                                        <label>Không</label>
                                    </div>
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    <label>
                                        Lần mang thai này, bạn có bị dọa sảy thai ở giai đoạn nào chưa?
                                        <span class="mandatory-star">*</span>
                                    </label>
                                </td>
                                <td>
                                    <div>
                                        <input type="radio" name="sc53_miscarriage" value="yes" class="risk-yes" required>
                                        <label>Có</label>
                                    </div>
                                    <div>
                                        <input type="radio" name="sc53_miscarriage" value="no" class="risk-no">
                                        <label>Không</label>
                                    </div>
                                </td>
                            </tr>
                        </tbody>

                        <tfoot>
                            <tr>
                                <td colspan="2" class="sc53-actions">
                                    <button type="submit" class="btn btn-primary btn-sm">
                                        Kiểm tra
                                    </button>

                                    <button type="reset" class="btn btn-secondary btn-sm sc53-reset">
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

    <div class="sc53-result">
        <b>Kết quả:</b>
        <div class="sc53-result-text"></div>
    </div>

    <script>
        (function () {
            function initSC53() {
                var calculators = document.querySelectorAll('.sc53-wrapper');

                Array.prototype.forEach.call(calculators, function (calculator) {

                    if (calculator.getAttribute('data-sc53-initialized') === '1') {
                        return;
                    }

                    var form = calculator.querySelector('.sc53-form');

                    if (!form) {
                        return;
                    }

                    var resultBox = calculator.querySelector('.sc53-result');
                    var resultText = calculator.querySelector('.sc53-result-text');

                    if (!resultBox || !resultText) {
                        return;
                    }

                    calculator.setAttribute('data-sc53-initialized', '1');

                    function hideResult() {
                        resultBox.style.display = 'none';
                        resultText.innerHTML = '';
                    }

                    // Lấy đầy đủ 8 nhóm thông tin bắt buộc
                    function getAnswers() {
                        var names = [
                            'sc53_age',
                            'sc53_pregnancy_count',
                            'sc53_delivery',
                            'sc53_substance',
                            'sc53_disease',
                            'sc53_multiple',
                            'sc53_miscarriage'
                        ];

                        var answers = {};
                        var i;

                        for (i = 0; i < names.length; i++) {
                            var selected = form.querySelector(
                                '[name="' + names[i] + '"]:checked'
                            );

                            if (!selected) {
                                return null;
                            }

                            answers[names[i]] = selected.value;
                        }

                        var height = parseFloat(
                            form.querySelector('[name="height"]').value
                        );

                        var weight = parseFloat(
                            form.querySelector('[name="weight"]').value
                        );

                        if (
                            !Number.isFinite(height) ||
                            !Number.isFinite(weight) ||
                            height < 50 ||
                            height > 200 ||
                            weight < 20 ||
                            weight > 200
                        ) {
                            return null;
                        }

                        answers.height = height;
                        answers.weight = weight;

                        return answers;
                    }

                    // Ẩn kết quả khi thay đổi dữ liệu
                    form.addEventListener('input', function () {
                        hideResult();
                    });

                    form.addEventListener('change', function () {
                        hideResult();
                    });

                    // Xử lý kiểm tra
                    form.addEventListener('submit', function (event) {
                        event.preventDefault();

                        var answers = getAnswers();

                        if (!answers) {
                            hideResult();
                            alert('Vui lòng nhập đầy đủ thông tin và kiểm tra lại chiều cao, cân nặng.');
                            return;
                        }

                        // Kiểm tra các yếu tố nguy cơ
                        var hasRisk = false;

                        var riskValues = [
                            'under_17',
                            'over_35',
                            'over_two',
                            'cesarean',
                            'yes'
                        ];

                        var riskFields = [
                            answers.sc53_age,
                            answers.sc53_pregnancy_count,
                            answers.sc53_delivery,
                            answers.sc53_substance,
                            answers.sc53_disease,
                            answers.sc53_multiple,
                            answers.sc53_miscarriage
                        ];

                        for (var i = 0; i < riskFields.length; i++) {
                            if (riskValues.indexOf(riskFields[i]) !== -1) {
                                hasRisk = true;
                                break;
                            }
                        }

                        resultText.innerHTML = '';

                        if (hasRisk) {
                            var paragraph1 = document.createElement('p');
                            paragraph1.textContent =
                                'Bạn có một hoặc nhiều yếu tố cần lưu ý trong thai kỳ. Hãy trao đổi với bác sĩ sản khoa để được đánh giá và hướng dẫn chăm sóc phù hợp.';
                            resultText.appendChild(paragraph1);

                            var paragraph2 = document.createElement('p');
                            paragraph2.textContent =
                                'Bạn nên chú ý chăm sóc sức khỏe bản thân và thai nhi. Một số thực phẩm có chứa acid folic gồm:';
                            resultText.appendChild(paragraph2);

                            var foods = [
                                'Mì ống',
                                'Gạo trắng',
                                'Rau xanh',
                                'Đậu',
                                'Quả hạch',
                                'Bánh mì',
                                'Trái cây: đu đủ, nho, chuối, dâu tây'
                            ];

                            var list = document.createElement('ul');

                            foods.forEach(function (food) {
                                var li = document.createElement('li');
                                li.textContent = food;
                                list.appendChild(li);
                            });

                            resultText.appendChild(list);

                            var paragraph3 = document.createElement('p');
                            paragraph3.textContent =
                                'Uống đủ nước theo nhu cầu cơ thể và hướng dẫn của nhân viên y tế.';
                            resultText.appendChild(paragraph3);

                        } else {
                            resultText.textContent =
                                'Theo các lựa chọn bạn cung cấp, công cụ chưa ghi nhận những yếu tố nguy cơ được liệt kê trong bảng hỏi. Điều này không đồng nghĩa thai kỳ chắc chắn không có nguy cơ. Bạn vẫn nên khám thai định kỳ theo lịch hẹn.';
                        }

                        resultBox.style.display = 'block';
                    });

                    // Làm mới form và kết quả
                    form.addEventListener('reset', function () {
                        hideResult();
                    });
                });
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initSC53);
            } else {
                initSC53();
            }
        })();
    </script>
</div>
