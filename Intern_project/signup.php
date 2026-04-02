<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ข้อมูลส่วนตัว - สมัครงาน AT U DENTAL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        body { font-family: 'Prompt', sans-serif; background-color: #f0f2f5; color: #444; padding-bottom: 50px; }
        .text-purple { color: #8e44ad; }
        .bg-purple { background-color: #8e44ad; }
        
        /* Step Progress Bar */
        .step-container { background: white; padding: 30px; border-radius: 0 0 20px 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 30px; }
        .steps { display: flex; justify-content: center; align-items: center; position: relative; max-width: 600px; margin: 0 auto; }
        .step-item { text-align: center; position: relative; z-index: 1; flex: 1; }
        .step-circle { width: 30px; height: 30px; border-radius: 50%; background: #fff; border: 2px solid #ddd; margin: 0 auto 10px; display: flex; align-items: center; justify-content: center; }
        .step-item.active .step-circle { border-color: #007bff; background: #007bff; color: white; box-shadow: 0 0 0 4px rgba(0,123,255,0.2); }
        .step-item.active .step-circle::after { content: ""; width: 10px; height: 10px; background: white; border-radius: 50%; }
        .step-line { position: absolute; top: 15px; left: 15%; right: 15%; height: 1px; background: #ddd; z-index: 0; }

        /* Form Styling */
        .form-card { background: white; border: none; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); margin-bottom: 25px; }
        .card-header-custom { border-bottom: 1px solid #eee; padding: 20px 30px; }
        .card-body-custom { padding: 30px; }
        
        /* Profile Upload ปรับปรุงใหม่ */
        .profile-upload { 
            width: 140px; 
            height: 140px; 
            border: 2px dashed #ddd; 
            border-radius: 15px; 
            display: flex; 
            flex-direction: column; 
            align-items: center; 
            justify-content: center; 
            margin: 0 auto 30px; 
            cursor: pointer; 
            color: #888; 
            overflow: hidden;
            position: relative;
            transition: 0.3s;
        }
        .profile-upload:hover { border-color: #8e44ad; background: #f9f0ff; color: #8e44ad; }
        .profile-upload img { width: 100%; height: 100%; object-fit: cover; position: absolute; top: 0; left: 0; }

        /* Input styling */
        label { font-size: 0.9rem; font-weight: 500; margin-bottom: 8px; }
        .form-control, .form-select { border-radius: 8px; border: 1px solid #ddd; padding: 10px 15px; font-size: 0.95rem; }
        .required-star { color: red; }

        /* Gender Selector */
        .gender-btn-group { display: flex; gap: 10px; }
        .gender-btn { flex: 1; border: 1px solid #ddd; padding: 8px; border-radius: 8px; text-align: center; cursor: pointer; background: white; transition: 0.2s; }
        .gender-btn.active { background: #e8f4ff; border-color: #007bff; color: #007bff; font-weight: 600; }

        /* Additional Info Animation */
        #additionalInfoSection { 
            display: none; 
            border-top: 1px solid #eee; 
            padding-top: 30px; 
            animation: fadeInDown 0.4s ease-out;
        }

        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .section-title { font-size: 1.1rem; font-weight: 600; display: flex; align-items: center; gap: 10px; margin-bottom: 20px; }
        .section-title i { color: #8e44ad; }
    </style>
</head>
<body>

    <div class="step-container">
        <div class="steps">
            <div class="step-line"></div>
            <div class="step-item active">
                <div class="step-circle"></div>
                <div class="step-label small">ข้อมูลส่วนตัว</div>
            </div>
            <div class="step-item">
                <div class="step-circle"></div>
                <div class="step-label small text-muted">รายละเอียดเพิ่มเติม</div>
            </div>
            <div class="step-item">
                <div class="step-circle"></div>
                <div class="step-label small text-muted">แบบทดสอบ</div>
            </div>
        </div>
    </div>

    <div class="container">
        <form>
            <div class="form-card">
                <div class="card-header-custom">
                    <div class="section-title mb-0"><i class="bi bi-mortarboard"></i> ข้อมูลส่วนตัว</div>
                </div>
                <div class="card-body-custom">
                    
                    <div class="profile-upload" id="uploadTrigger">
                        <img src="" id="profilePreview" style="display:none;">
                        <div id="uploadPlaceholder" class="text-center">
                            <i class="bi bi-image fs-2"></i><br>
                            <small>เพิ่มรูปโปรไฟล์<span class="required-star">*</span></small>
                        </div>
                    </div>
                    <input type="file" id="profileInput" accept="image/*" style="display: none;">

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label>คำนำหน้า<span class="required-star">*</span></label>
                            <select class="form-select">
                                <option selected disabled>เลือก</option>
                                <option>นาย</option>
                                <option>นาง</option>
                                <option>นางสาว</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label>ชื่อ<span class="required-star">*</span></label>
                            <input type="text" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label>นามสกุล<span class="required-star">*</span></label>
                            <input type="text" class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label>สัญชาติ<span class="required-star">*</span></label>
                            <select class="form-select"><option>ไทย</option></select>
                        </div>
                        <div class="col-md-4">
                            <label>เลขประจำตัวประชาชน<span class="required-star">*</span></label>
                            <input type="text" class="form-control" maxlength="13">
                        </div>
                        <div class="col-md-4">
                            <label>ระดับการศึกษา<span class="required-star">*</span></label>
                            <select class="form-select">
                                <option selected disabled>เลือก</option>
                                <option>ปวช. / ปวส.</option>
                                <option>ปริญญาตรี</option>
                                <option>ปริญญาโท</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label>วันเกิด<span class="required-star">*</span></label>
                            <input type="date" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label>เพศ<span class="required-star">*</span></label>
                            <div class="gender-btn-group">
                                <div class="gender-btn active" data-gender="male">ชาย</div>
                                <div class="gender-btn" data-gender="female">หญิง</div>
                                <div class="gender-btn" data-gender="other">ไม่ระบุ</div>
                            </div>
                            <input type="hidden" name="gender" id="genderValue" value="male">
                        </div>
                        <div class="col-md-4">
                            <label>เบอร์โทรศัพท์<span class="required-star">*</span></label>
                            <input type="tel" class="form-control" placeholder="08x-xxx-xxxx">
                        </div>
                    </div>

                    <div class="mt-4 p-3 bg-light rounded-3">
                        <div class="form-check form-switch d-flex align-items-center">
                            <input class="form-check-input me-3" type="checkbox" id="toggleAdditionalInfo" style="width: 3em; height: 1.5em; cursor: pointer;">
                            <label class="form-check-label fw-bold mb-0" for="toggleAdditionalInfo" style="cursor: pointer;">ต้องการให้ผู้ประกอบการรู้จักคุณมากขึ้นหรือไม่?</label>
                        </div>
                    </div>

                    <div id="additionalInfoSection">
                        <div class="section-title mt-2"><i class="bi bi-person-plus-fill"></i> ข้อมูลเพิ่มเติม</div>
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label>ชื่อเล่น</label>
                                <input type="text" class="form-control">
                            </div>
                            <div class="col-md-3">
                                <label>ชื่อ (ENG)</label>
                                <input type="text" class="form-control">
                            </div>
                            <div class="col-md-3">
                                <label>นามสกุล (ENG)</label>
                                <input type="text" class="form-control">
                            </div>
                            <div class="col-md-3">
                                <label>ชื่อเล่น (ENG)</label>
                                <input type="text" class="form-control">
                            </div>

                            <div class="col-md-3">
                                <label>น้ำหนัก (กก.)</label>
                                <input type="number" class="form-control">
                            </div>
                            <div class="col-md-3">
                                <label>ส่วนสูง (ซม.)</label>
                                <input type="number" class="form-control">
                            </div>
                            <div class="col-md-3">
                                <label>ระยะเวลาที่พร้อมเริ่มงาน</label>
                                <input type="text" class="form-control" placeholder="เช่น 15 วัน">
                            </div>
                            <div class="col-md-3">
                                <label>วันที่เริ่มงาน</label>
                                <input type="date" class="form-control">
                            </div>

                            <div class="col-12 mt-3">
                                <label><i class="bi bi-person-badge me-2"></i>แนะนำตัว</label>
                                <textarea class="form-control" rows="3" placeholder="กรุณาแนะนำตัวท่านเอง เพื่อให้บริษัทรู้จักตัวท่านดีขึ้น"></textarea>
                            </div>

                            <div class="col-12 mt-3">
                                <label><i class="bi bi-chat-dots me-2"></i>บุคคลที่รู้จักภายในบริษัท</label>
                                <textarea class="form-control" rows="2" placeholder="ระบุชื่อบุคคลที่รู้จักภายในบริษัท (ถ้ามี)"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-card">
                <div class="card-header-custom"><div class="section-title mb-0"><i class="bi bi-geo-alt"></i> ที่อยู่</div></div>
                <div class="card-body-custom">
                    <label>ที่อยู่ตามบัตรประชาชน</label>
                    <input type="text" class="form-control mb-3" placeholder="รายละเอียดที่อยู่ (เลขที่บ้าน, หมู่บ้าน, ซอย, ถนน)">
                    <input type="text" class="form-control mb-4" placeholder="ระบุรหัสไปรษณีย์ หรือ ตำบล / แขวง">
                    
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="mb-0">ที่อยู่ปัจจุบัน</label>
                        <button type="button" class="btn btn-link text-primary text-decoration-none small p-0">ใช้ที่อยู่ตามบัตรประชาชน</button>
                    </div>
                    <input type="text" class="form-control mb-3" placeholder="รายละเอียดที่อยู่">
                    <input type="text" class="form-control" placeholder="ระบุรหัสไปรษณีย์ หรือ ตำบล / แขวง">
                </div>
            </div>

            <div class="text-end">
                <button type="submit" class="btn bg-purple text-white px-5 py-2 fw-bold" style="border-radius: 50px;">ถัดไป</button>
            </div>
        </form>
    </div>

    <script>
        // 1. ฟังก์ชันอัปโหลดรูปภาพ
        const uploadTrigger = document.getElementById('uploadTrigger');
        const profileInput = document.getElementById('profileInput');
        const profilePreview = document.getElementById('profilePreview');
        const uploadPlaceholder = document.getElementById('uploadPlaceholder');

        // เมื่อกดที่กล่อง ให้ไปคลิก input file ที่ซ่อนไว้
        uploadTrigger.addEventListener('click', () => {
            profileInput.click();
        });

        // เมื่อเลือกไฟล์เสร็จ ให้แสดงตัวอย่างรูป
        profileInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    profilePreview.src = e.target.result;
                    profilePreview.style.display = 'block';
                    uploadPlaceholder.style.display = 'none';
                    uploadTrigger.style.borderStyle = 'solid'; // เปลี่ยนเส้นประเป็นเส้นทึบ
                }
                reader.readAsDataURL(file);
            }
        });

        // 2. ฟังก์ชันควบคุมการเปิด/ปิด ส่วนข้อมูลเพิ่มเติม
        const toggleSwitch = document.getElementById('toggleAdditionalInfo');
        const additionalSection = document.getElementById('additionalInfoSection');

        toggleSwitch.addEventListener('change', function() {
            if (this.checked) {
                additionalSection.style.display = 'block';
                // เลื่อนหน้าจอลงมาให้เห็นส่วนที่เด้งขึ้นมา
                setTimeout(() => {
                    additionalSection.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                }, 100);
            } else {
                additionalSection.style.display = 'none';
            }
        });

        // 3. สลับสถานะปุ่มเพศ และเก็บค่าเข้า input hidden
        const genderBtns = document.querySelectorAll('.gender-btn');
        const genderValueInput = document.getElementById('genderValue');

        genderBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                genderBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                genderValueInput.value = btn.getAttribute('data-gender');
            });
        });
    </script>
</body>
</html>