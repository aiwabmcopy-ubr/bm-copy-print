@extends('layouts.app')

@section('content')

<div class="row">

    <div class="col-lg-6">
        
        <div class="card shadow-sm mb-3">
            <div class="card-header bg-primary text-white">
                ข้อมูลลูกค้า
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label text-muted small fw-bold">เลือกลูกค้าที่มีในระบบ</label>
                    <select class="form-select mb-3" id="select_customer">
                        <option value="">-- เลือกลูกค้า --</option>
                        <option value="1" data-name="นายสมชาย ใจดี" data-phone="081-234-5678" data-address="99/9 หมู่ 1 ต.ในเมือง อ.เมือง จ.อุบลราชธานี 34000">นายสมชาย ใจดี</option>
                    </select>
                </div>
                
                <div class="mb-2">
                    <label class="form-label text-muted small">ชื่อลูกค้า</label>
                    <input type="text" id="input_customer_name" class="form-control" placeholder="ระบุชื่อลูกค้า">
                </div>
                
                <div class="row">
                    <div class="col-md-5 mb-2">
                        <label class="form-label text-muted small">เบอร์โทรศัพท์</label>
                        <input type="text" id="input_customer_phone" class="form-control" placeholder="เช่น 081-234-5678">
                    </div>
                    <div class="col-md-7 mb-2">
                        <label class="form-label text-muted small">ที่อยู่</label>
                        <input type="text" id="input_customer_address" class="form-control" placeholder="ระบุที่อยู่ลูกค้า">
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm mb-3">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <span>รายการสินค้า/บริการ</span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle text-center" id="itemsTable">
                        <thead class="table-light">
                            <tr>
                                <th width="50">#</th>
                                <th>รายการ</th>
                                <th width="80">จำนวน</th>
                                <th width="110">ราคา/หน่วย</th>
                                <th width="110">รวมเงิน</th>
                                <th width="50"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="item-row">
                                <td class="row-index">1</td>
                                <td>
                                    <input type="text" name="items[0][name]" class="form-control form-control-sm item-name" value="ถ่ายเอกสาร A4" required>
                                </td>
                                <td>
                                    <input type="number" name="items[0][qty]" class="form-control form-control-sm item-qty text-center" value="1" min="1" required>
                                </td>
                                <td>
                                    <input type="number" name="items[0][price]" class="form-control form-control-sm item-price text-end" value="5.00" step="0.01" required>
                                </td>
                                <td>
                                    <input type="text" class="form-control form-control-sm item-total text-end" value="5.00" readonly>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-outline-danger btn-delete-row">&times;</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <button type="button" class="btn btn-sm btn-outline-primary w-100" id="btnAddRow">+ เพิ่มรายการสินค้า</button>
            </div>
        </div>

        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <div class="row mb-2">
                    <label class="col-sm-4 col-form-label text-muted text-end">รวมเป็นเงิน</label>
                    <div class="col-sm-8">
                        <input type="text" id="summary_subtotal" class="form-control text-end fw-bold" value="0.00" readonly>
                    </div>
                </div>
                <div class="row mb-2">
                    <label class="col-sm-4 col-form-label text-muted text-end">ส่วนลด (บาท)</label>
                    <div class="col-sm-8">
                        <input type="number" id="summary_discount" class="form-control text-end" value="0.00" step="0.01">
                    </div>
                </div>
                <div class="row mb-3">
                    <label class="col-sm-4 col-form-label fw-bold text-primary text-end">ยอดสุทธิ</label>
                    <div class="col-sm-8">
                        <input type="text" id="summary_net" class="form-control text-end fw-bold text-primary bg-light" value="0.00" readonly>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-6">
                        <button type="button" class="btn btn-secondary w-100" onclick="window.location.reload();">ล้างข้อมูล</button>
                    </div>
                    <div class="col-6">
                        <button type="submit" class="btn btn-success w-100">บันทึกใบเสร็จ</button>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="col-lg-6">
        <div class="card shadow-sm position-sticky" style="top: 20px;">
            <div class="card-header bg-success text-white">
                ตัวอย่างใบเสร็จ
            </div>
            <div class="card-body" style="background-color: #fff;">
                
                <div class="text-center">
                    <h3 class="fw-bold mb-1">บีเอ็มก๊อปปี้ปริ้น</h3>
                    <div>8 หมู่ 4 ตำบลเขื่อนอุบลรัตน์</div>
                    <div>อำเภออุบลรัตน์ จังหวัดขอนแก่น 40250</div>
                    <div>โทร. 081-6422974</div>
                    <div>เลขประจำตัวผู้เสียภาษี 1400800065292</div>
                </div>

                <hr>

                <div class="row">
                    <div class="col-6">
                        <strong>ใบเสร็จรับเงิน</strong>
                    </div>
                    <div class="col-6 text-end">
                        เลขที่ : <span class="text-danger fw-bold">RC202600001</span>
                    </div>
                </div>

                <div class="row mt-1">
                    <div class="col-6">
                        วันที่ : {{ date('d/m/Y') }}
                    </div>
                </div>

                <div class="mt-3 p-2 bg-light rounded shadow-sm" style="font-size: 0.9rem; border-left: 4px solid #198754;">
                    <div><strong>ลูกค้า:</strong> <span id="view_customer_name">-</span></div>
                    <div><strong>เบอร์โทร:</strong> <span id="view_customer_phone">-</span></div>
                    <div><strong>ที่อยู่:</strong> <span id="view_customer_address">-</span></div>
                </div>

                <table class="table table-bordered mt-3 text-center align-middle" id="previewTable" style="font-size: 0.9rem;">
                    <thead class="table-light">
                        <tr>
                            <th width="60">ลำดับ</th>
                            <th>รายการ</th>
                            <th width="80">จำนวน</th>
                            <th width="100">ราคา</th>
                            <th width="100">รวม</th>
                        </tr>
                    </thead>
                    <tbody>
                        </tbody>
                </table>

                <div class="row mt-3 border-top pt-2" style="font-size: 0.95rem;">
                    <div class="col-7 align-self-center">
                        <span class="text-muted small">ตัวอักษร:</span> <strong class="text-success" id="view_thai_bath">(ศูนย์บาทถ้วน)</strong>
                    </div>
                    <div class="col-5 text-end">
                        <div>รวมเป็นเงิน: <span id="view_subtotal" class="fw-bold">0.00</span> บาท</div>
                        <div>ส่วนลด: <span id="view_discount" class="fw-bold">0.00</span> บาท</div>
                        <div class="fs-5 text-danger fw-bold mt-1 border-top pt-1">ยอดสุทธิ: <span id="view_net">0.00</span> บาท</div>
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    
    // 1. ผูกข้อมูลลูกค้ากับระบบพรีวิว
    const selectCustomer = document.getElementById('select_customer');
    const inputName = document.getElementById('input_customer_name');
    const inputPhone = document.getElementById('input_customer_phone');
    const inputAddress = document.getElementById('input_customer_address');

    function updateCustomerPreview() {
        document.getElementById('view_customer_name').innerText = inputName.value || '-';
        document.getElementById('view_customer_phone').innerText = inputPhone.value || '-';
        document.getElementById('view_customer_address').innerText = inputAddress.value || '-';
    }

    inputName.addEventListener('input', updateCustomerPreview);
    inputPhone.addEventListener('input', updateCustomerPreview);
    inputAddress.addEventListener('input', updateCustomerPreview);

    // ดึงข้อมูลเมื่อเลือกจาก Select Dropdown
    selectCustomer.addEventListener('change', function() {
        const selected = this.options[this.selectedIndex];
        if (this.value !== "") {
            inputName.value = selected.getAttribute('data-name') || '';
            inputPhone.value = selected.getAttribute('data-phone') || '';
            inputAddress.value = selected.getAttribute('data-address') || '';
        } else {
            inputName.value = '';
            inputPhone.value = '';
            inputAddress.value = '';
        }
        updateCustomerPreview();
    });

    // 2. ระบบเพิ่มแถวรายการสินค้า
    document.getElementById('btnAddRow').addEventListener('click', function() {
        const tbody = document.querySelector('#itemsTable tbody');
        const rowCount = tbody.rows.length;
        const newRow = document.createElement('tr');
        newRow.className = 'item-row';
        newRow.innerHTML = `
            <td class="row-index">${rowCount + 1}</td>
            <td>
                <input type="text" name="items[${rowCount}][name]" class="form-control form-control-sm item-name" placeholder="ระบุรายการ" required>
            </td>
            <td>
                <input type="number" name="items[${rowCount}][qty]" class="form-control form-control-sm item-qty text-center" value="1" min="1" required>
            </td>
            <td>
                <input type="number" name="items[${rowCount}][price]" class="form-control form-control-sm item-price text-end" value="0.00" step="0.01" required>
            </td>
            <td>
                <input type="text" class="form-control form-control-sm item-total text-end" value="0.00" readonly>
            </td>
            <td>
                <button type="button" class="btn btn-sm btn-outline-danger btn-delete-row">&times;</button>
            </td>
        `;
        tbody.appendChild(newRow);
        calculateTotal();
    });

    // 3. ระบบลบแถวรายการสินค้า
    document.querySelector('#itemsTable').addEventListener('click', function(e) {
        if (e.target.classList.contains('btn-delete-row')) {
            const row = e.target.closest('tr');
            if (document.querySelectorAll('.item-row').length > 1) {
                row.remove();
                reindexRows();
                calculateTotal();
            } else {
                alert('ระบบจำเป็นต้องมีอย่างน้อย 1 รายการในใบเสร็จครับ');
            }
        }
    });

    function reindexRows() {
        document.querySelectorAll('.item-row').forEach((row, index) => {
            row.querySelector('.row-index').innerText = index + 1;
        });
    }

    // 4. การคำนวณยอดเงินรวมและอัปเดตลงบนตัวพรีวิวบิล
    document.querySelector('#itemsTable').addEventListener('input', calculateTotal);
    document.getElementById('summary_discount').addEventListener('input', calculateTotal);

    function calculateTotal() {
        let subtotal = 0;
        const previewTbody = document.querySelector('#previewTable tbody');
        previewTbody.innerHTML = ''; // เคลียร์พรีวิวตารางเก่าเพื่อเรนเดอร์ใหม่

        document.querySelectorAll('.item-row').forEach((row, index) => {
            const qty = parseFloat(row.querySelector('.item-qty').value) || 0;
            const price = parseFloat(row.querySelector('.item-price').value) || 0;
            const total = qty * price;
            
            row.querySelector('.item-total').value = total.toFixed(2);
            subtotal += total;

            // นำรายการไปเรนเดอร์ลงในตารางของพรีวิวใบเสร็จฝั่งขวา
            const itemName = row.querySelector('.item-name').value || '(ยังไม่ได้ระบุรายการ)';
            const previewRow = `<tr>
                <td>${index + 1}</td>
                <td class="text-start">${itemName}</td>
                <td>${qty}</td>
                <td class="text-end">${price.toFixed(2)}</td>
                <td class="text-end">${total.toFixed(2)}</td>
            </tr>`;
            previewTbody.insertAdjacentHTML('beforeend', previewRow);
        });

        const discount = parseFloat(document.getElementById('summary_discount').value) || 0;
        const netTotal = subtotal - discount;

        // อัปเดตในฝั่งกล่องข้อมูลคำนวณ
        document.getElementById('summary_subtotal').value = subtotal.toFixed(2);
        document.getElementById('summary_net').value = netTotal.toFixed(2);

        // อัปเดตในฝั่งพรีวิวเอกสารจริง
        document.getElementById('view_subtotal').innerText = subtotal.toLocaleString('th-TH', {minimumFractionDigits: 2});
        document.getElementById('view_discount').innerText = discount.toLocaleString('th-TH', {minimumFractionDigits: 2});
        document.getElementById('view_net').innerText = netTotal.toLocaleString('th-TH', {minimumFractionDigits: 2});
        
        // ฟังก์ชันแปลงข้อความเป็นภาษาไทย
        document.getElementById('view_thai_bath').innerText = ArabicToThaiBath(netTotal);
    }

    // 5. อัลกอริทึมสำหรับแปลงค่าตัวเลขให้เป็นข้อความภาษาไทย (บาทถ้วน)
    function ArabicToThaiBath(Num) {
        if (Num <= 0 || isNaN(Num)) return '(ศูนย์บาทถ้วน)';
        Num = Num.toFixed(2);
        let [integerPart, fractionalPart] = Num.split('.');
        
        let bahtText = ConvertText(integerPart);
        let satangText = ConvertText(fractionalPart);
        
        let output = "";
        if (bahtText) output += bahtText + "บาท";
        if (satangText && satangText !== "ศูนย์") {
            output += satangText + "สตางค์";
        } else {
            output += "ถ้วน";
        }
        return `(${output})`;
    }

    function ConvertText(numberStr) {
        let numberArray = ["ศูนย์", "หนึ่ง", "สอง", "สาม", "สี่", "ห้า", "หก", "เจ็ด", "แปด", "เก้า"];
        let digitArray = ["", "สิบ", "ร้อย", "พัน", "หมื่น", "แสน", "ล้าน"];
        let text = "";
        let len = numberStr.length;
        
        for (let i = 0; i < len; i++) {
            let digit = parseInt(numberStr.charAt(i));
            let pos = len - 1 - i;
            
            if (digit !== 0) {
                if (pos % 6 === 1 && digit === 1) text += "สิบ";
                else if (pos % 6 === 1 && digit === 2) text += "ยี่สิบ";
                else if (pos % 6 === 0 && digit === 1 && i > 0) text += "เอ็ด";
                else text += numberArray[digit];
                
                text += digitArray[pos % 6];
            }
            if (pos % 6 === 0 && pos > 0 && (parseInt(numberStr.substr(i - 5, 6)) > 0 || i === 0)) {
                text += "ล้าน";
            }
        }
        return text;
    }

    // รันตัวสเกลคำนวณเบื้องต้นตอนเปิดหน้าเว็บครั้งแรก
    calculateTotal();
});
</script>

@endsection