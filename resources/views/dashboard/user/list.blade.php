@extends('dashboard.layout.master')
@section('title')
    <title>ارایشگرها</title>
@endsection
@section('onvan')
    کاربران
@endsection
@section('body')
    <style>
        :root {
            --primary-color: #C79493;
            --secondary-color: #B57F7E;
            --there-color: #D9AFAE;
            --accent-color: #F0DEDD;
            --main-bg: #FBF5F4;
            --card-bg: #FFFFFF;
            --card-border: #E6D2D1;
            --text-main: #6B4544;
            --text-secondary: #B57F7E;
            --hover-color: #F5E7E6;
        }
        .page-head{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:20px}
        .page-title{color:var(--text-main);font-weight:700;margin:0;display:flex;align-items:center;gap:10px}
        .page-title::before{content:'';width:5px;height:22px;border-radius:4px;background:var(--primary-color)}
        .btn-add{background:var(--primary-color);color:white;border:none;border-radius:12px;padding:9px 18px;font-size:14px;font-weight:600;display:inline-flex;align-items:center;gap:6px;text-decoration:none;transition:.3s}
        .btn-add:hover{background:var(--secondary-color);color:white;transform:translateY(-2px);box-shadow:0 6px 15px rgba(199,148,147,.35)}
        .stat-badge{background:var(--accent-color);color:var(--primary-color);padding:6px 14px;border-radius:20px;font-size:12px;font-weight:700}
        .modern-table{width:100%;border-collapse:separate;border-spacing:0}
        .modern-table thead th{background:var(--main-bg);color:var(--text-main);font-weight:700;font-size:13px;padding:14px 12px;border-bottom:2px solid var(--card-border);white-space:nowrap;cursor:pointer;user-select:none;transition:.2s}
        .modern-table thead th:hover{background:#f1e2e1}
        .modern-table thead th:first-child{border-radius:0 12px 0 0}
        .modern-table thead th:last-child{border-radius:12px 0 0 0;cursor:default}
        .modern-table thead th:not([data-filter="none"])::after{content:"\f0b0";font-family:"Font Awesome 6 Free";font-weight:900;font-size:11px;margin-right:8px;color:#c5a4a3}
        .modern-table thead th.sort-asc::after{content:"\f0de";color:#0d6efd}
        .modern-table thead th.sort-desc::after{content:"\f0dd";color:#0d6efd}
        .modern-table thead th.filtered{background:#f0d9d8;color:#8e5554}
        .modern-table tbody tr{transition:.3s}
        .modern-table tbody tr:hover{background:var(--hover-color)}
        .modern-table tbody td{padding:14px 12px;border-bottom:1px solid var(--card-border);font-size:13px;color:var(--text-main);vertical-align:middle}
        .user-cell{display:flex;align-items:center;gap:10px;justify-content:flex-start}
        .user-avatar{width:36px;height:36px;border-radius:50%;background:var(--accent-color);color:var(--primary-color);display:inline-flex;align-items:center;justify-content:center;font-weight:700;font-size:14px;flex-shrink:0}
        .user-name{font-weight:600;color:var(--text-main)}
        .role-badge{background:var(--accent-color);color:var(--primary-color);padding:4px 10px;border-radius:12px;font-size:11px;font-weight:600;display:inline-block}
        .status-badge{padding:5px 12px;border-radius:20px;font-size:11px;font-weight:600;display:inline-flex;align-items:center;gap:4px}
        .status-pending{background:#FFF8E1;color:#B8860B}
        .status-approved{background:#E8F5E9;color:#2E7D32}
        .status-rejected{background:#FFEBEE;color:#C62828}
        .status-none{background:#F5F5F5;color:#999}
        .action-btn{width:34px;height:34px;border-radius:10px;display:inline-flex;align-items:center;justify-content:center;border:none;transition:.3s;text-decoration:none;font-size:13px;cursor:pointer}
        .btn-view{background:#E3F2FD;color:#1565C0}
        .btn-view:hover{background:#1565C0;color:white}
        .btn-edit{background:#E8F5E9;color:#2E7D32}
        .btn-edit:hover{background:#2E7D32;color:white}
        .btn-delete{background:#FFEBEE;color:#C62828}
        .btn-delete:hover{background:#C62828;color:white}
        .btn-hours{background:#FFF3E0;color:#E65100;padding:0 10px;width:auto;gap:4px;font-size:11px;font-weight:600}
        .btn-hours:hover{background:#E65100;color:white}
        .action-cell{display:flex;gap:6px;justify-content:center;align-items:center;flex-wrap:wrap}
        .filter-popup{position:fixed;z-index:99999;width:300px;background:#fff;border:1px solid #ead6d5;border-radius:12px;direction:rtl;box-shadow:0 10px 35px rgba(70,40,40,.15)}
        .filter-popup-header{padding:12px 15px;border-bottom:1px solid #f0e5e5}
        .filter-popup .form-control,.filter-popup .form-select{margin-bottom:10px}
        .filter-popup select,.filter-popup input{width:100%}
        #activeFilters .filter-tag{display:inline-flex;align-items:center;gap:6px;padding:6px 10px;border-radius:20px;background:#f3e3e2;color:#8e5554;font-size:12px}
        #activeFilters .filter-tag button{border:0;background:transparent;color:inherit;padding:0;cursor:pointer}
        @media(max-width:768px){.filter-popup{width:calc(100% - 30px);right:15px!important;left:15px!important;top:50%!important;transform:translateY(-50%)}}
    </style>
    <div class="col px-5">
        <div class="row mt-4 p-4 rounded-4 shadow bg-white">
            <div class="page-head">
                <h5 class="page-title">ارایشگرها</h5>
                <div class="d-flex align-items-center gap-3">
                    <span class="stat-badge">{{ number_format($users->count()) }} ارایشگر</span>
                    @if (Auth::user()->hasRole('admin'))
                        <a href="{{ route('user.create') }}" class="btn-add"><i class="fa-solid fa-plus"></i> ارایشگر جدید</a>
                    @endif
                </div>
            </div>
            @if ($users->isEmpty())
                <div class="text-center py-5">
                    <i class="fa-solid fa-users-sl fa-3x mb-3" style="color:var(--there-color)"></i>
                    <p style="color:var(--text-secondary);margin:0">هنوز ارایشگری ثبت نشده است</p>
                </div>
            @else
                <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                    <input type="text" id="globalSearch" class="form-control flex-grow-1" placeholder="جستجو در تمام ستون ها..." autocomplete="off">
                    <button type="button" id="clearAllFilters" class="btn btn-outline-danger"><i class="fa-solid fa-filter-circle-xmark"></i> پاک کردن فیلترها</button>
                    <span class="stat-badge" id="resultCount"></span>
                </div>
                <div id="activeFilters" class="d-flex flex-wrap gap-2 mb-2"></div>
                <div class="table-responsive">
                    <table class="modern-table" id="usersTable">
                        <thead>
                            <tr>
                                <th data-column="code" data-type="text">کد</th>
                                <th data-column="name" data-type="text">نام</th>
                                <th data-column="mobile" data-type="text">شماره تلفن</th>
                                <th data-column="role" data-type="select">نقش</th>
                                <th data-column="email" data-type="text">ایمیل</th>
                                <th data-column="meliCode" data-type="text">کد ملی</th>
                                <th data-column="status" data-type="select">وضعیت</th>
                                <th data-filter="none">عملیات</th>
                            </tr>
                        </thead>
                        <tbody id="usersTableBody">
                            @foreach ($users as $key => $user)
                                @php
                                    $role = $user->roles()->first();
                                    $roleText = '';
                                    if ($user->hasRole('admin')) $roleText = 'ادمین';
                                    elseif ($user->hasRole('operator')) $roleText = 'ارایشگر';
                                    elseif ($user->hasRole('manager')) $roleText = 'مدیر سالن';
                                    elseif ($user->hasRole('user')) $roleText = 'کاربر';
                                    $statusText = '';
                                    if ($user->pivot) {
                                        if ($user->pivot->status == 0) $statusText = 'در انتظار';
                                        elseif ($user->pivot->status == 1) $statusText = 'تایید شده';
                                        elseif ($user->pivot->status == 2) $statusText = 'رد شده';
                                    }
                                @endphp
                                <tr data-code="@if ($user->hasRole('admin')) AD @elseif ($user->hasRole('operator')) HA @elseif ($user->hasRole('manager')) MA @elseif ($user->hasRole('user')) US @endif {{ $user->id }}" data-name="{{ $user->name ?? '' }}" data-mobile="{{ $user->mobile ?? '' }}" data-role="{{ $roleText }}" data-email="{{ $user->email ?? '' }}" data-meliCode="{{ $user->meliCode ?? '' }}" data-status="{{ $statusText }}">
                                    <td>
                                        @if ($user->hasRole('admin')) AD @elseif ($user->hasRole('operator')) HA @elseif ($user->hasRole('manager')) MA @elseif ($user->hasRole('user')) US @endif
                                        {{ $user->id }}
                                    </td>
                                    <td>
                                        <div class="user-cell">
                                            <span class="user-avatar">{{ mb_substr($user->name ?? '؟', 0, 1) }}</span>
                                            <span class="user-name">{{ $user->name ?? '-' }}</span>
                                        </div>
                                    </td>
                                    <td>{{ $user->mobile ?? '-' }}</td>
                                    <td>
                                        @if ($role)
                                            <span class="role-badge">{{ $roleText }}</span>
                                        @else
                                            <span style="color:var(--text-secondary);font-size:11px">بدون نقش</span>
                                        @endif
                                    </td>
                                    <td>{{ $user->email ?? '—' }}</td>
                                    <td>{{ $user->meliCode ?? '—' }}</td>
                                    <td>
                                        @if ($user->pivot)
                                            @if ($user->pivot->status == 0)
                                                <span class="status-badge status-pending"><i class="fa-solid fa-clock"></i> در انتظار</span>
                                            @elseif ($user->pivot->status == 1)
                                                <span class="status-badge status-approved"><i class="fa-solid fa-check"></i> تایید شده</span>
                                            @elseif ($user->pivot->status == 2)
                                                <span class="status-badge status-rejected"><i class="fa-solid fa-xmark"></i> رد شده</span>
                                            @endif
                                        @else
                                            <span class="status-badge status-none">—</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="action-cell">
                                            @if ($user->hasRole('operator'))
                                                <a href="{{ route('work-hour.index', $user->id) }}" class="action-btn btn-hours" title="ساعات کاری"><i class="fa-regular fa-clock"></i> ساعات کاری</a>
                                            @endif
                                            <a href="{{ route('user.edit', ['id' => $user->id]) }}" class="action-btn btn-edit" title="ویرایش"><i class="fa-solid fa-pen-to-square"></i></a>
                                            <a href="{{ route('user.delete', ['id' => $user->id]) }}" class="action-btn btn-delete" title="حذف" onclick="return confirm('از حذف این ارایشگر مطمئن هستید؟')"><i class="fa-regular fa-trash-can"></i></a>
                                            <a href="{{ route('user.profile', ['id' => $user->id]) }}" class="action-btn btn-view" title="مشاهده پروفایل"><i class="fa-solid fa-eye"></i></a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            <tr id="noResults" style="display:none">
                                <td colspan="8" class="text-center py-4" style="color:var(--text-secondary)">هیچ نتیجه‌ای مطابق فیلترها پیدا نشد.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
    <div id="filterPopup" class="filter-popup" style="display:none">
        <div class="filter-popup-header d-flex justify-content-between align-items-center">
            <strong id="filterTitle"></strong>
            <button type="button" class="btn-close" id="closeFilter"></button>
        </div>
        <div class="p-3" id="filterContent"></div>
        <div class="d-flex gap-2 px-3 pb-3">
            <button type="button" class="btn btn-primary flex-grow-1" id="applyFilter">اعمال</button>
            <button type="button" class="btn btn-outline-secondary" id="removeColumnFilter">پاک کردن</button>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded',function(){
            const table=document.getElementById('usersTable');
            const tbody=document.getElementById('usersTableBody');
            const headers=table.querySelectorAll('thead th[data-column]');
            const rows=Array.from(tbody.querySelectorAll('tr:not(#noResults)'));
            const noResults=document.getElementById('noResults');
            const globalSearch=document.getElementById('globalSearch');
            const resultCount=document.getElementById('resultCount');
            const activeFilters=document.getElementById('activeFilters');
            const popup=document.getElementById('filterPopup');
            const filterTitle=document.getElementById('filterTitle');
            const filterContent=document.getElementById('filterContent');
            let currentColumn=null;
            let filters={};
            let sortColumn=null;
            let sortDirection='asc';
            const columnNames={code:'کد',name:'نام',mobile:'شماره تلفن',role:'نقش',email:'ایمیل',meliCode:'کد ملی',status:'وضعیت'};
            const normalize=value=>String(value??'').replace(/[۰-۹]/g,d=>'۰۱۲۳۴۵۶۷۸۹'.indexOf(d)).replace(/[٠-٩]/g,d=>'٠١٢٣٤٥٦٧٨٩'.indexOf(d)).toLowerCase().trim();
            function getValue(row,column){return row.dataset[column]??''}
            function applyFilters(){
                const search=normalize(globalSearch.value);
                let visibleCount=0;
                rows.forEach(row=>{
                    let visible=true;
                    if(search){
                        const allValues=Object.values(row.dataset).map(normalize).join(' ');
                        if(!allValues.includes(search))visible=false;
                    }
                    for(const column in filters){
                        if(!visible)break;
                        const filter=filters[column];
                        const value=normalize(getValue(row,column));
                        if(filter.type==='text'){
                            const query=normalize(filter.value);
                            switch(filter.operator){
                                case'contains':visible=value.includes(query);break;
                                case'equals':visible=value===query;break;
                                case'starts':visible=value.startsWith(query);break;
                                case'ends':visible=value.endsWith(query);break;
                                case'notEquals':visible=value!==query;break;
                            }
                        }
                        if(filter.type==='select')visible=filter.values.includes(getValue(row,column));
                    }
                    row.style.display=visible?'':'none';
                    if(visible)visibleCount++;
                });
                noResults.style.display=visibleCount===0?'':'none';
                resultCount.textContent=`${visibleCount} از ${rows.length} کاربر`;
                renderActiveFilters();
            }
            function renderActiveFilters(){
                activeFilters.innerHTML='';
                for(const column in filters){
                    const filter=filters[column];
                    let description='';
                    if(filter.type==='text'){
                        const operators={contains:'شامل',equals:'برابر',starts:'شروع با',ends:'پایان با',notEquals:'مخالف'};
                        description=`${operators[filter.operator]} "${filter.value}"`;
                    }else if(filter.type==='select'){
                        description=filter.values.join('، ')||'هیچ مورد';
                    }
                    const tag=document.createElement('div');
                    tag.className='filter-tag';
                    tag.innerHTML=`<span>${columnNames[column]}: ${description}</span><button type="button" data-remove="${column}" title="حذف فیلتر"><i class="fa-solid fa-xmark"></i></button>`;
                    activeFilters.appendChild(tag);
                }
                activeFilters.querySelectorAll('[data-remove]').forEach(button=>{
                    button.addEventListener('click',function(){
                        delete filters[this.dataset.remove];
                        updateHeaders();
                        applyFilters();
                    });
                });
            }
            function updateHeaders(){
                headers.forEach(header=>{
                    const column=header.dataset.column;
                    header.classList.toggle('filtered',!!filters[column]);
                    header.classList.remove('sort-asc','sort-desc');
                    if(sortColumn===column)header.classList.add(sortDirection==='asc'?'sort-asc':'sort-desc');
                });
            }
            function closePopup(){popup.style.display='none';currentColumn=null}
            function openPopup(header){
                currentColumn=header.dataset.column;
                const type=header.dataset.type;
                filterTitle.textContent=`فیلتر ${columnNames[currentColumn]}`;
                filterContent.innerHTML='';
                if(type==='text'){
                    filterContent.innerHTML=`<select id="textOperator" class="form-select mb-2"><option value="contains">شامل</option><option value="equals">برابر است با</option><option value="starts">شروع می‌شود با</option><option value="ends">پایان می‌یابد با</option><option value="notEquals">مخالف است با</option></select><input type="text" id="textValue" class="form-control" placeholder="مقدار مورد نظر...">`;
                    if(filters[currentColumn]){
                        document.getElementById('textOperator').value=filters[currentColumn].operator;
                        document.getElementById('textValue').value=filters[currentColumn].value;
                    }
                }
                if(type==='select'){
                    const uniqueValues=[...new Set(rows.map(row=>getValue(row,currentColumn)))];
                    filterContent.innerHTML=`<div class="mb-2 fw-bold">انتخاب مقادیر:</div><div id="selectOptions" style="max-height:220px;overflow:auto"></div>`;
                    const optionsContainer=document.getElementById('selectOptions');
                    const selectedValues=filters[currentColumn]?.values??uniqueValues;
                    uniqueValues.forEach(value=>{
                        const label=document.createElement('label');
                        label.className='d-flex align-items-center gap-2 mb-2';
                        const checkbox=document.createElement('input');
                        checkbox.type='checkbox';
                        checkbox.value=value;
                        checkbox.checked=selectedValues.includes(value);
                        const text=document.createElement('span');
                        text.textContent=value||'بدون مقدار';
                        label.appendChild(checkbox);
                        label.appendChild(text);
                        optionsContainer.appendChild(label);
                    });
                }
                popup.style.display='block';
                const rect=header.getBoundingClientRect();
                let top=rect.bottom+5;
                let right=window.innerWidth-rect.right;
                if(top+popup.offsetHeight>window.innerHeight)top=rect.top-popup.offsetHeight-5;
                if(right+popup.offsetWidth>window.innerWidth)right=10;
                popup.style.top=`${Math.max(10,top)}px`;
                popup.style.right=`${Math.max(10,right)}px`;
                popup.style.left='auto';
            }
            function sortRows(column){
                if(sortColumn===column)sortDirection=sortDirection==='asc'?'desc':'asc';
                else{sortColumn=column;sortDirection='asc'}
                rows.sort((a,b)=>{
                    let valueA=normalize(getValue(a,column));
                    let valueB=normalize(getValue(b,column));
                    return sortDirection==='asc'?valueA.localeCompare(valueB,'fa'):valueB.localeCompare(valueA,'fa');
                });
                rows.forEach(row=>tbody.insertBefore(row,noResults));
                updateHeaders();
            }
            headers.forEach(header=>{
                header.addEventListener('click',function(event){
                    if(event.ctrlKey||event.metaKey){sortRows(this.dataset.column);applyFilters();return}
                    openPopup(this);
                });
            });
            document.getElementById('applyFilter').addEventListener('click',function(){
                if(!currentColumn)return;
                const type=table.querySelector(`th[data-column="${currentColumn}"]`).dataset.type;
                if(type==='text'){
                    const value=document.getElementById('textValue').value.trim();
                    if(!value)delete filters[currentColumn];
                    else filters[currentColumn]={type:'text',operator:document.getElementById('textOperator').value,value};
                }
                if(type==='select'){
                    const checked=Array.from(filterContent.querySelectorAll('input[type="checkbox"]:checked')).map(input=>input.value);
                    const all=Array.from(filterContent.querySelectorAll('input[type="checkbox"]')).map(input=>input.value);
                    if(checked.length===all.length)delete filters[currentColumn];
                    else filters[currentColumn]={type:'select',values:checked};
                }
                updateHeaders();
                applyFilters();
                closePopup();
            });
            document.getElementById('removeColumnFilter').addEventListener('click',function(){
                if(currentColumn)delete filters[currentColumn];
                updateHeaders();
                applyFilters();
                closePopup();
            });
            document.getElementById('closeFilter').addEventListener('click',closePopup);
            globalSearch.addEventListener('input',applyFilters);
            document.getElementById('clearAllFilters').addEventListener('click',function(){
                filters={};
                globalSearch.value='';
                sortColumn=null;
                sortDirection='asc';
                rows.forEach(row=>tbody.insertBefore(row,noResults));
                updateHeaders();
                applyFilters();
                closePopup();
            });
            document.addEventListener('click',function(event){
                if(!popup.contains(event.target)&&!event.target.closest('#usersTable thead th'))closePopup();
            });
            document.addEventListener('keydown',function(event){
                if(event.key==='Escape')closePopup();
            });
            applyFilters();
            updateHeaders();
        });
    </script>
@endsection