<div class="form-group row">
    {{-- التصنيف للفلترة --}}
    <div class="col-md-6">
        <div class="form-group">
            <label>التصنيف الرئيسي (للفلترة في الموقع)</label>
            <select name="category_slug" class="form-control" required>
                @php
                    $categories = [
                        'restructuring' => 'إعادة الهيكلة المالية والإدارية',
                        'strategic-planning' => 'التخطيط الاستراتيجي',
                        'feasibility' => 'دراسات الجدوى والاستثمار',
                        'governance' => 'الحوكمة وإدارة المخاطر',
                        'ma' => 'الاندماج والاستحواذ',
                        'operational-excellence' => 'تطوير الأداء التشغيلي',
                    ];
                    $selectedCat = isset($row) ? $row->category_slug : 'restructuring';
                @endphp
                @foreach($categories as $slug => $label)
                    <option value="{{ $slug }}" {{ $selectedCat == $slug ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
    </div>

    {{-- نوع الدراسة --}}
    <div class="col-md-6 d-flex align-items-center">
        <div class="form-group mb-0 mt-3">
            <div class="custom-control custom-checkbox">
                <input type="checkbox" class="custom-control-input" id="is_illustrative" name="is_illustrative" value="1"
                       {{ (!isset($row) || $row->is_illustrative) ? 'checked' : '' }}>
                <label class="custom-control-label" for="is_illustrative">نموذج استشاري توضيحي (Illustrative Case Study)</label>
            </div>
        </div>
    </div>

    {{-- الحقول المترجمة --}}
    @foreach(all_lang() as $key => $lang)
        <div class="col-12 mt-3">
            <h4 class="text-primary border-bottom pb-2">بيانات اللغة: {{ $lang['native'] }}</h4>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label>عنوان دراسة الحالة ({{ $lang['native'] }})</label>
                <input required type="text" name="{{ $key }}[title]"
                       value="{{ isset($row) ? $row->getTranslationOrNew($key)->title : '' }}"
                       class="form-control" placeholder="أدخل عنوان الدراسة">
            </div>
        </div>

        <div class="col-md-3">
            <div class="form-group">
                <label>اسم المجال الظاهر ({{ $lang['native'] }})</label>
                <input type="text" name="{{ $key }}[domain_name]"
                       value="{{ isset($row) ? $row->getTranslationOrNew($key)->domain_name : '' }}"
                       class="form-control" placeholder="مثال: إعادة الهيكلة المالية">
            </div>
        </div>

        <div class="col-md-3">
            <div class="form-group">
                <label>القطاع ({{ $lang['native'] }})</label>
                <input type="text" name="{{ $key }}[sector]"
                       value="{{ isset($row) ? $row->getTranslationOrNew($key)->sector : '' }}"
                       class="form-control" placeholder="مثال: القطاع الصناعي / التجاري">
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label>ملخص قصير للبطاقة ({{ $lang['native'] }})</label>
                <textarea rows="4" name="{{ $key }}[summary]" class="form-control"
                          placeholder="وصف مختصر يظهر في صفحة دراسات الحالة">{{ isset($row) ? $row->getTranslationOrNew($key)->summary : '' }}</textarea>
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label>مجالات العمل - كل بند في سطر منفصل ({{ $lang['native'] }})</label>
                <textarea rows="4" name="{{ $key }}[scope_items]" class="form-control"
                          placeholder="تحليل الأداء المالي&#10;مراجعة هيكل التكاليف&#10;تطوير مؤشرات الأداء KPIs">{{ isset($row) ? $row->getTranslationOrNew($key)->scope_items : '' }}</textarea>
            </div>
        </div>

        {{-- المراحل الست --}}
        <div class="col-md-6">
            <div class="form-group">
                <label>01. التحدي المؤسسي - Business Challenge ({{ $lang['native'] }})</label>
                <textarea class="form-control textarea" name="{{ $key }}[challenge]">{{ isset($row) ? $row->getTranslationOrNew($key)->challenge : '' }}</textarea>
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label>02. منهجية العمل - Our Approach ({{ $lang['native'] }})</label>
                <textarea class="form-control textarea" name="{{ $key }}[approach]">{{ isset($row) ? $row->getTranslationOrNew($key)->approach : '' }}</textarea>
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label>03. الحل المقترح - The Solution ({{ $lang['native'] }})</label>
                <textarea class="form-control textarea" name="{{ $key }}[solution]">{{ isset($row) ? $row->getTranslationOrNew($key)->solution : '' }}</textarea>
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label>04. التنفيذ والتطبيق - Implementation ({{ $lang['native'] }})</label>
                <textarea class="form-control textarea" name="{{ $key }}[implementation]">{{ isset($row) ? $row->getTranslationOrNew($key)->implementation : '' }}</textarea>
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label>05. النتائج والأثر المحقق - Results & Impact ({{ $lang['native'] }})</label>
                <textarea class="form-control textarea" name="{{ $key }}[results]">{{ isset($row) ? $row->getTranslationOrNew($key)->results : '' }}</textarea>
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label>06. الدروس المستفادة - Key Takeaways ({{ $lang['native'] }})</label>
                <textarea class="form-control textarea" name="{{ $key }}[takeaways]">{{ isset($row) ? $row->getTranslationOrNew($key)->takeaways : '' }}</textarea>
            </div>
        </div>
    @endforeach
</div>

<div class="row">
    <div class="col-md-6 form-group">
        <label>صورة الدراسة</label>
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