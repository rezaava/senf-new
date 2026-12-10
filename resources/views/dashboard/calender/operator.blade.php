@extends('dashboard.layout.master')

@php
    use Carbon\Carbon;
    use Morilog\Jalali\Jalalian;
@endphp

@section('onvan')
    تقویم کاری
@endsection

@section('title')
    <title>تقویم کاری آرایشگر</title>
    <link rel="stylesheet" href="{{ asset('asset/css/calender.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        .swal-appointment-popup {
            border-radius: 1.5rem !important;
        }

        .swal-appointment-card {
            text-align: right;
            font-family: inherit;
        }

        .swal-appointment-header {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-bottom: 1rem;
            margin-bottom: 1rem;
            border-bottom: 1px solid #f0e5e4;
        }

        .swal-avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: linear-gradient(135deg, #C79493, #e0b8b7);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 1.3rem;
            flex-shrink: 0;
        }

        .swal-customer-name {
            font-size: 1.15rem;
            font-weight: 700;
            color: #333;
        }

        .swal-appointment-body {
            display: flex;
            flex-direction: column;
            gap: 0.9rem;
        }

        .swal-row {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #faf5f5;
            padding: 0.6rem 0.9rem;
            border-radius: 0.9rem;
        }

        .swal-icon {
            color: #C79493;
            font-size: 1rem;
            width: 20px;
            text-align: center;
            flex-shrink: 0;
        }

        .swal-label {
            color: #888;
            font-size: 0.85rem;
            white-space: nowrap;
        }

        .swal-value {
            margin-right: auto;
            font-weight: 600;
            color: #333;
            font-size: 0.9rem;
        }

        .swal-row-price {
            background: #fdeeed;
        }

        .swal-price {
            color: #C79493;
            font-size: 1rem;
            font-weight: 700;
        }

        .appointment-edit-modal .modal-content {
            border: none;
            border-radius: 1.3rem;
            overflow: hidden;
        }

        .appointment-edit-modal .modal-header {
            background: #C79493;
            color: white;
            border: none;
            padding: 1.2rem 1.5rem;
        }

        .appointment-edit-modal .modal-header .btn-close {
            filter: brightness(0) invert(1);
        }

        .appointment-edit-modal .modal-body {
            padding: 1.5rem;
        }

        .appointment-edit-modal .form-label {
            font-weight: 600;
            color: #555;
            font-size: .9rem;
        }

        .appointment-edit-modal .form-control {
            border-radius: .8rem;
            padding: .75rem;
            border-color: #eee;
        }

        .appointment-edit-modal .form-control:focus {
            border-color: #C79493;
            box-shadow: 0 0 0 .2rem rgba(199, 148, 147, .15);
        }

        .appointment-edit-modal .readonly-field {
            background: #f8f5f5;
            color: #777;
        }

        .price-box {
            border-radius: 1rem;
            padding: 1rem;
            background: #faf5f5;
            border: 1px solid #f0e5e4;
            height: 100%;
        }

        .price-box.operator-price {
            background: #fff8f7;
            border-color: #e8c8c7;
        }

        .price-box .price-title {
            color: #888;
            font-size: .85rem;
            margin-bottom: .6rem;
        }

        .price-box .price-value {
            color: #444;
            font-size: 1.1rem;
            font-weight: 700;
        }

        .price-box.operator-price .price-value {
            color: #C79493;
        }

        .appointment-edit-modal .modal-footer {
            border-top: 1px solid #f2eeee;
            padding: 1rem 1.5rem;
        }

        #saveOperatorPriceBtn {
            background: #C79493;
            border: none;
            border-radius: .7rem;
            padding: .65rem 1.5rem;
        }

        #saveOperatorPriceBtn:hover {
            background: #b77f7e;
        }

        .persian-input-hint {
            display: block;
            color: #999;
            font-size: .78rem;
            margin-top: 5px;
        }
    </style>
@endsection

@section('body')
    <div class="col px-0 px-lg-5">
        <div class="row mt-4 p-2 rounded-4 shadow bg-white">
            <div class="clearfix mt-2">
                <h5 class="float-end">تقویم کاری آرایشگر</h5>
            </div>

            <div class="row g-0">
                <div class="calendar-wrapper p-0">

                    <div class="calendar-header d-flex flex-wrap align-items-center justify-content-between">
                        <div class="d-flex justify-content-between align-items-center gap-3">
                            <button class="today-btn" id="todayBtn">
                                <i class="fas fa-calendar-check me-1"></i>
                                امروز
                            </button>

                            <button id="prevWeek">
                                <i class="fas fa-chevron-right ms-1"></i>
                                هفته قبل
                            </button>

                            <button id="nextWeek">
                                هفته بعد
                                <i class="fas fa-chevron-left me-1"></i>
                            </button>
                        </div>
                    </div>

                    <div class="week-days" id="weekDaysContainer"></div>

                    <div class="daily-view clearfix" id="dailyView">
                        <div class="hour-label-column" id="hourLabels"></div>

                        <div class="hour-grid" id="hourGrid">
                            <div class="hour-slots-container" id="hourSlotsContainer"></div>
                            <div class="events-layer" id="eventsLayer"></div>
                        </div>
                    </div>

                </div>

                {{-- مودال ثبت مرخصی --}}
                <div class="modal fade" id="eventModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">

                            <div class="modal-header">
                                <h5 class="modal-title">رویداد جدید</h5>

                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                    aria-label="Close">
                                </button>
                            </div>

                            <form id="eventForm" action="" method="POST">
                                @csrf

                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label for="eventTitle" class="form-label">عنوان</label>

                                        <input type="text" class="form-control persian-only" id="eventTitle"
                                            placeholder="مثلاً جلسه تیم" required>
                                        <small class="persian-input-hint">لطفاً فقط حروف فارسی وارد کنید.</small>
                                    </div>

                                    <div class="row">
                                        <div class="col-6">
                                            <label class="form-label">ساعت شروع</label>
                                            <select class="form-select" id="startHour"></select>
                                        </div>

                                        <div class="col-6">
                                            <label class="form-label">ساعت پایان</label>
                                            <select class="form-select" id="endHour"></select>
                                        </div>
                                    </div>

                                    <div class="text-muted mt-2 small" id="dateHint"></div>
                                </div>

                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                        انصراف
                                    </button>

                                    <button type="button" class="btn btn-primary" id="saveEventBtn">
                                        ذخیره
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- مودال ویرایش قیمت نوبت --}}
                <div class="modal fade appointment-edit-modal" id="appointmentEditModal" tabindex="-1" aria-hidden="true">

                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">

                            <div class="modal-header">
                                <h5 class="modal-title">
                                    <i class="fas fa-edit me-2"></i>
                                    ویرایش اطلاعات نوبت
                                </h5>

                                <button type="button" class="btn-close" data-bs-dismiss="modal">
                                </button>
                            </div>

                            <div class="modal-body">

                                <div class="mb-3">
                                    <label class="form-label">نام مشتری</label>

                                    <input type="text" id="editCustomerName" class="form-control readonly-field" readonly>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">شماره موبایل</label>

                                    <input type="text" id="editCustomerMobile" class="form-control readonly-field" readonly>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">خدمت</label>

                                    <input type="text" id="editServiceName" class="form-control readonly-field" readonly>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">ساعت نوبت</label>

                                    <input type="text" id="editAppointmentTime" class="form-control readonly-field"
                                        readonly>
                                </div>

                                <div class="row g-3 mb-3">
                                    <div class="col-6">
                                        <div class="price-box">
                                            <div class="price-title">قیمت مدیر</div>

                                            <div class="price-value" id="editAdminPrice">
                                                ۰ تومان
                                            </div>

                                            <small class="text-muted">غیرقابل ویرایش</small>
                                        </div>
                                    </div>

                                    <div class="col-6">
                                        <div class="price-box operator-price">
                                            <div class="price-title">قیمت آرایشگر</div>

                                            <div class="price-value" id="editOperatorPricePreview">
                                                ۰ تومان
                                            </div>

                                            <small class="text-muted">قابل ویرایش</small>
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <label class="form-label">قیمت آرایشگر (تومان)</label>

                                    <input type="number" min="0" id="editOperatorPrice" class="form-control"
                                        placeholder="قیمت موردنظر را وارد کنید">
                                </div>

                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                                    انصراف
                                </button>

                                <button type="button" class="btn btn-primary" id="saveOperatorPriceBtn">
                                    <i class="fas fa-save me-1"></i>
                                    ذخیره تغییرات
                                </button>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection

@section('javaScript')
    <script src="{{ asset('date/jalalinone.js') }}"></script>
    <script src="{{ asset('date/jalalintwo.js') }}"></script>
    <script src="{{ asset('script/jQuery.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        moment.loadPersian({
            usePersianDigits: false
        });

        console.log(moment().format('jYYYY/jMM/jDD'));
    </script>

    <script>
        $(document).ready(function () {

            const esc = s => $('<div>').text(s ?? '').html();

            // جلوگیری از ورود حروف انگلیسی در ورودی‌های فارسی
            $(document).on('input', '.persian-only', function () {
                const value = $(this).val();
                const filtered = value.replace(/[A-Za-z]/g, '');

                if (value !== filtered) {
                    $(this).val(filtered);
                }
            });

            let workHours = [];
            let reservations = [];
            let timeOffs = [];

            let currentSaturday = getSaturday(new Date());
            let selectedDate = new Date();

            // -----------------------------------------
            // توابع تاریخ
            // -----------------------------------------

            function getSaturday(baseDate) {
                let d = new Date(baseDate);

                d.setHours(0, 0, 0, 0);

                let day = d.getDay();
                let diffToSat = (day + 1) % 7;

                d.setDate(d.getDate() - diffToSat);

                return d;
            }

            function getWeekDays(sat) {
                let days = [];

                for (let i = 0; i < 7; i++) {
                    let d = new Date(sat);

                    d.setDate(sat.getDate() + i);

                    days.push(d);
                }

                return days;
            }

            const persianWeekdays = [
                'شنبه',
                'یکشنبه',
                'دوشنبه',
                'سه‌شنبه',
                'چهارشنبه',
                'پنجشنبه',
                'جمعه'
            ];

            // -----------------------------------------
            // نمایش روزهای هفته
            // -----------------------------------------

            function renderWeekDays() {

                let weekDays = getWeekDays(currentSaturday);
                let html = '';

                weekDays.forEach(day => {

                    let m = moment(day);
                    m.locale('fa');

                    let activeClass = moment(day).isSame(selectedDate, 'day') ?
                        'active' : '';

                    let dayIndex = (day.getDay() + 1) % 7;

                    let hasWork = workHours.some(w =>
                        Number(w.day_of_week) === dayIndex
                    );

                    let disabledClass = hasWork ? '' : 'disabled';

                    let dayName = m.format('dddd');
                    let dayDate = m.format('jDD');
                    let month = m.format('jMM');

                    html += `
                            <button class="day-card ${activeClass} ${disabledClass}"
                                data-date="${moment(day).toISOString()}">

                                <div class="day-name">${dayName}</div>

                                <div class="day-date">${month}/${dayDate}</div>
                            </button>
                        `;
                });

                $('#weekDaysContainer').html(html);
            }

            // -----------------------------------------
            // نمایش ساعت‌ها
            // -----------------------------------------

            function renderHourLabels() {

                let dayIndex = (selectedDate.getDay() + 1) % 7;

                let dayWork = workHours.find(w =>
                    Number(w.day_of_week) === dayIndex
                );

                if (!dayWork) {
                    $('#hourLabels').html('');
                    return;
                }

                let startHour = parseInt(dayWork.start_time.split(':')[0]);
                let endHour = parseInt(dayWork.end_time.split(':')[0]);

                let labels = '';

                for (let h = startHour; h < endHour; h++) {
                    labels += `
                            <div class="hour-label">
                                ${h.toString().padStart(2, '0')}:00
                            </div>
                        `;
                }

                $('#hourLabels').html(labels);
            }

            // -----------------------------------------
            // نمایش اسلات‌های ساعت
            // -----------------------------------------

            function renderHourSlots() {

                let dayIndex = (selectedDate.getDay() + 1) % 7;

                let dayWork = workHours.find(w =>
                    Number(w.day_of_week) === dayIndex
                );

                let slots = '';

                if (!dayWork) {
                    $('#hourSlotsContainer').html(
                        '<div class="text-center mt-4">این روز تعطیل است</div>'
                    );

                    return;
                }

                let startHour = parseInt(dayWork.start_time.split(':')[0]);
                let endHour = parseInt(dayWork.end_time.split(':')[0]);

                for (let h = startHour; h < endHour; h++) {
                    slots += `<div class="hour-slot" data-hour="${h}"></div>`;
                }

                $('#hourSlotsContainer').html(slots);
            }

            // -----------------------------------------
            // نمایش رویدادهای روز
            // -----------------------------------------

            function renderEventsForDay() {

                $('#eventsLayer').empty();

                let dayIndex = (selectedDate.getDay() + 1) % 7;

                let dayWork = workHours.find(w =>
                    Number(w.day_of_week) === dayIndex
                );

                if (!dayWork) return;

                let workStartHour = parseInt(dayWork.start_time.split(':')[0]);

                let dayStr = moment(selectedDate).format('YYYY-MM-DD');

                // رزروها
                let dayReservations = reservations.filter(r =>
                    moment(r.start_at).format('YYYY-MM-DD') === dayStr
                );

                dayReservations.forEach(r => {

                    const serviceName = (r.services ?? [])
                        .map(s => s?.organ_service?.service?.name)
                        .filter(Boolean)
                        .join('، ') || '—';

                    renderBlock(
                        r.start_at,
                        r.end_at,
                        workStartHour,
                        'reserved',
                        'رزرو شده توسط : ' +
                        esc(r.costumer?.name ?? 'نامشخص') +
                        '؛ بابت خدمت : ' +
                        esc(serviceName),
                        r.id
                    );
                });

                // مرخصی‌ها
                let dayTimeOffs = timeOffs.filter(t =>
                    moment(t.start_at).format('YYYY-MM-DD') === dayStr
                );

                dayTimeOffs.forEach(t => {

                    renderBlock(
                        t.start_at,
                        t.end_at,
                        workStartHour,
                        'timeoff',
                        esc(t.reason || 'مرخصی')
                    );
                });
            }

            // -----------------------------------------
            // ساخت بلوک رویداد
            // -----------------------------------------

            function renderBlock(start_at, end_at, workStartHour, cssClass, title, eventId = null) {

                let startMoment = moment(start_at);
                let endMoment = moment(end_at);

                let startHour = startMoment.hour() + startMoment.minute() / 60;
                let endHour = endMoment.hour() + endMoment.minute() / 60;

                let relativeStart = startHour - workStartHour;
                let relativeEnd = endHour - workStartHour;

                const HOUR_HEIGHT = 60;

                let top = relativeStart * HOUR_HEIGHT;
                let height = (relativeEnd - relativeStart) * HOUR_HEIGHT;

                let $eventDiv = $('<div class="event-block"></div>');

                $eventDiv.addClass(cssClass);

                $eventDiv.css({
                    top: top + 'px',
                    height: height + 'px'
                });

                if (eventId) {
                    $eventDiv.attr('data-event-id', eventId);
                }

                $eventDiv.html(`<div class="event-title">${title}</div>`);

                $('#eventsLayer').append($eventDiv);
            }

            // -----------------------------------------
            // رندر نمای روزانه
            // -----------------------------------------

            function renderDailyView() {
                renderHourLabels();
                renderHourSlots();
                renderEventsForDay();
            }

            // -----------------------------------------
            // دریافت اطلاعات تقویم
            // -----------------------------------------

            function refreshView() {

                let weekDays = getWeekDays(currentSaturday);

                let start = moment(weekDays[0]).format('YYYY-MM-DD');
                let end = moment(weekDays[6]).format('YYYY-MM-DD');

                $.get('/dashboard/calendar-data', {
                    start: start,
                    end: end
                }, function (res) {

                    workHours = res.work_hours || [];
                    reservations = res.reservations || [];
                    timeOffs = res.time_offs || [];

                    renderWeekDays();
                    renderDailyView();

                }).fail(function (err) {
                    console.log(err);

                    Swal.fire({
                        icon: 'error',
                        title: 'خطا',
                        text: 'دریافت اطلاعات تقویم با مشکل مواجه شد.',
                        confirmButtonColor: '#C79493'
                    });
                });
            }

            // -----------------------------------------
            // انتخاب بازه با موس
            // -----------------------------------------

            let dragging = false;
            let dragStartHour = null;
            let dragEndHour = null;

            function clearSelectionHighlight() {
                $('.hour-slot').removeClass('selected');
            }

            function highlightRange(start, end) {

                let min = Math.min(start, end);
                let max = Math.max(start, end);

                $('.hour-slot').each(function () {

                    let h = $(this).data('hour');

                    if (h >= min && h <= max) {
                        $(this).addClass('selected');
                    } else {
                        $(this).removeClass('selected');
                    }
                });
            }

            // -----------------------------------------
            // مودال ثبت مرخصی
            // -----------------------------------------

            let modal = new bootstrap.Modal(
                document.getElementById('eventModal')
            );

            let selectedStartHour = null;
            let selectedEndHour = null;

            function openModalWithRange(startH, endH) {

                let minH = Math.min(startH, endH);
                let maxH = Math.max(startH, endH);

                selectedStartHour = minH;
                selectedEndHour = maxH + 1;

                let startSelect = $('#startHour').empty();
                let endSelect = $('#endHour').empty();

                for (let h = 0; h < 24; h++) {

                    let hourStr = h.toString().padStart(2, '0') + ':00';

                    startSelect.append(`
                            <option value="${h}" ${h === minH ? 'selected' : ''}>
                                ${hourStr}
                            </option>
                        `);

                    endSelect.append(`
                            <option value="${h + 1}" ${h + 1 === maxH + 1 ? 'selected' : ''}>
                                ${(h + 1).toString().padStart(2, '0')}:00
                            </option>
                        `);
                }

                let d = moment(selectedDate);
                d.locale('fa');

                $('#dateHint').text(
                    `تاریخ: ${d.format('jYYYY/jMM/jDD')}`
                );

                modal.show();
            }

            // -----------------------------------------
            // درگ روی ساعت‌ها
            // -----------------------------------------

            $('#hourSlotsContainer')

                .on('mousedown', '.hour-slot', function (e) {

                    e.preventDefault();

                    dragging = true;

                    dragStartHour = $(this).data('hour');
                    dragEndHour = dragStartHour;

                    clearSelectionHighlight();

                    $(this).addClass('selected');
                })

                .on('mouseenter', '.hour-slot', function () {

                    if (!dragging) return;

                    dragEndHour = $(this).data('hour');

                    highlightRange(dragStartHour, dragEndHour);
                });

            $(window).on('mouseup', function () {

                if (!dragging || dragStartHour === null || dragEndHour === null) {
                    return;
                }

                let minHour = Math.min(dragStartHour, dragEndHour);
                let maxHour = Math.max(dragStartHour, dragEndHour);

                function isBlockedByTimeOff(startH, endH) {

                    let startMoment = moment(selectedDate).hour(startH);
                    let endMoment = moment(selectedDate).hour(endH + 1);

                    return timeOffs.some(t => {

                        let tStart = moment(t.start_at);
                        let tEnd = moment(t.end_at);

                        return startMoment.isBefore(tEnd) &&
                            endMoment.isAfter(tStart);
                    });
                }

                if (isBlockedByTimeOff(minHour, maxHour)) {

                    Swal.fire({
                        icon: 'warning',
                        title: 'بازه غیرمجاز',
                        text: 'این بازه در مرخصی قرار دارد.',
                        confirmButtonColor: '#C79493'
                    });

                    clearSelectionHighlight();

                } else {
                    openModalWithRange(dragStartHour, dragEndHour);
                }

                dragging = false;
                dragStartHour = null;
                dragEndHour = null;
            });

            // -----------------------------------------
            // ذخیره مرخصی
            // -----------------------------------------

            $('#saveEventBtn').on('click', function () {

                let reason = $('#eventTitle').val().trim();

                if (!reason) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'عنوان الزامی است',
                        confirmButtonColor: '#C79493'
                    });

                    return;
                }

                let startHourVal = parseInt($('#startHour').val());
                let endHourVal = parseInt($('#endHour').val());

                if (endHourVal <= startHourVal) {

                    Swal.fire({
                        icon: 'warning',
                        title: 'ساعت نامعتبر',
                        text: 'ساعت پایان باید بعد از شروع باشد.',
                        confirmButtonColor: '#C79493'
                    });

                    return;
                }

                let startMoment = moment(selectedDate)
                    .hour(startHourVal)
                    .minute(0)
                    .second(0);

                let endMoment = moment(selectedDate)
                    .hour(endHourVal)
                    .minute(0)
                    .second(0);

                $.ajax({
                    url: '{{ route('time_off') }}',
                    method: 'POST',

                    data: {
                        start_at: startMoment.format('YYYY-MM-DD HH:mm:ss'),
                        end_at: endMoment.format('YYYY-MM-DD HH:mm:ss'),
                        reason: reason,
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },

                    success: function (res) {

                        modal.hide();

                        $('#eventTitle').val('');

                        refreshView();
                    },

                    error: function (err) {

                        Swal.fire({
                            icon: 'error',
                            title: 'خطا در ثبت مرخصی',
                            confirmButtonColor: '#C79493'
                        });

                        console.log(err);
                    }
                });
            });

            $('#eventModal').on('hidden.bs.modal', function () {
                clearSelectionHighlight();
            });

            // -----------------------------------------
            // انتخاب روز
            // -----------------------------------------

            $(document).on('click', '.day-card', function () {

                let dateStr = $(this).data('date');

                selectedDate = new Date(dateStr);

                renderWeekDays();
                renderDailyView();
            });

            // -----------------------------------------
            // هفته قبل و بعد
            // -----------------------------------------

            $('#prevWeek').click(function () {

                currentSaturday.setDate(
                    currentSaturday.getDate() - 7
                );

                if (
                    selectedDate < currentSaturday ||
                    selectedDate > getWeekDays(currentSaturday)[6]
                ) {
                    selectedDate = new Date(currentSaturday);
                }

                refreshView();
            });

            $('#nextWeek').click(function () {

                currentSaturday.setDate(
                    currentSaturday.getDate() + 7
                );

                if (
                    selectedDate < currentSaturday ||
                    selectedDate > getWeekDays(currentSaturday)[6]
                ) {
                    selectedDate = new Date(currentSaturday);
                }

                refreshView();
            });

            // -----------------------------------------
            // امروز
            // -----------------------------------------

            $('#todayBtn').click(function () {

                let today = new Date();

                currentSaturday = getSaturday(today);
                selectedDate = today;

                refreshView();
            });

            // -----------------------------------------
            // ویرایش قیمت نوبت
            // -----------------------------------------

            let selectedReservation = null;

            const appointmentEditModal = new bootstrap.Modal(
                document.getElementById('appointmentEditModal')
            );

            function formatPrice(price) {
                return Number(price || 0).toLocaleString('fa-IR') + ' تومان';
            }

            function openAppointmentEditModal(r) {

                selectedReservation = r;

                const serviceNames = (r.services ?? [])
                    .map(s => s?.organ_service?.service?.name)
                    .filter(Boolean)
                    .join('، ') || '—';

                $('#editCustomerName').val(
                    r.costumer?.name ?? 'نامشخص'
                );

                $('#editCustomerMobile').val(
                    r.costumer?.mobile ?? '-'
                );

                $('#editServiceName').val(serviceNames);

                $('#editAppointmentTime').val(
                    moment(r.start_at).format('HH:mm') +
                    ' تا ' +
                    moment(r.end_at).format('HH:mm')
                );

                const adminPrice = Number(
                    r.admin_price ?? r.total_price ?? 0
                );

                const operatorPrice = Number(
                    r.oprator_price ?? 0
                );

                $('#editAdminPrice').text(
                    formatPrice(adminPrice)
                );

                $('#editOperatorPrice').val(operatorPrice);

                $('#editOperatorPricePreview').text(
                    formatPrice(operatorPrice)
                );

                appointmentEditModal.show();
            }

            // پیش‌نمایش قیمت آرایشگر
            $('#editOperatorPrice').on('input', function () {

                $('#editOperatorPricePreview').text(
                    formatPrice($(this).val())
                );
            });

            // ذخیره قیمت آرایشگر
            $('#saveOperatorPriceBtn').on('click', function () {

                const price = $('#editOperatorPrice').val();

                if (
                    price === '' ||
                    Number(price) < 0 ||
                    !Number.isFinite(Number(price))
                ) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'قیمت نامعتبر',
                        text: 'لطفاً قیمت معتبر وارد کنید.',
                        confirmButtonColor: '#C79493'
                    });

                    return;
                }

                if (!selectedReservation) return;

                const btn = $(this);

                btn.prop('disabled', true)
                    .html('<i class="fas fa-spinner fa-spin me-1"></i> در حال ذخیره...');

                $.ajax({
                    url: `/dashboard/salon-calendar/update/${selectedReservation.id}`,
                    method: 'POST',

                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        'Accept': 'application/json'
                    },

                    data: {
                        oprator_price: price,
                        start_at: moment(selectedReservation.start_at).format(
                            'YYYY-MM-DD HH:mm:ss'),
                        end_at: moment(selectedReservation.end_at).format('YYYY-MM-DD HH:mm:ss')
                    },

                    success: function (res) {

                        appointmentEditModal.hide();

                        Swal.fire({
                            icon: 'success',
                            title: 'ذخیره شد',
                            text: 'قیمت آرایشگر با موفقیت به‌روزرسانی شد.',
                            confirmButtonColor: '#C79493'
                        });

                        refreshView();
                    },

                    error: function (xhr) {

                        let message = xhr.responseJSON?.message ||
                            'ذخیره قیمت با خطا مواجه شد.';

                        if (xhr.responseJSON?.errors) {
                            message = Object.values(xhr.responseJSON.errors)
                                .flat()
                                .join('\n');
                        }

                        Swal.fire({
                            icon: 'error',
                            title: 'خطا',
                            text: message,
                            confirmButtonColor: '#C79493'
                        });

                    },

                    complete: function () {

                        btn.prop('disabled', false)
                            .html('<i class="fas fa-save me-1"></i> ذخیره تغییرات');
                    }
                });
            });

            // -----------------------------------------
            // کلیک روی رزرو و نمایش جزئیات
            // -----------------------------------------

            $(document).on('click', '.event-block', function () {

                const eventId = $(this).data('event-id');

                if (!eventId) {

                    Swal.fire({
                        icon: 'info',
                        title: 'مرخصی',
                        text: 'این بازه به‌عنوان مرخصی ثبت شده است',
                        confirmButtonText: 'باشه',
                        confirmButtonColor: '#C79493'
                    });

                    return;
                }

                const r = reservations.find(x => x.id == eventId);

                if (!r) return;

                const serviceNames = (r.services ?? [])
                    .map(s => s?.organ_service?.service?.name)
                    .filter(Boolean)
                    .join('، ') || '—';

                const statusText = {
                    pending: 'در انتظار پرداخت',
                    paid: 'پرداخت‌شده',
                    done: 'انجام شده',
                    canceled: 'لغو شده'
                }[r.status] || r.status || 'نامشخص';

                const adminPrice = Number(
                    r.admin_price ?? r.total_price ?? 0
                );

                const operatorPrice = Number(
                    r.oprator_price ?? 0
                );

                Swal.fire({

                    title: false,

                    html: `
                            <div class="swal-appointment-card">

                                <div class="swal-appointment-header">
                                    <div class="swal-avatar">
                                        <i class="fas fa-user"></i>
                                    </div>

                                    <div class="swal-customer-name">
                                        ${esc([r.costumer?.name, r.costumer?.last_name].filter(Boolean).join(' ') || 'نامشخص')}
                                    </div>
                                </div>

                                <div class="swal-appointment-body">

                                    <div class="swal-row">
                                        <i class="fas fa-phone-alt swal-icon"></i>

                                        <span class="swal-label">شماره موبایل</span>

                                        <span class="swal-value" dir="ltr">
                                            ${esc(r.costumer?.mobile ?? '-')}
                                        </span>
                                    </div>

                                    <div class="swal-row">
                                        <i class="fas fa-cut swal-icon"></i>

                                        <span class="swal-label">خدمت</span>

                                        <span class="swal-value">
                                            ${esc(serviceNames)}
                                        </span>
                                    </div>

                                    <div class="swal-row">
                                        <i class="fas fa-clock swal-icon"></i>

                                        <span class="swal-label">ساعت</span>

                                        <span class="swal-value">
                                            ${moment(r.start_at).format('HH:mm')}
                                            -
                                            ${moment(r.end_at).format('HH:mm')}
                                        </span>
                                    </div>

                                    <div class="swal-row">
                                        <i class="fas fa-circle-info swal-icon"></i>

                                        <span class="swal-label">وضعیت</span>

                                        <span class="swal-value">
                                            ${esc(statusText)}
                                        </span>
                                    </div>

                                    <div class="swal-row swal-row-price">
                                        <i class="fas fa-money-bill-wave swal-icon"></i>

                                        <span class="swal-label">قیمت مدیر</span>

                                        <span class="swal-value swal-price">
                                            ${formatPrice(adminPrice)}
                                        </span>
                                    </div>

                                    <div class="swal-row swal-row-price">
                                        <i class="fas fa-wallet swal-icon"></i>

                                        <span class="swal-label">قیمت آرایشگر</span>

                                        <span class="swal-value swal-price">
                                            ${formatPrice(operatorPrice)}
                                        </span>
                                    </div>

                                </div>
                            </div>
                        `,

                    showCancelButton: true,

                    confirmButtonText: '<i class="fas fa-edit me-1"></i> ویرایش',
                    cancelButtonText: 'بستن',

                    confirmButtonColor: '#C79493',
                    cancelButtonColor: '#777',

                    width: 380,
                    padding: '1.5rem',

                    customClass: {
                        popup: 'swal-appointment-popup'
                    }

                }).then(result => {

                    if (result.isConfirmed) {
                        openAppointmentEditModal(r);
                    }

                });
            });

            // -----------------------------------------
            // مقداردهی اولیه
            // -----------------------------------------

            renderHourLabels();

            refreshView();

        });
    </script>
@endsection