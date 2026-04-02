<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รับสมัครงาน - AT U DENTAL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        body { font-family: 'Prompt', sans-serif; background-color: #f8f9fa; color: #444; }
        .text-purple { color: #8e44ad; }
        .bg-purple { background-color: #8e44ad; }
        .job-header { background: linear-gradient(135deg, #8e44ad 0%, #6c3483 100%); color: white; padding: 60px 0; border-radius: 0 0 50px 50px; margin-bottom: -50px; }
        .card { border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .benefit-item i { font-size: 1.2rem; margin-right: 10px; color: #8e44ad; }
        .apply-btn { background-color: #8e44ad; border: none; padding: 15px 30px; font-size: 1.2rem; border-radius: 50px; transition: 0.3s; color: white; text-decoration: none; display: inline-block; cursor: pointer; }
        .apply-btn:hover { background-color: #6c3483; transform: scale(1.05); color: white; }
        .sticky-top { top: 20px; }
        .list-qual li { margin-bottom: 8px; }
        
        /* แผนที่ */
        .map-responsive {
            overflow: hidden;
            padding-bottom: 56.25%;
            position: relative;
            height: 0;
            border-radius: 15px;
        }
        .map-responsive iframe {
            left: 0;
            top: 0;
            height: 100%;
            width: 100%;
            position: absolute;
            border: 0;
        }

        /* ส่วนท้าย */
        .footer-custom { background-color: #212529; color: #fff; padding: 50px 0 20px 0; }
        .footer-title { color: #8e44ad; font-weight: 600; margin-bottom: 15px; font-size: 1.1rem; }
        .footer-divider { border-left: 1px solid #444; height: 100%; padding-left: 30px; }
        .footer-info-item { display: flex; align-items: start; margin-bottom: 8px; font-size: 0.9rem; }
        .footer-info-item i { margin-right: 12px; font-size: 1.1rem; }
        @media (max-width: 768px) { .footer-divider { border-left: none; padding-left: 12px; border-top: 1px solid #444; padding-top: 30px; margin-top: 30px; } }

        /* ปรับปรุง Modal PDPA ให้เล็กลงและเลื่อนได้ */
        .pdpa-scroll-area { 
            max-height: 350px; /* จำกัดความสูงเนื้อหา */
            overflow-y: auto; 
            padding: 15px;
            font-size: 0.85rem;
            border: 1px solid #eee;
            border-radius: 8px;
            background-color: #fff;
        }
        .modal-pdpa-small { max-width: 550px; } /* บังคับขนาดความกว้าง Modal */
        .pdpa-table { font-size: 0.8rem; }
    </style>
</head>
<body>

    <header class="job-header text-center">
        <div class="container">
            <img src="../img/logo.jpg" alt="Logo" style="max-height: 100px; border-radius: 10px;" class="mb-4 shadow">
            <h1 class="display-5 fw-bold">ร่วมงานกับเรา</h1>
            <p class="lead">บริษัท แอท ยู เดนทัล จำกัด (AT U DENTAL CO.,LTD)</p>
        </div>
    </header>

    <main class="container mb-5">
        <div class="row">
            <div class="col-lg-8 mt-5">
                <div class="card p-4 mb-4 mt-4">
                    <h2 class="fw-bold text-purple mb-4"><i class="bi bi-briefcase-fill me-2"></i>ผู้ช่วยทันตแพทย์</h2>
                    <h5 class="fw-bold mt-3 text-purple border-bottom pb-2">รายละเอียดงาน :</h5>
                    <ul class="list-unstyled ms-3 mt-3">
                        <li><i class="bi bi-check2-circle text-success me-2"></i>1. เตรียมเครื่องมือและอุปกรณ์ทางทันตกรรมให้พร้อมใช้งาน</li>
                        <li><i class="bi bi-check2-circle text-success me-2"></i>2. ช่วยทันตแพทย์ในหัตถการต่างๆ เช่น อุดฟัน ขูดหินปูน ถอนฟัน</li>
                        <li><i class="bi bi-check2-circle text-success me-2"></i>3. ดูแลความสะอาดและการปลอดเชื้อของอุปกรณ์</li>
                        <li><i class="bi bi-check2-circle text-success me-2"></i>4. ให้คำแนะนำเบื้องต้นแก่คนไข้เกี่ยวกับการดูแลสุขภาพช่องปาก</li>
                        <li><i class="bi bi-check2-circle text-success me-2"></i>5. บันทึกข้อมูลการรักษาและงานเอกสารที่เกี่ยวข้อง</li>
                        <li><i class="bi bi-check2-circle text-success me-2"></i>6. ทำ F1 ,F4 ,F8</li>
                    </ul>
                    <p class="text-danger fw-bold ms-3">* หากประจำรถทันตกรรมจะหยุดทุกวันอาทิตย์</p>

                    <h5 class="fw-bold mt-4 text-purple border-bottom pb-2">คุณสมบัติเฉพาะของผู้ปฏิบัติงาน :</h5>
                    <ul class="list-unstyled ms-3 mt-3 list-qual">
                        <li><i class="bi bi-person-check text-purple me-2"></i>1. ไม่จำกัดเพศ เน้นเพศ หญิง</li>
                        <li><i class="bi bi-calendar-event text-purple me-2"></i>2. อายุ 25-35 ปี</li>
                        <li><i class="bi bi-mortarboard text-purple me-2"></i>3. วุฒิปวส-ปวช หรือป.ตรี ขึ้นไป สาขาใดก็ได้</li>
                        <li><i class="bi bi-stars text-purple me-2"></i>4. มีประสบการณ์ด้านผู้ช่วยทันตแพทย์ หรือสายงานสุขภาพจะพิจารณาเป็นพิเศษ</li>
                        <li><i class="bi bi-shield-check text-purple me-2"></i>5. มีความละเอียดรอบคอบ ซื่อสัตย์ มีความรับผิดชอบ และตรงต่อเวลา</li>
                        <li><i class="bi bi-pc-display text-purple me-2"></i>6. สามารถใช้โปรแกรม MS office และ Word และ Excel ได้ดี</li>
                        <li><i class="bi bi-lightbulb text-purple me-2"></i>7. เรียนรู้งานเร็ว,ขยัน และ รักที่จะเรียนรู้ในสิ่งใหม่ๆ</li>
                        <li><i class="bi bi-chat-dots text-purple me-2"></i>8. มีทักษะการสื่อสารที่ดี</li>
                        <li><i class="bi bi-heart text-purple me-2"></i>9. รักงานขาย และบริการ สามารถทำงานเป็นทีมได้</li>
                    </ul>
                    <hr>
                    <h5 class="fw-bold text-purple mt-4">สวัสดิการที่ได้รับ :</h5>
                    <div class="row ms-1">
                        <?php 
                        $benefits = ["กองทุนประกันสังคม", "ค่าครองชีพ 1,500 / เดือน", "เงินพิเศษ KPI 500 / เดือน", "ค่ารักษาฟัน 3,000 / ปี", "เบี้ยเลี้ยงนอกสถานที่", "เบี้ยขยัน 500-1,000", "ประกันอุบัติเหตุ", "คอมมิชชั่น", "โบนัสประจำปี", "ปรับเงินเดือนประจำปี", "ท่องเที่ยวประจำปี", "เค้กวันเกิด"];
                        foreach($benefits as $b) { echo "<div class='col-md-6 benefit-item mb-2'><i class='bi bi-gift-fill'></i> $b</div>"; }
                        ?>
                    </div>
                </div>

                <div class="card p-4 mb-4">
                    <h5 class="fw-bold text-purple mb-3"><i class="bi bi-file-earmark-text-fill me-2"></i>โปรดแนบเอกสารสมัครงานให้ครบถ้วน :</h5>
                    <div class="row mt-3 text-center g-2 row-cols-2 row-cols-md-5 justify-content-center">
                        <div class="col mb-3">
                            <i class="bi bi-person-vcard fs-1 text-secondary"></i><br><small>1. สำเนาบัตรประชาชน</small>
                        </div>
                        <div class="col mb-3">
                            <i class="bi bi-house-door fs-1 text-secondary"></i><br><small>2. สำเนาทะเบียนบ้าน</small>
                        </div>
                        <div class="col mb-3">
                            <i class="bi bi-mortarboard fs-1 text-secondary"></i><br><small>3. วุฒิการศึกษา</small>
                        </div>
                        <div class="col mb-3">
                            <i class="bi bi-file-earmark-check fs-1 text-secondary"></i><br><small>4. เอกสารรับรองการทำงาน (ถ้ามี)</small>
                        </div>
                        <div class="col mb-3">
                            <i class="bi bi-file-earmark-plus fs-1 text-secondary"></i><br><small>5. เอกสารอื่นๆ (ถ้ามี)</small>
                        </div>
                    </div>
                </div>

                <div class="card p-4 mb-4">
                    <h5 class="fw-bold text-purple mb-3"><i class="bi bi-geo-alt-fill me-2"></i>สถานที่ปฏิบัติงาน :</h5>
                    <div class="map-responsive border">
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3876.855018698748!2d100.592754!3d13.636605!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30e2a05786f9f303%3A0x7d06e2e036e6e23!2sBig%20C%20Supercenter%20Samrong%201!5e0!3m2!1sth!2sth!4v1700000000000!5m2!1sth!2sth" 
                            allowfullscreen="" 
                            loading="lazy">
                        </iframe>
                    </div>
                    <p class="small text-muted mt-3 mb-0"><strong>จุดสังเกต:</strong> ใกล้ Big C Supercenter Samrong 1 ถนนสุขุมวิท</p>
                </div>
            </div>

            <div class="col-lg-4 mt-5">
                <div class="sticky-top pt-4">
                    <div class="card p-4 mb-4 border-top border-purple border-5 text-center shadow-sm">
                        <small class="text-muted">ค่าจ้าง / เดือน</small>
                        <h3 class="text-purple fw-bold">12,000 - 18,000 ฿</h3>
                        <div class="row border-top mt-3 pt-3">
                            <div class="col-6 border-end"><small>จำนวนที่รับ</small><br><strong>10 อัตรา</strong></div>
                            <div class="col-6"><small>เวลาทำงาน</small><br><strong>09:30-19:30</strong></div>
                        </div>
                    </div>
                    <button type="button" class="btn apply-btn w-100 fw-bold shadow" data-bs-toggle="modal" data-bs-target="#pdpaModal">
                        สมัครงานตำแหน่งนี้ <i class="bi bi-arrow-right-circle ms-2"></i>
                    </button>
                </div>
            </div>
        </div>
    </main>

    <div class="modal fade" id="pdpaModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-pdpa-small">
            <div class="modal-content shadow-lg border-0">
                <div class="modal-header py-2">
                    <h6 class="modal-title fw-bold mx-auto">PDPA</h6>
                    <button type="button" class="btn-close ms-0" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-3">
                    <div class="pdpa-scroll-area shadow-sm">
                        <div class="text-center mb-3">
                            <h6 class="fw-bold mb-1">นโยบายคุ้มครองข้อมูลส่วนบุคคล</h6>
                            <p class="small mb-0">บริษัท แอท ยู เดนทัล จำกัด</p>
                            <hr class="my-2">
                        </div>

                        <p class="fw-bold text-center mb-2 small">ฉบับย่อ</p>
                        <p class="text-muted small">บริษัท แอท ยู เดนทัล จำกัด (ต่อไปนี้จะเรียกว่า "เรา") ประมวลผลข้อมูลส่วนบุคคลของผู้สมัครงาน เพื่อให้สอดคล้องกับ พ.ร.บ. คุ้มครองข้อมูลส่วนบุคคล พ.ศ. 2562</p>

                        <table class="table table-sm table-bordered pdpa-table mb-3">
                            <thead class="table-light">
                                <tr class="text-center">
                                    <th>หัวข้อ</th>
                                    <th>ข้อมูลโดยสรุป</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="fw-bold">ประมวลผลอะไร?</td>
                                    <td>ข้อมูลอัตลักษณ์, ที่อยู่, ประวัติ, การทำงาน และเอกสารหลักฐาน</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">ใช้อย่างไร?</td>
                                    <td>เพื่อการพิจารณารับเข้าทำงานและดำเนินการตามวัตถุประสงค์ของบริษัท</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">ส่งให้ใคร?</td>
                                    <td>หน่วยงานภายนอกที่เกี่ยวข้องตามเหตุจำเป็นที่ระบุในนโยบาย</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">สิทธิท่าน?</td>
                                    <td>เข้าถึง, แก้ไข, ลบข้อมูลส่วนบุคคล และสิทธิอื่น ๆ ตามกฎหมาย</td>
                                </tr>
                            </tbody>
                        </table>

                        <div class="small text-muted mb-0">
                            <p class="fw-bold mb-1">หัวข้อสำคัญ:</p>
                            <ul class="ps-3 mb-0" style="font-size: 0.75rem;">
                                <li>ขอบเขตและวัตถุประสงค์</li>
                                <li>การเก็บรวบรวมและใช้ข้อมูล</li>
                                <li>การรักษาความปลอดภัยของข้อมูล</li>
                                <li>ระยะเวลาการจัดเก็บและสิทธิเจ้าของข้อมูล</li>
                            </ul>
                        </div>
                    </div>

                    <div class="mt-3 px-1">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="acceptPdpa">
                            <label class="form-check-label small" style="font-size: 0.8rem;" for="acceptPdpa">
                                ฉันยอมรับ <span class="text-primary text-decoration-underline">นโยบายความเป็นส่วนตัว</span> และเงื่อนไขการใช้บริการ
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer py-2 justify-content-center border-0">
                    <button type="button" id="btnConfirmApply" class="btn btn-secondary btn-sm px-5" disabled>ตกลง</button>
                </div>
            </div>
        </div>
    </div>

    <footer class="footer-custom">
        <div class="container">
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="footer-title">ติดต่อฝ่ายบุคคล</div>
                    <div class="footer-info-item">
                        <i class="bi bi-person-fill"></i>
                        <span>คุณไตเติ้ล (ผู้จัดการฝ่ายทรัพยากรบุคคล)</span>
                    </div>
                    <div class="footer-info-item">
                        <i class="bi bi-telephone-fill"></i>
                        <span>098-825-4445</span>
                    </div>
                    <div class="footer-info-item">
                        <i class="bi bi-line text-success"></i>
                        <span>ID: @atudental_hr</span>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="footer-divider">
                        <div class="footer-title">ที่อยู่บริษัท</div>
                        <div class="footer-info-item">
                            <span>บริษัท แอท ยู เดนทัล จำกัด<br>
                            2095/1 หมู่ที่ 1 ต.สำโรงเหนือ อ.เมืองสมุทรปราการ จ.สมุทรปราการ 10270</span>
                        </div>
                        <div class="mt-3">
                            <a href="https://www.atudental.co.th" class="text-white text-decoration-none opacity-75">www.atudental.co.th</a>
                        </div>
                    </div>
                </div>
            </div>
            <hr class="mt-4 opacity-25">
            <div class="text-center small opacity-50 pt-2">
                © 2026 AT U DENTAL CO.,LTD. All Rights Reserved.
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const checkbox = document.getElementById('acceptPdpa');
        const confirmBtn = document.getElementById('btnConfirmApply');

        checkbox.addEventListener('change', function() {
            if(this.checked) {
                confirmBtn.disabled = false;
                confirmBtn.classList.remove('btn-secondary');
                confirmBtn.classList.add('btn-primary');
            } else {
                confirmBtn.disabled = true;
                confirmBtn.classList.remove('btn-primary');
                confirmBtn.classList.add('btn-secondary');
            }
        });

        confirmBtn.addEventListener('click', function() {
            window.location.href = "http://localhost/Intern_project/signup.php";
        });
    </script>
</body>
</html>