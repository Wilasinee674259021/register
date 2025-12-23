<link rel="stylesheet" href="style.css">

<div class="form-container">
    <h2>สมัครงานวิ่ง</h2>

    <form action="register_save.php" method="post">

        <label>ชื่อ</label>
        <input type="text" name="first_name" required>

        <label>นามสกุล</label>
        <input type="text" name="last_name" required>

        <div class="form-row">
            <div class="input-flex">
                <label for="date_of_birth">วันเดือนปีเกิด</label>
                <input type="date" id="date_of_birth" name="date_of_birth" required>
            </div>

            <div class="input-age">
                <label for="age">อายุ</label>
                <input type="number" id="age" name="age" readonly>
            </div>
        </div>

        <script>
            (function () {
                const dobInput = document.getElementById('date_of_birth');
                const ageInput = document.getElementById('age');

                function updateAge() {
                    const val = dobInput.value;
                    if (!val) {
                        ageInput.value = '';
                        return;
                    }
                    const dob = new Date(val);
                    const today = new Date();
                    let age = today.getFullYear() - dob.getFullYear();
                    const m = today.getMonth() - dob.getMonth();
                    if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) {
                        age--;
                    }
                    ageInput.value = age >= 0 ? age : '';
                }

                // Update on change and input (some browsers fire input only)
                dobInput.addEventListener('change', updateAge);
                dobInput.addEventListener('input', updateAge);

                // If user navigates back or page reloaded, calculate from existing value
                window.addEventListener('DOMContentLoaded', updateAge);
            })();
        </script>
        <label>เพศ</label>
        <div class="gender">
            <label><input type="radio" name="gender" value="Male" required> ชาย</label>
            <label><input type="radio" name="gender" value="Female"> หญิง</label>
        </div>

        <label>ประเภทการแข่งขัน</label>
        <select name="category_id">
            <option value="1">Mini Marathon</option>
            <option value="2">Half Marathon</option>
        </select>

        <label>ไซส์เสื้อ</label>
        <select name="shirt_size">
            <option>S</option>
            <option>M</option>
            <option>L</option>
        </select>

        <label>การจัดส่ง</label>
        <select name="shipping_id">
            <option value="1">EMS</option>
            <option value="2">รับหน้างาน</option>
        </select>

        <button type="submit">สมัครงานวิ่ง</button>
    </form>
</div>