<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký Trung tâm</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        * { box-sizing: border-box; }
        body { 
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #f8f9fa; 
            margin: 0; 
            padding: 20px;
            line-height: 1.6;
        }
        .container { 
            max-width: 1000px; 
            margin: 0 auto; 
            background: white; 
            border-radius: 8px; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .header { 
            background: #2563eb; 
            color: white; 
            padding: 20px; 
            text-align: center;
        }
        .header h1 { margin: 0; font-size: 24px; }
        .header p { margin: 8px 0 0; opacity: 0.9; }
        .form-content { padding: 30px; }
        .section { 
            margin-bottom: 30px; 
            border: 1px solid #e9ecef; 
            border-radius: 6px; 
            overflow: hidden;
        }
        .section-header { 
            background: #f8f9fa; 
            padding: 15px 20px; 
            border-bottom: 1px solid #e9ecef; 
            font-weight: 600; 
            font-size: 16px;
        }
        .section-body { padding: 20px; }
        .form-row { 
            display: flex; 
            gap: 15px; 
            margin-bottom: 15px; 
        }
        .form-row .form-group { flex: 1; }
        .form-group { margin-bottom: 15px; }
        .form-group label { 
            display: block; 
            margin-bottom: 5px; 
            font-weight: 500; 
            color: #333;
        }
        .form-group input, 
        .form-group select, 
        .form-group textarea { 
            width: 100%; 
            padding: 10px; 
            border: 1px solid #ddd; 
            border-radius: 4px; 
            font-size: 14px;
        }
        .form-group input:focus, 
        .form-group select:focus, 
        .form-group textarea:focus { 
            outline: none; 
            border-color: #2563eb; 
            box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.1);
        }
        .form-group select[multiple] {
            min-height: 120px;
            resize: vertical;
        }
        .form-group select[multiple] option {
            padding: 8px;
            margin: 2px 0;
        }
        .form-group input[type="file"] { 
            padding: 5px; 
            border: 2px dashed #ddd; 
            background: #f8f9fa;
        }
        .submit-section { 
            text-align: center; 
            padding: 20px; 
            background: #f8f9fa; 
            border-top: 1px solid #e9ecef;
        }
        .btn { 
            background: #2563eb; 
            color: white; 
            padding: 12px 30px; 
            border: none; 
            border-radius: 4px; 
            font-size: 16px; 
            cursor: pointer;
            transition: background 0.2s;
        }
        .btn:hover { background: #1d4ed8; }
        .error-box { 
            background: #fef2f2; 
            border: 1px solid #fecaca; 
            color: #dc2626; 
            padding: 15px; 
            border-radius: 4px; 
            margin-bottom: 20px;
        }
        .error-box ul { margin: 0; padding-left: 20px; }
        .file-info { 
            font-size: 12px; 
            color: #666; 
            margin-top: 5px;
        }
        .req { color:#dc2626; margin-left: 4px; }
        .req-hint { color:#6b7280; font-size:12px; margin: 6px 0 12px; }
        @media (max-width: 768px) {
            .form-row { flex-direction: column; }
            body { padding: 10px; }
        }
    </style>
    <script>
        async function fetchJson(url){ const r = await fetch(url); return await r.json(); }
        async function onProvinceChange(){
            const provinceId = document.getElementById('province_id').value;
            const wardSelect = document.getElementById('ward_id');
            wardSelect.innerHTML = '<option value="">-- Chọn phường/xã --</option>';
            if(!provinceId) return;
            const items = await fetchJson(`{{ route('addresses.wards') }}?province_id=${provinceId}`);
            items.forEach(i=>{ const o=document.createElement('option'); o.value=i.id; o.textContent=i.name; wardSelect.appendChild(o); });
        }
        async function onCompanyProvinceChange(){
            const provinceId = document.getElementById('company_province_id').value;
            const wardSelect = document.getElementById('company_ward_id');
            wardSelect.innerHTML = '<option value="">-- Chọn phường/xã --</option>';
            if(!provinceId) return;
            const items = await fetchJson(`{{ route('addresses.wards') }}?province_id=${provinceId}`);
            items.forEach(i=>{ const o=document.createElement('option'); o.value=i.id; o.textContent=i.name; wardSelect.appendChild(o); });
        }
        window.addEventListener('DOMContentLoaded', ()=>{
            document.getElementById('province_id').addEventListener('change', onProvinceChange);
            document.getElementById('company_province_id').addEventListener('change', onCompanyProvinceChange);
        });
    </script>
    </head>
<body>
    <div class="container">
        <div class="header">
            <h1>Đăng ký Trung tâm</h1>
            <p>Điền đầy đủ thông tin bên dưới và đính kèm các minh chứng (PDF)</p>
        </div>

        <div class="form-content">
            @if ($errors->any())
                <div class="error-box">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('center.register.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="section">
                    <div class="section-header">Thông tin Công ty</div>
                    <div class="section-body">
                        <div class="req-hint">Các trường có dấu <span class="req">*</span> là bắt buộc. Tất cả đều bắt buộc trừ "Khác".</div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Mã số công ty <span class="req">*</span></label>
                                <input name="company[tax_code]" required>
                            </div>
                            <div class="form-group">
                                <label>Tên công ty <span class="req">*</span></label>
                                <input name="company[name]" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Tỉnh/Thành phố (Công ty) <span class="req">*</span></label>
                                <select id="company_province_id" name="company[province_id]" required>
                                    <option value="">-- Chọn tỉnh/thành --</option>
                                    @foreach ($provinces as $p)
                                        <option value="{{ $p->id }}">{{ $p->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Phường/Xã (Công ty) <span class="req">*</span></label>
                                <select id="company_ward_id" name="company[ward_id]" required>
                                    <option value="">-- Chọn phường/xã --</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Địa chỉ chi tiết (Công ty) <span class="req">*</span></label>
                            <input name="company[address]" required>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Họ tên giám đốc <span class="req">*</span></label>
                                <input name="company[director_name]" required>
                            </div>
                            <div class="form-group">
                                <label>Số điện thoại <span class="req">*</span></label>
                                <input name="company[phone]" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Email <span class="req">*</span></label>
                            <input type="email" name="company[email]" required>
                        </div>
                        <div class="form-group">
                            <label>Minh chứng: Tên công ty (PDF) <span class="req">*</span></label>
                            <input type="file" name="evidence[company_name]" accept="application/pdf" required>
                            <div class="file-info">Chỉ chấp nhận file PDF, tối đa 20MB</div>
                        </div>
                    </div>
                </div>

                <div class="section">
                    <div class="section-header">Thông tin Trung tâm</div>
                    <div class="section-body">
                        <div class="req-hint">Các trường có dấu <span class="req">*</span> là bắt buộc.</div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Mã trung tâm <span class="req">*</span></label>
                                <input name="center[center_code]" required>
                            </div>
                            <div class="form-group">
                                <label>Loại hình <span class="req">*</span></label>
                                <select name="center[center_type_id]" required>
                                    <option value="">-- Chọn loại hình --</option>
                                    @foreach ($centerTypes as $t)
                                        <option value="{{ $t->id }}">{{ $t->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Tên trung tâm <span class="req">*</span></label>
                            <input name="center[name]" required>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Tỉnh/Thành phố <span class="req">*</span></label>
                                <select id="province_id" name="center[province_id]" required>
                                    <option value="">-- Chọn tỉnh/thành --</option>
                                    @foreach ($provinces as $p)
                                        <option value="{{ $p->id }}">{{ $p->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Phường/Xã <span class="req">*</span></label>
                                <select id="ward_id" name="center[ward_id]" required>
                                    <option value="">-- Chọn phường/xã --</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Địa chỉ chi tiết <span class="req">*</span></label>
                                <input name="center[address_detail]" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Điện thoại liên hệ <span class="req">*</span></label>
                                <input name="center[contact_phone]" required>
                            </div>
                            <div class="form-group">
                                <label>Tên giám đốc trung tâm <span class="req">*</span></label>
                                <input name="center[director_name]" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Số quyết định thành lập <span class="req">*</span></label>
                                <input name="center[establishment_decision_number]" required>
                            </div>
                            <div class="form-group">
                                <label>Ngày hiệu lực <span class="req">*</span></label>
                                <input type="date" name="center[effective_date]" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Ngày hết hạn <span class="req">*</span></label>
                                <input type="date" name="center[expiry_date]" required>
                            </div>
                            <div class="form-group">
                                <label>Email đăng nhập <span class="req">*</span></label>
                                <input type="email" name="center[email]" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Mật khẩu <span class="req">*</span></label>
                                <input type="password" name="center[password]" required>
                            </div>
                            <div class="form-group">
                                <label>Nội dung giảng dạy <span class="req">*</span></label>
                                <select name="center[teaching_contents][]" multiple required>
                                    @foreach ($teachingContents as $c)
                                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                                    @endforeach
                                </select>
                                <div class="file-info">Giữ Ctrl (Windows) hoặc Cmd (Mac) để chọn nhiều mục</div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Đối tượng <span class="req">*</span></label>
                            <select name="center[targets][]" multiple required>
                                @foreach ($targets as $t)
                                    <option value="{{ $t->id }}">{{ $t->name }}</option>
                                @endforeach
                            </select>
                            <div class="file-info">Giữ Ctrl (Windows) hoặc Cmd (Mac) để chọn nhiều mục</div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Minh chứng: Địa chỉ trung tâm (PDF) <span class="req">*</span></label>
                                <input type="file" name="evidence[center_address]" accept="application/pdf" required>
                                <div class="file-info">Chỉ chấp nhận file PDF</div>
                            </div>
                            <div class="form-group">
                                <label>Minh chứng: Số quyết định thành lập (PDF) <span class="req">*</span></label>
                                <input type="file" name="evidence[decision_number]" accept="application/pdf" required>
                                <div class="file-info">Chỉ chấp nhận file PDF</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="section">
                    <div class="section-header">Thông tin Giám đốc</div>
                    <div class="section-body">
                        <div class="req-hint">Các trường có dấu <span class="req">*</span> là bắt buộc. "Khác" là không bắt buộc.</div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Chức vụ <span class="req">*</span></label>
                                <select name="director[position_id]" required>
                                    @foreach ($positions as $pos)
                                        <option value="{{ $pos->id }}">{{ $pos->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Họ và tên <span class="req">*</span></label>
                                <input name="director[full_name]" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Ngày sinh <span class="req">*</span></label>
                                <input type="date" name="director[birth_date]" required>
                            </div>
                            <div class="form-group">
                                <label>CCCD/Hộ chiếu <span class="req">*</span></label>
                                <input name="director[id_number]" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Người Việt Nam <span class="req">*</span></label>
                                <select name="director[is_vietnamese]" required>
                                    <option value="1">Có</option>
                                    <option value="0">Không</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Trình độ <span class="req">*</span></label>
                                <select name="director[education_level_id]" required>
                                    <option value="">-- Chọn --</option>
                                    @foreach ($educationLevels as $level)
                                        <option value="{{ $level->id }}">{{ $level->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Tên trình độ <span class="req">*</span></label>
                            <input name="director[education_title]" required>
                        </div>
                        <div class="form-group">
                            <label>Chứng chỉ nghiệp vụ sư phạm <span class="req">*</span></label>
                            <input name="director[pedagogical_certificate]" required>
                        </div>
                        <div class="form-group">
                            <label>Chứng chỉ chuyên môn <span class="req">*</span></label>
                            <input name="director[professional_certificate]" required>
                        </div>
                        <div class="form-group">
                            <label>Khác (không bắt buộc)</label>
                            <input name="director[other]">
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Minh chứng: CCCD/Hộ chiếu (PDF) <span class="req">*</span></label>
                                <input type="file" name="evidence[director_id]" accept="application/pdf" required>
                                <div class="file-info">Chỉ chấp nhận file PDF</div>
                            </div>
                            <div class="form-group">
                                <label>Minh chứng: Trình độ (PDF) <span class="req">*</span></label>
                                <input type="file" name="evidence[education_level]" accept="application/pdf" required>
                                <div class="file-info">Chỉ chấp nhận file PDF</div>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Minh chứng: Chứng chỉ nghiệp vụ sư phạm (PDF) <span class="req">*</span></label>
                                <input type="file" name="evidence[pedagogical_certificate]" accept="application/pdf" required>
                                <div class="file-info">Chỉ chấp nhận file PDF</div>
                            </div>
                            <div class="form-group">
                                <label>Minh chứng: Chứng chỉ chuyên môn (PDF) <span class="req">*</span></label>
                                <input type="file" name="evidence[professional_certificate]" accept="application/pdf" required>
                                <div class="file-info">Chỉ chấp nhận file PDF</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="submit-section">
                    <button type="submit" class="btn">Gửi đăng ký</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>


