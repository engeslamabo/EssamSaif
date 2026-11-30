<div class="form-group row">
    <div class="col-md-6">
        <div class="form-group">
            <label>أيقونة القطاع (FontAwesome Class)</label>
            <select name="icon" class="form-control">
                @php
                    $icons = [
                        'fas fa-chart-line' => 'الخدمات المالية والمصرفية (Financial Services)',
                        'fas fa-industry' => 'الأسواق الصناعية والتصنيع (Industrial Markets)',
                        'fas fa-bolt' => 'الطاقة والموارد الطبيعية (Energy & Resources)',
                        'fas fa-building' => 'البنية التحتية والتشييد (Infrastructure & Construction)',
                        'fas fa-dna' => 'العلوم الحيوية والأدوية (Life Sciences)',
                        'fas fa-microchip' => 'التكنولوجيا والإعلام والاتصالات (Tech, Media & Telecom)',
                        'fas fa-shopping-bag' => 'السلع الاستهلاكية والتجزئة (Consumer & Retail)',
                        'fas fa-heartbeat' => 'الرعاية الصحية (Healthcare)',
                        'fas fa-landmark' => 'القطاع الحكومي والعام (Government & Public Sector)',
                        'fas fa-truck' => 'النقل والخدمات اللوجستية (Logistics & Supply Chain)',
                    ];
                    $selectedIcon = isset($row) ? $row->icon : 'fas fa-chart-line';
                @endphp
                @foreach($icons as $cls => $label)
                    <option value="{{ $cls }}" {{ $selectedIcon == $cls ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            <label>ترتيب العرض</label>
            <input type="number" name="sort_order" value="{{ isset($row) ? $row->sort_order : 0 }}" class="form-control">
        </div>
    </div>

    @foreach(all_lang() as $key => $lang)
        <div class="col-12 mt-3">
            <h4 class="text-primary border-bottom pb-2">بيانات اللغة: {{ $lang['native'] }}</h4>
        </div>

        <div class="col-md-12">
            <div class="form-group">
                <label>اسم القطاع ({{ $lang['native'] }})</label>
                <input required type="text" name="{{ $key }}[title]"
                       value="{{ isset($row) ? $row->getTranslationOrNew($key)->title : '' }}"
                       class="form-control" placeholder="مثال: الخدمات المالية والمصرفية">
            </div>
        </div>

        <div class="col-md-12">
            <div class="form-group">
                <label>نبذة مختصرة تظهر في البطاقة ({{ $lang['native'] }})</label>
                <textarea rows="3" name="{{ $key }}[summary]" class="form-control"
                          placeholder="وصف مختصر يظهر في شبكة القطاعات">{{ isset($row) ? $row->getTranslationOrNew($key)->summary : '' }}</textarea>
            </div>
        </div>

        <div class="col-md-12">
            <div class="form-group">
                <label>التفاصيل الكاملة للقطاع ({{ $lang['native'] }})</label>
                <textarea class="form-control textarea" name="{{ $key }}[description]">{{ isset($row) ? $row->getTranslationOrNew($key)->description : '' }}</textarea>
            </div>
        </div>
    @endforeach
</div>

<div class="row">
    <div class="col-md-6 form-group">
        <label>صورة الغلاف للقطاع (اختياري)</label>
        <div class="pernt_image">
            <img class="show_image" width="100px" height="100px" src="{{ isset($row['image']) ? getfile($row['image']) : getfile(0) }}">
        </div>
        <span id="image" onclick="upload_image($(this))" style="width: 100px;padding: 7px ;margin: 10px 0" class="btn btn-success btn-lg"><i class="fas fa-upload"></i> تحميل</span>
        <input class="input_upload" type="file" name="image">
    </div>
</div>

<div class="form-group row">
    <div class="offset-sm-2 col-sm-10">
        <button onclick="save_form($(this),event)" type="submit" class="btn btn-danger">حفظ</button>
    </div>
</div>