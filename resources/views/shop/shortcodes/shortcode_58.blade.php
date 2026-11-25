
<div class="sc58-wrapper">
    <style>
        .sc58-wrapper table {
            border-collapse: collapse;
            width: 100%;
        }

        .sc58-wrapper table td,
        .sc58-wrapper table th {
            border: 1px solid #ddd;
            padding: 8px;
        }

        .sc58-wrapper table tr td div {
            display: flex;
            align-items: flex-start;
        }

        .sc58-wrapper table th {
            background-color: #187681;
            color: #fff;
        }

        .sc58-wrapper table td {
            text-align: left;
        }

        .sc58-wrapper input[type="radio"],
        .sc58-wrapper input[type="checkbox"] {
            margin: 5px 5px 10px;
            display: inline !important;
            flex-shrink: 0;
        }

        .sc58-wrapper .mandatory-star {
            color: #ff0000;
        }

        .sc58-wrapper .sc58-result {
            display: none;
            margin-top: 15px;
            padding: 12px;
            background: #ebf3f4;
            border-left: 4px solid #187681;
        }

        .sc58-wrapper .sc58-result b {
            color: #187681;
        }

        .sc58-wrapper button[type="submit"] {
            cursor: pointer;
        }

        @media (max-width: 576px) {
            .sc58-wrapper table td,
            .sc58-wrapper table th {
                padding: 6px;
                font-size: 13px;
            }
        }
    </style>

    <div class="content">
        <div class="calculator-table-form blue">

            <!-- FORM 1: ĐÁNH GIÁ NGUY CƠ THUYÊN TẮC HKTM -->
            <form class="sc58-form-1">
                <table>
                    <thead>
                        <tr>
                            <th colspan="2">
                                Đánh giá nguy cơ thuyên tắc huyết khối tĩnh mạch
                            </th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>
                                <label>
                                    Giới tính
                                    <span class="mandatory-star">*</span>
                                </label>
                            </td>
                            <td>
                                <span>
                                    <input type="radio" value="0"
                                           required name="sc58_sex">
                                    <label>Nam</label>

                                    <input type="radio" value="1"
                                           name="sc58_sex">
                                    <label>Nữ</label>
                                </span>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <label>
                                    Tuổi
                                    <span class="mandatory-star">*</span>
                                </label>
                            </td>
                            <td>
                                <select name="age"
                                        class="form-control form-control-sm"
                                        required
                                        style="max-width: 200px; margin-right: 15px;">
                                    <option selected disabled value="">
                                        --Hãy chọn--
                                    </option>
                                    <option value="30">Dưới 40</option>
                                    <option value="40">40 - 70</option>
                                    <option value="70">70-84</option>
                                    <option value="85">Trên 85</option>
                                </select>
                            </td>
                        </tr>

                        <tr>
                            <td colspan="2">
                                <label>
                                    Yếu tố nguy cơ
                                    <span class="mandatory-star">*</span>
                                </label>
                            </td>
                        </tr>

                        <tr>
                            <td colspan="2">
                                <div>
                                    <input type="checkbox" class="sc58-t1" value="3">
                                    <label>Ung thư tiến triển</label>
                                </div>

                                <div>
                                    <input type="checkbox" class="sc58-t1" value="3">
                                    <label>
                                        Tiền sử thuyên tắc HKTM
                                        (loại trừ HKTM nông)
                                    </label>
                                </div>

                                <div>
                                    <input type="checkbox" class="sc58-t1" value="3">
                                    <label>
                                        Bất động (do hạn chế của chính bệnh nhân
                                        hoặc do bác sĩ chỉ định)
                                    </label>
                                </div>

                                <div>
                                    <input type="checkbox" class="sc58-t1" value="3">
                                    <label>Tình trạng bệnh lý tăng đông đã biết</label>
                                </div>

                                <div>
                                    <input type="checkbox" class="sc58-t1" value="2">
                                    <label>
                                        Mới bị chấn thương và/hoặc phẫu thuật
                                        (khoảng 1 tháng gần đây)
                                    </label>
                                </div>

                                <div>
                                    <input type="checkbox" class="sc58-t1" value="1">
                                    <label>Suy tim và/hoặc suy hô hấp</label>
                                </div>

                                <div>
                                    <input type="checkbox" class="sc58-t1" value="1">
                                    <label>
                                        Nhồi máu cơ tim hoặc nhồi máu não cấp
                                    </label>
                                </div>

                                <div>
                                    <input type="checkbox" class="sc58-t1" value="1">
                                    <label>
                                        Nhiễm khuẩn cấp và/hoặc bệnh cơ xương
                                        khớp do thấp
                                    </label>
                                </div>

                                <div>
                                    <input type="checkbox" class="sc58-t1" value="1">
                                    <label>Béo phì (BMI trên 30)</label>
                                </div>

                                <div>
                                    <input type="checkbox" class="sc58-t1" value="1">
                                    <label>Đang điều trị Hormone</label>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td colspan="2" style="text-align: center;">
                                <button type="submit" class="btn btn-primary btn-sm">
                                    Kiểm tra
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </form>

            <!-- KẾT QUẢ 1 -->
            <div class="sc58-result sc58-result-1">
                <div>
                    <b>Kết quả: </b>
                    <i class="sc58-result-text-1"></i>
                </div>
            </div>

            <!-- FORM 2: ĐÁNH GIÁ KHẢ NĂNG CHẢY MÁU -->
            <form class="sc58-form-2" style="display: none; margin-top: 20px;">
                <table>
                    <thead>
                        <tr>
                            <th colspan="2">
                                <label>Đánh giá khả năng chảy máu</label>
                            </th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td colspan="2">
                                <label>
                                    Yếu tố nguy cơ
                                    <span class="mandatory-star">*</span>
                                </label>
                            </td>
                        </tr>

                        <tr>
                            <td colspan="2">
                                <div>
                                    <input type="checkbox" class="sc58-t2" value="3">
                                    <label>Loét dạ dày tiến triển</label>
                                </div>

                                <div>
                                    <input type="checkbox" class="sc58-t2" value="3">
                                    <label>
                                        Chảy máu trong vòng 3 tháng trước nhập viện
                                    </label>
                                </div>

                                <div>
                                    <input type="checkbox" class="sc58-t2" value="3">
                                    <label>
                                        Số lượng tiểu cầu
                                        &lt; 50 x 10<sup>9</sup>/1
                                    </label>
                                </div>

                                <div>
                                    <input type="checkbox" class="sc58-t2" value="3">
                                    <label>
                                        Suy gan (INR &gt; 1.5)
                                    </label>
                                </div>

                                <div>
                                    <input type="checkbox" class="sc58-t2" value="2">
                                    <label>
                                        Suy thận nặng
                                        (MLCT &lt; 30 ml/phút/1.73m<sup>2</sup>)
                                    </label>
                                </div>

                                <div>
                                    <input type="checkbox" class="sc58-t2" value="1">
                                    <label>
                                        Đang nằm điều trị tại khoa hồi sức tích cực
                                    </label>
                                </div>

                                <div>
                                    <input type="checkbox" class="sc58-t2" value="1">
                                    <label>Catheter tĩnh mạch trung tâm</label>
                                </div>

                                <div>
                                    <input type="checkbox" class="sc58-t2" value="1">
                                    <label>Bệnh thấp khớp</label>
                                </div>

                                <div>
                                    <input type="checkbox" class="sc58-t2" value="1">
                                    <label>Đang bị ung thư</label>
                                </div>

                                <div>
                                    <input type="checkbox" class="sc58-t2" value="1">
                                    <label>
                                        Suy thận trung bình
                                        (MLCT 30-59 ml/phút/1.73m<sup>2</sup>)
                                    </label>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td colspan="2" style="text-align: center;">
                                <button type="submit" class="btn btn-primary btn-sm">
                                    Kiểm tra
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </form>

            <!-- KẾT QUẢ 2 -->
            <div class="sc58-result sc58-result-2">
                <div>
                    <b>Kết quả: </b>
                    <i class="sc58-result-text-2"></i>
                </div>
            </div>

        </div>
    </div>

    <script>
    (function () {
        var script = document.currentScript;
        var container = script ? script.closest('.sc58-wrapper') : null;

        if (!container) {
            return;
        }

        var form1 = container.querySelector('.sc58-form-1');
        var form2 = container.querySelector('.sc58-form-2');

        var result1 = container.querySelector('.sc58-result-1');
        var result2 = container.querySelector('.sc58-result-2');

        var resultText1 = container.querySelector('.sc58-result-text-1');
        var resultText2 = container.querySelector('.sc58-result-text-2');

        if (!form1 || !form2) {
            return;
        }

        // Tính tổng điểm các checkbox đã chọn
        function getTotalScore(selector) {
            var checkboxes = container.querySelectorAll(selector);
            var total = 0;

            checkboxes.forEach(function (checkbox) {
                if (checkbox.checked) {
                    total += parseFloat(checkbox.value) || 0;
                }
            });

            return total;
        }

        // FORM 1: Đánh giá nguy cơ thuyên tắc HKTM
        form1.addEventListener('submit', function (event) {
            event.preventDefault();

            result1.style.display = 'none';
            result2.style.display = 'none';
            form2.style.display = 'none';

            var age = parseInt(
                form1.querySelector('[name="age"]').value,
                10
            );

            var totalScore = getTotalScore('.sc58-t1');

            // Cộng 1 điểm nếu tuổi từ 70 trở lên
            if (age >= 70) {
                totalScore += 1;
            }

            if (totalScore < 4) {
                resultText1.innerHTML =
                    "<span style='color:blue;'>Nguy cơ bị thuyên tắc HKTM " +
                    "<b>THẤP</b> (Không cần điều trị dự phòng)</span>";
            } else {
                resultText1.innerHTML =
                    "<span style='color:red;'>Nguy cơ bị thuyên tắc HKTM " +
                    "<b>CAO</b> (Bạn hãy thực hiện khảo sát dưới đây để " +
                    "ĐÁNH GIÁ NGUY CƠ CHẢY MÁU)</span>";

                form2.style.display = 'block';
            }

            result1.style.display = 'block';
        });

        // FORM 2: Đánh giá khả năng chảy máu
        form2.addEventListener('submit', function (event) {
            event.preventDefault();

            result2.style.display = 'none';

            var age = parseInt(
                form1.querySelector('[name="age"]').value,
                10
            );

            var totalScore = getTotalScore('.sc58-t2');

            // Cộng điểm theo độ tuổi
            if (age >= 40 && age <= 84) {
                totalScore += 1.5;
            }

            if (age >= 85) {
                totalScore += 3.5;
            }

            // Nam được cộng thêm 1 điểm
            var male = form1.querySelector(
                '[name="sc58_sex"][value="0"]'
            );

            if (male && male.checked) {
                totalScore += 1;
            }

            if (totalScore < 7) {
                resultText2.innerHTML =
                    "<span style='color:blue;'>Nguy cơ chảy máu " +
                    "<b>THẤP</b> (Không cần điều trị dự phòng)</span>";
            } else {
                resultText2.innerHTML =
                    "<span style='color:red;'>Nguy cơ chảy máu " +
                    "<b>NẶNG</b> hoặc có ý nghĩa lâm sàng " +
                    "(Bạn nên theo dõi thường xuyên hoặc tham khảo ý kiến bác sĩ)</span>";
            }

            result2.style.display = 'block';
        });

        // Ẩn kết quả cũ khi thay đổi thông tin
        form1.addEventListener('change', function () {
            result1.style.display = 'none';
            result2.style.display = 'none';
            form2.style.display = 'none';
        });

        form2.addEventListener('change', function () {
            result2.style.display = 'none';
        });

    })();
    </script>
</div>
