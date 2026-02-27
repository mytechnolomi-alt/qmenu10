<?php
/**
 * @var string $pageTitle
 */
?>

<style>
.rest-form-card{background:#fff;border:1px solid #e5e7eb;border-radius:16px;padding:28px;margin-bottom:20px}
.rest-form-card h6{font-weight:700;font-size:.92rem;margin-bottom:20px;display:flex;align-items:center;gap:8px;color:#1e293b}
.rest-form-card h6 i{color:#6366f1}

.logo-upload{display:flex;align-items:center;gap:20px;margin-bottom:20px}
.logo-preview{width:100px;height:100px;border-radius:50%;background:#f1f5f9;border:3px dashed #d1d5db;display:flex;align-items:center;justify-content:center;overflow:hidden;flex-shrink:0;position:relative;cursor:pointer;transition:all .25s}
.logo-preview:hover{border-color:#6366f1;background:#f5f3ff}
.logo-preview img{width:100%;height:100%;object-fit:cover;border-radius:50%}
.logo-preview .logo-placeholder{text-align:center;color:#94a3b8}
.logo-preview .logo-placeholder i{font-size:1.5rem;display:block;margin-bottom:2px}
.logo-preview .logo-placeholder span{font-size:.6rem}
.logo-upload-info{flex:1}
.logo-upload-info h6{font-size:.82rem;margin-bottom:4px !important}
.logo-upload-info p{font-size:.72rem;color:#64748b;margin:0;line-height:1.5}
.logo-actions{display:flex;gap:6px;margin-top:8px}
.logo-actions .btn{font-size:.75rem;padding:4px 12px;border-radius:8px}
.logo-uploading{position:absolute;inset:0;background:rgba(255,255,255,.85);display:flex;align-items:center;justify-content:center;border-radius:50%}

/* Cover */
.cover-preview{width:100%;height:140px;border-radius:12px;background:#f1f5f9;border:3px dashed #d1d5db;display:flex;align-items:center;justify-content:center;overflow:hidden;position:relative;cursor:pointer;transition:all .25s;margin-bottom:12px}
.cover-preview:hover{border-color:#6366f1;background:#f5f3ff}
.cover-preview img{width:100%;height:100%;object-fit:cover}
.cover-uploading{position:absolute;inset:0;background:rgba(255,255,255,.85);display:flex;align-items:center;justify-content:center;border-radius:12px}

/* New field highlight */
.new-field{background:#f0fdf4;border:2px solid #bbf7d0;border-radius:12px;padding:16px;margin-bottom:16px}
.new-badge{font-size:.68rem;font-weight:700;color:#16a34a;display:flex;align-items:center;gap:4px;margin-bottom:8px}

.form-label{font-size:.82rem;font-weight:600;color:#374151;margin-bottom:6px}
.form-control,.form-select{border:1px solid #d1d5db;border-radius:12px;padding:10px 14px;font-size:.88rem;transition:border-color .2s,box-shadow .2s}
.form-control:focus,.form-select:focus{border-color:#6366f1;box-shadow:0 0 0 3px rgba(99,102,241,.1)}
textarea.form-control{min-height:80px;resize:vertical}
.form-hint{font-size:.7rem;color:#9ca3af;margin-top:4px}
.social-icon{width:24px;text-align:center;font-size:1rem}
</style>

<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="fw-bold mb-1"><i class="bi bi-plus-circle text-primary me-2"></i>ایجاد رستوران جدید</h4>
        <p class="text-muted small mb-0">اطلاعات رستوران را وارد کنید</p>
    </div>
    <a href="<?= url('admin/restaurants') ?>" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-right me-1"></i>بازگشت
    </a>
</div>

<form method="POST" action="<?= url('admin/restaurants') ?>">
    <?= csrf_field() ?>

    <input type="hidden" name="logo_id" id="logoIdInput" value="">
    <input type="hidden" name="cover_id" id="coverIdInput" value="">

    <!-- ═══ لوگو ═══ -->
    <div class="rest-form-card">
        <h6><i class="bi bi-image"></i>لوگو</h6>
        <div class="logo-upload">
            <div class="logo-preview" id="logoPreview" onclick="document.getElementById('logoFileInput').click()">
                <div class="logo-placeholder" id="logoPlaceholder">
                    <i class="bi bi-camera"></i>
                    <span>آپلود لوگو</span>
                </div>
                <img id="logoImg" src="" alt="" style="display:none">
                <div class="logo-uploading" id="logoSpinner" style="display:none">
                    <div class="spinner-border spinner-border-sm text-primary"></div>
                </div>
            </div>
            <div class="logo-upload-info">
                <h6>تصویر لوگوی رستوران</h6>
                <p>فرمت‌های مجاز: JPG, PNG, WebP — حداکثر ۲ مگابایت<br>ابعاد پیشنهادی: ۵۰۰×۵۰۰ پیکسل (مربعی)</p>
                <div class="logo-actions">
                    <button type="button" class="btn btn-outline-primary" onclick="document.getElementById('logoFileInput').click()">
                        <i class="bi bi-upload me-1"></i>انتخاب تصویر
                    </button>
                    <button type="button" class="btn btn-outline-danger" id="logoRemoveBtn" style="display:none" onclick="removeLogo()">
                        <i class="bi bi-trash me-1"></i>حذف
                    </button>
                </div>
            </div>
        </div>
        <input type="file" id="logoFileInput" accept="image/jpeg,image/png,image/webp,image/gif" class="d-none">
    </div>

    <!-- ═══ تصویر کاور ═══ -->
    <div class="rest-form-card">
        <h6><i class="bi bi-card-image"></i>تصویر کاور <span class="badge bg-success bg-opacity-10 text-success ms-2" style="font-size:.65rem">جدید</span></h6>
        <div class="cover-preview" id="coverPreview" onclick="document.getElementById('coverFileInput').click()">
            <div id="coverPlaceholder" class="text-center" style="color:#94a3b8">
                <i class="bi bi-card-image d-block" style="font-size:2rem"></i>
                <span style="font-size:.72rem">تصویر هدر منو (اختیاری)</span>
            </div>
            <img id="coverImg" src="" alt="" style="display:none;width:100%;height:100%;object-fit:cover">
            <div class="cover-uploading" id="coverSpinner" style="display:none">
                <div class="spinner-border spinner-border-sm text-primary"></div>
            </div>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-outline-primary btn-sm" onclick="document.getElementById('coverFileInput').click()">
                <i class="bi bi-upload me-1"></i>انتخاب کاور
            </button>
            <button type="button" class="btn btn-outline-danger btn-sm" id="coverRemoveBtn" style="display:none" onclick="removeCover()">
                <i class="bi bi-trash me-1"></i>حذف
            </button>
        </div>
        <div class="form-hint">ابعاد پیشنهادی: ۱۲۰۰×۴۰۰ پیکسل — در هدر منوی عمومی نمایش داده می‌شود</div>
        <input type="file" id="coverFileInput" accept="image/jpeg,image/png,image/webp" class="d-none">
    </div>

    <!-- ═══ اطلاعات اصلی ═══ -->
    <div class="rest-form-card">
        <h6><i class="bi bi-shop"></i>اطلاعات اصلی</h6>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">نام رستوران <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control" required value="<?= e($_POST['name'] ?? '') ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">شناسه (slug)</label>
                <input type="text" name="slug" class="form-control" dir="ltr" value="<?= e($_POST['slug'] ?? '') ?>">
                <div class="form-hint">فقط حروف انگلیسی، عدد و خط تیره. اگر خالی باشد، خودکار ساخته می‌شود.</div>
            </div>

            <!-- ═══ شعار — جدید ═══ -->
            <div class="col-12">
                <div class="new-field">
                    <div class="new-badge"><i class="bi bi-stars"></i> شعار رستوران</div>
                    <label class="form-label">شعار / تگ‌لاین</label>
                    <input type="text" name="slogan" class="form-control" placeholder="مثلاً: طعم واقعی غذای ایرانی"
                           value="<?= e($_POST['slogan'] ?? '') ?>">
                    <div class="form-hint">شعار زیر نام رستوران در منو نمایش داده می‌شود</div>
                </div>
            </div>

            <div class="col-12">
                <label class="form-label">توضیحات</label>
                <textarea name="description" class="form-control" placeholder="درباره رستوران..."><?= e($_POST['description'] ?? '') ?></textarea>
            </div>
        </div>
    </div>

    <!-- ═══ موقعیت و شبکه‌های اجتماعی — جدید ═══ -->
    <div class="rest-form-card">
        <h6><i class="bi bi-geo-alt"></i>موقعیت و شبکه‌های اجتماعی <span class="badge bg-success bg-opacity-10 text-success ms-2" style="font-size:.65rem">جدید</span></h6>
        <div class="row g-3">
            <!-- مختصات -->
            <div class="col-12">
                <div class="new-field">
                    <div class="new-badge"><i class="bi bi-pin-map"></i> موقعیت روی نقشه</div>
                    <label class="form-label">مختصات Google Maps</label>
                    <input type="text" name="coordinates" class="form-control" dir="ltr"
                           placeholder="35.6892, 51.3890"
                           value="<?= e($_POST['coordinates'] ?? '') ?>">
                    <div class="form-hint">
                        <i class="bi bi-info-circle"></i>
                        مختصات را به فرمت <code>lat, lng</code> وارد کنید. 
                        در Google Maps روی نقطه مورد نظر راست‌کلیک کنید و مختصات را کپی کنید.
                    </div>
                </div>
            </div>

            <!-- شبکه‌های اجتماعی -->
            <div class="col-md-6">
                <label class="form-label"><span class="social-icon">📸</span> اینستاگرام</label>
                <input type="url" name="social_instagram" class="form-control" dir="ltr"
                       placeholder="https://instagram.com/your_page"
                       value="<?= e($_POST['social_instagram'] ?? '') ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label"><span class="social-icon">💬</span> تلگرام</label>
                <input type="url" name="social_telegram" class="form-control" dir="ltr"
                       placeholder="https://t.me/your_channel"
                       value="<?= e($_POST['social_telegram'] ?? '') ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label"><span class="social-icon">📱</span> واتساپ</label>
                <input type="url" name="social_whatsapp" class="form-control" dir="ltr"
                       placeholder="https://wa.me/989123456789"
                       value="<?= e($_POST['social_whatsapp'] ?? '') ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label"><span class="social-icon">🌐</span> وبسایت</label>
                <input type="url" name="social_website" class="form-control" dir="ltr"
                       placeholder="https://your-website.com"
                       value="<?= e($_POST['social_website'] ?? '') ?>">
            </div>
        </div>
    </div>

    <!-- ═══ تنظیمات ═══ -->
    <div class="rest-form-card">
        <h6><i class="bi bi-gear"></i>تنظیمات</h6>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">واحد پول</label>
                <select name="currency" class="form-select">
                    <option value="تومان" selected>تومان</option>
                    <option value="ریال">ریال</option>
                    <option value="دلار">دلار</option>
                    <option value="یورو">یورو</option>
                </select>
            </div>
        </div>
    </div>

    <!-- ═══ دکمه‌ها ═══ -->
    <div class="d-flex justify-content-between">
        <a href="<?= url('admin/restaurants') ?>" class="btn btn-outline-secondary">
            <i class="bi bi-x-lg me-1"></i>انصراف
        </a>
        <button type="submit" class="btn btn-primary px-4">
            <i class="bi bi-check-lg me-1"></i>ایجاد رستوران
        </button>
    </div>
</form>

<script>
(function(){
    var csrfToken = document.querySelector('input[name="csrf_token"]').value;
    var uploadUrl = '<?= url("admin/media/upload") ?>';

    // ═══ آپلود عمومی ═══
    function uploadImage(file, onSuccess, spinnerEl) {
        spinnerEl.style.display = 'flex';
        var fd = new FormData();
        fd.append('file', file);
        fd.append('csrf_token', csrfToken);
        fetch(uploadUrl, { method: 'POST', body: fd })
            .then(function(r){ return r.json(); })
            .then(function(data){
                spinnerEl.style.display = 'none';
                if (data.success && data.data && data.data.id) {
                    onSuccess(data.data);
                } else {
                    alert(data.message || 'خطا در آپلود');
                }
            })
            .catch(function(){
                spinnerEl.style.display = 'none';
                alert('خطا در ارتباط با سرور');
            });
    }

    function validateImage(file, maxMB) {
        var allowed = ['image/jpeg','image/png','image/webp','image/gif'];
        if (!allowed.includes(file.type)) { alert('فرمت تصویر نامعتبر'); return false; }
        if (file.size > maxMB * 1024 * 1024) { alert('حجم تصویر نباید بیشتر از ' + maxMB + ' مگابایت باشد'); return false; }
        return true;
    }

    // ═══ لوگو ═══
    document.getElementById('logoFileInput').addEventListener('change', function(){
        var file = this.files[0]; if(!file) return; this.value='';
        if(!validateImage(file, 2)) return;
        uploadImage(file, function(data){
            document.getElementById('logoIdInput').value = data.id;
            document.getElementById('logoImg').src = data.file_url;
            document.getElementById('logoImg').style.display = '';
            document.getElementById('logoPlaceholder').style.display = 'none';
            document.getElementById('logoRemoveBtn').style.display = '';
            document.getElementById('logoPreview').style.borderStyle = 'solid';
            document.getElementById('logoPreview').style.borderColor = '#6366f1';
        }, document.getElementById('logoSpinner'));
    });

    window.removeLogo = function(){
        document.getElementById('logoIdInput').value = '';
        document.getElementById('logoImg').style.display = 'none';
        document.getElementById('logoImg').src = '';
        document.getElementById('logoPlaceholder').style.display = '';
        document.getElementById('logoRemoveBtn').style.display = 'none';
        document.getElementById('logoPreview').style.borderStyle = 'dashed';
        document.getElementById('logoPreview').style.borderColor = '#d1d5db';
    };

    // ═══ کاور ═══
    document.getElementById('coverFileInput').addEventListener('change', function(){
        var file = this.files[0]; if(!file) return; this.value='';
        if(!validateImage(file, 5)) return;
        uploadImage(file, function(data){
            document.getElementById('coverIdInput').value = data.id;
            var img = document.getElementById('coverImg');
            if(!img) {
                img = document.createElement('img');
                img.id = 'coverImg';
                img.style.cssText = 'width:100%;height:100%;object-fit:cover';
                document.getElementById('coverPreview').appendChild(img);
            }
            img.src = data.file_url;
            img.style.display = '';
            var ph = document.getElementById('coverPlaceholder');
            if(ph) ph.style.display = 'none';
            document.getElementById('coverRemoveBtn').style.display = '';
            document.getElementById('coverPreview').style.borderStyle = 'solid';
            document.getElementById('coverPreview').style.borderColor = '#6366f1';
        }, document.getElementById('coverSpinner'));
    });

    window.removeCover = function(){
        document.getElementById('coverIdInput').value = '';
        var img = document.getElementById('coverImg');
        if(img){ img.style.display = 'none'; img.src = ''; }
        var ph = document.getElementById('coverPlaceholder');
        if(ph) ph.style.display = '';
        document.getElementById('coverRemoveBtn').style.display = 'none';
        document.getElementById('coverPreview').style.borderStyle = 'dashed';
        document.getElementById('coverPreview').style.borderColor = '#d1d5db';
    };
})();
</script>