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

    <link rel="stylesheet" href="{{ asset('asset/css/calender-organ.css') }}">
    <link rel="stylesheet" href="{{ asset('asset/css/date.css') }}">

    <style>
        .swal2-html-container {

            padding: 0;

        }


        /* نمایش مرتب نوبت‌های هم‌زمان */
        .events-layer {
            pointer-events: none;
        }

        .event-block {
            box-sizing: border-box;
            min-width: 0;
            overflow: hidden;
            pointer-events: auto;
            border-radius: 8px;
        }

        .event-block .event-title {
            overflow: hidden;
            overflow-wrap: anywhere;
            line-height: 1.5;
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 3;
            line-clamp: 3;
            padding: 3px;
            font-size: 11px;
        }

        /* نوبت‌های هم‌زمان */
        .event-block.reserved {
            padding: 3px;
        }

        .swal-appointment-popup {

            border-radius: 1.5rem !important
        }



        .event-block.admin-appointment {

            background: #e8d9ff !important;

            border-right: 4px solid #8054b8 !important;

            color: #59358a !important
        }



        .event-block.admin-appointment .event-title {

            color: #59358a !important
        }

        .event-block.reminder {

            background: #fff3cd !important;

            border-right: 4px solid #d6a323 !important;

            color: #795b12 !important;

            cursor: pointer;

        }

        .event-block.reminder .event-title {

            color: #795b12 !important;

        }



        .swal-appointment-card {

            text-align: right;

            font-family: inherit
        }



        .swal-appointment-header {

            display: flex;

            align-items: center;

            gap: 12px;

            padding-bottom: 1rem;

            margin-bottom: 1rem;

            border-bottom: 1px solid #f0e5e4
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

            flex-shrink: 0
        }



        .swal-customer-name {

            font-size: 1.15rem;

            font-weight: 700;

            color: #333
        }



        .swal-appointment-body {

            display: flex;

            flex-direction: column;

            gap: .9rem
        }



        .swal-row {

            display: flex;

            align-items: center;

            gap: 10px;

            background: #faf5f5;

            padding: .6rem .9rem;

            border-radius: .9rem
        }



        .swal-icon {

            color: #C79493;

            font-size: 1rem;

            width: 20px;

            text-align: center;

            flex-shrink: 0
        }



        .swal-label {

            color: #888;

            font-size: .85rem;

            white-space: nowrap
        }



        .swal-value {

            margin-right: auto;

            font-weight: 600;

            color: #333;

            font-size: .9rem
        }



        .swal-row-price {

            background: #fdeeed
        }



        .swal-price {

            color: #C79493;

            font-size: 1rem;

            font-weight: 700
        }



        .slot-request-indicator {

            position: absolute;

            top: 3px;

            left: 3px;

            z-index: 10;

            border: none;

            border-radius: 20px;

            background: #fff3cd;

            color: #946200;

            font-size: 10px;

            font-weight: 700;

            padding: 3px 7px;

            cursor: pointer;

            display: flex;

            align-items: center;

            gap: 4px;

            box-shadow: 0 1px 5px rgba(0, 0, 0, .12);

            pointer-events: auto
        }



        .slot-request-indicator:hover {

            background: #ffe69c;

            color: #664d03
        }



        .slot-request-indicator i {

            font-size: 10px
        }



        .slot-request-card {

            background: #fffaf0;

            border: 1px solid #f2dfaa;

            border-radius: 12px;

            padding: 12px;

            text-align: right;

            margin-bottom: 10px
        }



        .slot-request-card:last-child {

            margin-bottom: 0
        }



        .slot-request-card-title {

            font-weight: 700;

            font-size: 14px;

            color: #775600;

            margin-bottom: 10px;

            display: flex;

            align-items: center;

            justify-content: space-between
        }



        .slot-request-detail {

            display: flex;

            justify-content: space-between;

            gap: 10px;

            font-size: 12px;

            padding: 6px 0;

            border-top: 1px solid #f2e8ce
        }



        .slot-request-detail span:first-child {

            color: #888;

            white-space: nowrap
        }



        .slot-request-detail span:last-child {

            color: #333;

            font-weight: 600;

            text-align: left;

            word-break: break-word
        }



        .slot-request-description {

            background: #fff;

            border-radius: 8px;

            padding: 9px;

            font-size: 12px;

            line-height: 1.8;

            margin-top: 8px;

            color: #555
        }



        .slot-request-count {

            background: #dc3545;

            color: white;

            border-radius: 50%;

            min-width: 17px;

            height: 17px;

            display: inline-flex;

            justify-content: center;

            align-items: center;

            font-size: 10px
        }
    </style>

@endsection

@section('body')

    <div class="col px-0 px-lg-2">

        <div class="row mt-4 p-2 rounded-4 shadow bg-white">

            <div class="clearfix mt-2">

                <h5 class="float-end">تقویم کاری آرایشگر</h5>

            </div>

            <div class="row g-0">

                <div class="calendar-wrapper">

                    <div class="calendar-header d-flex flex-wrap align-items-center justify-content-between">

                        <div>

                            <button class="today-btn" id="todayBtn"><i class="fas fa-calendar-check me-1"></i>امروز</button>

                            <button id="prevWeek"><i class="fas fa-chevron-right ms-1"></i>هفته قبل</button>

                            <button id="nextWeek">هفته بعد <i class="fas fa-chevron-left me-1"></i></button>

                        </div>

                    </div>

                    <div class="week-days" id="weekDaysContainer"></div>

                    <div class="daily-view" id="dailyView">

                        <div class="stylist-schedule-container">

                            <div class="hour-labels-col" id="hourLabels"></div>

                            <div class="stylists-scroll" id="stylistsScroll">

                                <div class="stylists-wrapper" id="stylistsWrapper"></div>

                            </div>

                        </div>

                    </div>

                </div>

                <div class="modal fade" id="eventModal" tabindex="-1" aria-hidden="true">

                    <div class="modal-dialog">

                        <div class="modal-content">

                            <div class="modal-header">

                                <h5 class="modal-title" id="eventModalTitle">نوبت جدید</h5>

                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                    aria-label="Close"></button>

                            </div>

                            <div class="modal-body">

                                <form id="eventForm">

                                    <div class="mb-3" id="userIdRow">

                                        <label for="customerUserCode" class="form-label">شناسه کاربر <small
                                                class="text-muted">(اختیاری)</small></label>

                                        <input type="tel" inputmode="numeric" class="form-control" id="customerUserCode"
                                            placeholder="اگر مشتری در سایت ثبت‌نام کرده، شناسه‌اش را وارد کنید"
                                            autocomplete="off">

                                        <div id="userLookupResult" class="small mt-1"></div>

                                        <input type="hidden" id="customerUserId">

                                    </div>

                                    <div class="mb-3">

                                        <label for="customerName" class="form-label">نام و نام خانوادگی مشتری</label>

                                        <input type="text" class="form-control" id="customerName"
                                            placeholder="مثلاً ناهید احمدی">

                                    </div>

                                    <div class="mb-3">

                                        <label for="customerMobile" class="form-label">شماره موبایل</label>

                                        <input type="tel" inputmode="numeric" maxlength="11" class="form-control"
                                            id="customerMobile" placeholder="09xxxxxxxxx">

                                    </div>

                                    <div class="mb-3">

                                        <label for="serviceSelect" class="form-label">خدمت</label>

                                        <select class="form-select" id="serviceSelect">

                                            <option value="" selected disabled>انتخاب کنید</option>

                                            @foreach ($organServices as $organService)

                                                <option value="{{ $organService->id }}" data-price="{{ $organService->price }}">

                                                    {{ $organService->service->name }}
                                                </option>

                                            @endforeach

                                        </select>

                                    </div>

                                    <div class="mb-3" id="operatorPriceRow" style="display:none;">

                                        <label for="operatorPrice" class="form-label">مبلغ پیشنهادی ارایشگر (تومان)</label>

                                        <input type="text" inputmode="numeric" class="form-control" id="operatorPrice"
                                            autocomplete="off" placeholder="مبلغ پیشنهادی ارایشگر را وارد کنید">

                                    </div>

                                    <div class="mb-3" id="appointmentPriceRow" style="display:none;">

                                        <label for="appointmentPrice" class="form-label">مبلغ مورد تایید مدیر سالن

                                            (تومان)</label>

                                        <input type="text" inputmode="numeric" class="form-control" id="appointmentPrice"
                                            autocomplete="off" placeholder="مبلغ را وارد کنید">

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

                                    <div class="mb-3" id="nextReminderRow" style="display:none;">
                                        <label for="nextReminderAt" class="form-label">یادآور نوبت بعدی</label>
                                        <input type="text" class="form-control" id="nextReminderAt" autocomplete="off"
                                            placeholder="انتخاب تاریخ یادآور">
                                        <small class="text-muted">تاریخ مراجعه بعدی مشتری را انتخاب کنید.</small>
                                    </div>

                                    @if (!auth()->user()->hasRole('operator'))

                                        <div class="mb-3">

                                            <label for="stylistSelect" class="form-label">آرایشگر</label>

                                            <select class="form-select" id="stylistSelect">

                                                <option value="" selected disabled>انتخاب آرایشگر</option>

                                            </select>

                                        </div>

                                    @endif



                                    <input type="hidden" id="stylistIdInput">

                                </form>

                            </div>

                            <div class="modal-footer">

                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">انصراف</button>

                                <button type="button" class="btn btn-primary" id="saveEventBtn">ذخیره</button>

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
    <script src="https://cdn.jsdelivr.net/npm/persian-date@1.1.0/dist/persian-date.min.js"></script>
    <script src="{{ asset('asset/js/persian-datepicker.min.js') }}"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>

        moment.loadPersian({

            usePersianDigits: false

        });

        $(document).ready(function () {

            let stylists = [],

                events = [],

                timeOffs = [],

                slotRequests = [];

            let currentSaturday = getSaturday(new Date());

            let selectedDate = new Date();

            let editingId = null;

            let userLookupTimer = null;

            const isOperator = @json(auth()->user()->hasRole('operator'));

            const esc = s => $('<div>').text(s ?? '').html();

            const onlyDigits = value => String(value ?? '')

                .replace(/[۰-۹]/g, digit => '۰۱۲۳۴۵۶۷۸۹'.indexOf(digit))

                .replace(/[٠-٩]/g, digit => '٠١٢٣٤٥٦٧٨٩'.indexOf(digit))

                .replace(/\D/g, '');

            const formatNumber = value => {

                const digits = onlyDigits(value);

                return digits ? Number(digits).toLocaleString('en-US') : '';

            };

            const numericValue = selector => onlyDigits($(selector).val());

            $('#appointmentPrice, #operatorPrice').on('input', function () {

                const cursorPosition = this.selectionStart;

                const oldValue = this.value;

                const digitsBeforeCursor = onlyDigits(oldValue.slice(0, cursorPosition)).length;

                this.value = formatNumber(oldValue);

                let newPosition = 0;

                let digitCount = 0;

                while (newPosition < this.value.length && digitCount < digitsBeforeCursor) {

                    if (/\d/.test(this.value[newPosition])) digitCount++;

                    newPosition++;

                }

                this.setSelectionRange(newPosition, newPosition);

            });

            let modal = new bootstrap.Modal(document.getElementById('eventModal'));

            $('#nextReminderAt').persianDatepicker({
                format: 'YYYY/MM/DD',
                autoClose: true,
                initialValue: false,
                persianDigit: false,
                observer: true
            });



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

                    d.setDate(d.getDate() + i);

                    days.push(d);

                }

                return days;

            }

            const persianWeekdays = ['شنبه', 'یکشنبه', 'دوشنبه', 'سه‌شنبه', 'چهارشنبه', 'پنجشنبه', 'جمعه'];



            function toJalaliDisplay(date) {

                return moment(date).format('jD/jM');

            }



            function loadCalendarData() {

                let dateStr = moment(selectedDate).format('YYYY-MM-DD');

                $.get('/dashboard/salon-calendar/data', {

                    date: dateStr

                }, function (res) {

                    stylists = res.stylists || [];

                    events = (res.events || []).map(ev => ({

                        id: ev.id,

                        userId: ev.user_id,

                        cardId: ev.card_id ?? ev.cart_id,

                        title: ev.costumer?.name ?? 'مشتری نامشخص',

                        mobile: ev.costumer?.mobile ?? '-',

                        totalPrice: ev.total_price ?? 0,

                        operatorPrice: ev.oprator_price ?? 0,

                        price: ev.total_price ?? 0,

                        status: ev.status,

                        trackingCode: ev.tracking_code,

                        organServiceId: ev.services?.[0]?.organ_service_id ?? null,

                        serviceNames: (ev.services ?? []).map(s => s?.organ_service?.service

                            ?.name).filter(Boolean).join('، ') || '—',

                        stylistId: ev.operator_id,

                        nextReminderAt: ev.next_reminder_at ?? null,

                        start: new Date(String(ev.start_at).replace(' ', 'T')),

                        end: new Date(String(ev.end_at).replace(' ', 'T'))

                    }));

                    timeOffs = (res.time_offs || []).map(t => ({

                        id: t.id,

                        stylistId: t.user_id,

                        start: new Date(t.start_at.replace(' ', 'T')),

                        end: new Date(t.end_at.replace(' ', 'T'))

                    }));

                    slotRequests = (res.slot_requests || []).map(r => ({

                        id: r.id,

                        userId: r.user_id,

                        customerName: r.user?.name ?? 'کاربر نامشخص',

                        customerMobile: r.user?.mobile ?? '-',

                        stylistId: r.operator_id,

                        stylistName: r.operator?.name ?? '-',

                        serviceName: r.organ_service?.service?.name ?? '-',

                        organServiceId: r.organ_service_id,

                        description: r.description ?? '-',

                        status: r.status,

                        start: new Date(r.start_at.replace(' ', 'T')),

                        end: new Date(r.end_at.replace(' ', 'T'))

                    }));

                    renderStylistColumns();

                });

            }



            function renderWeekDays() {

                let weekDays = getWeekDays(currentSaturday);

                let html = '';

                weekDays.forEach((day, index) => {

                    let activeClass = day.toDateString() === selectedDate.toDateString() ? 'active' : '';

                    let dayName = persianWeekdays[index];

                    let jalaliDay = moment(day).format('jD');

                    let jalaliMonth = moment(day).format('jM');

                    html +=

                        `<button class="day-card ${activeClass}" data-date="${day.toISOString()}"><div class="day-name">${dayName}</div><div class="day-date">${jalaliDay}/${jalaliMonth}</div></button>`;

                });

                $('#weekDaysContainer').html(html);

            }



            function renderHourLabels() {

                let labels = '';

                for (let h = 0; h < 24; h++) labels +=

                    `<div class="hour-label">${h.toString().padStart(2, '0')}:00</div>`;

                $('#hourLabels').html(labels);

            }



            function getRequestsForEvent(ev) {

                return slotRequests.filter(req => {

                    if (req.stylistId != ev.stylistId) return false;

                    return req.start < ev.end && req.end > ev.start;

                });

            }



            function renderStylistColumns() {

                let wrapper = $('#stylistsWrapper');

                wrapper.empty();

                stylists.forEach(stylist => {

                    let colHtml =

                        `<div class="stylist-column" data-stylist-id="${stylist.id}"><div class="stylist-header">${esc(stylist.name)}</div><div class="stylist-grid" data-stylist-id="${stylist.id}"><div class="hour-slots-container" style="position:relative;height:100%;"></div><div class="events-layer" style="position:absolute;top:0;right:0;left:0;bottom:0;pointer-events:none;"></div></div></div>`;

                    let $col = $(colHtml);

                    wrapper.append($col);

                    let $slotsContainer = $col.find('.hour-slots-container');

                    for (let h = 0; h < 24; h++) $slotsContainer.append(

                        `<div class="hour-slot" data-hour="${h}"></div>`);

                    renderEventsForStylist(stylist.id, $col.find('.events-layer'));

                });

            }
function renderEventsForStylist(stylistId, $eventsLayer) {

    $eventsLayer.empty();

    let dayStart = new Date(selectedDate);
    dayStart.setHours(0, 0, 0, 0);

    let dayEnd = new Date(selectedDate);
    dayEnd.setHours(23, 59, 59, 999);

    // نوبت‌های آرایشگر در روز انتخاب‌شده
    let stylistEvents = events
        .filter(ev =>
            ev.stylistId == stylistId &&
            ev.start >= dayStart &&
            ev.start <= dayEnd
        )
        .sort((a, b) => a.start - b.start);

    /*
     * تقسیم نوبت‌ها به گروه‌هایی که با یکدیگر
     * تداخل زمانی دارند.
     */
    let groups = [];

    stylistEvents.forEach(ev => {

        let lastGroup = groups[groups.length - 1];

        if (!lastGroup || ev.start >= lastGroup.end) {

            groups.push({
                events: [ev],
                end: ev.end
            });

        } else {

            lastGroup.events.push(ev);

            if (ev.end > lastGroup.end) {
                lastGroup.end = ev.end;
            }
        }
    });

    // رسم نوبت‌ها در ستون‌های جداگانه
    groups.forEach(group => {

        let laneEnds = [];
        let layouts = [];

        group.events.forEach(ev => {

            // پیدا کردن اولین ستون آزاد
            let lane = laneEnds.findIndex(
                endTime => endTime <= ev.start
            );

            if (lane === -1) {
                lane = laneEnds.length;
            }

            laneEnds[lane] = ev.end;

            layouts.push({
                event: ev,
                lane: lane
            });
        });

        const laneCount = laneEnds.length;

        layouts.forEach(item => {

            let requests = getRequestsForEvent(item.event);

            renderBlock(
                item.event,
                $eventsLayer,
                'reserved',
                item.event.title,
                item.event.serviceNames,
                requests,
                {
                    lane: item.lane,
                    laneCount: laneCount
                }
            );
        });
    });

    // یادآورهای نوبت
    const selectedDay = moment(selectedDate).format('YYYY-MM-DD');

    events.filter(ev => {

        if (ev.stylistId != stylistId || !ev.nextReminderAt) {
            return false;
        }

        const reminderDay = moment(ev.nextReminderAt).format('YYYY-MM-DD');
        const appointmentDay = moment(ev.start).format('YYYY-MM-DD');

        return reminderDay === selectedDay &&
            appointmentDay !== selectedDay;

    }).forEach(ev => {

        const reminderStart = new Date(selectedDate);
        reminderStart.setHours(9, 0, 0, 0);

        const reminderEnd = new Date(selectedDate);
        reminderEnd.setHours(9, 30, 0, 0);

        renderBlock(
            { ...ev, start: reminderStart, end: reminderEnd },
            $eventsLayer,
            'reminder',
            'یادآور: ' + ev.title,
            ev.serviceNames
        );
    });

    // مرخصی‌ها
    let stylistTimeOffs = timeOffs.filter(t =>
        t.stylistId == stylistId &&
        t.start >= dayStart &&
        t.start <= dayEnd
    );

    stylistTimeOffs.forEach(t => {

        renderBlock({
            start: t.start,
            end: t.end,
            id: null
        }, $eventsLayer, 'timeoff', 'مرخصی');

    });
}
function renderBlock(
    eventData,
    $layer,
    cssClass,
    title,
    service = '',
    requests = [],
    layout = null
) {
                const startHour = eventData.start.getHours() + eventData.start.getMinutes() / 60;

                const endHour = eventData.end.getHours() + eventData.end.getMinutes() / 60;

                const $eventDiv = $('<div class="event-block"></div>');

                $eventDiv.addClass(cssClass);

                if (cssClass === 'reserved' && eventData.cardId == null) $eventDiv.addClass('admin-appointment');

                $eventDiv.attr('data-event-id', eventData.id ?? '');

$eventDiv.css({

    top: (startHour * 60) + 'px',

    height: ((endHour - startHour) * 60) + 'px',

    right: layout
        ? `calc(${layout.lane * 100 / layout.laneCount}% + 2px)`
        : '0',

    left: 'auto',

    width: layout
        ? `calc(${100 / layout.laneCount}% - 4px)`
        : '100%',

    zIndex: layout ? 5 + layout.lane : 2

});
                const serviceText = service.length > 1 ? '; خدمت :' + esc(service) : '';

                let requestButton = '';

                if (requests.length > 0) requestButton =

                    `<button type="button" class="slot-request-indicator" data-event-id="${eventData.id}" title="مشاهده درخواست‌های این نوبت"><i class="fas fa-bell"></i> درخواست جدید <span class="slot-request-count">${requests.length}</span></button>`;

                $eventDiv.html(`${requestButton}<div class="event-title">${esc(title)}${serviceText}</div>`);

                $layer.append($eventDiv);

            }



            function renderAllEvents() {

                $('.stylist-column').each(function () {

                    let stylistId = $(this).data('stylist-id');

                    let $eventsLayer = $(this).find('.events-layer');

                    renderEventsForStylist(stylistId, $eventsLayer);

                });

            }



            function clearSelectionHighlights() {

                $('.hour-slot').removeClass('selected');

            }



            function showSlotRequests(ev) {

                const requests = getRequestsForEvent(ev);

                if (!requests.length) {

                    Swal.fire({

                        icon: 'info',

                        title: 'درخواستی وجود ندارد',

                        text: 'برای این نوبت درخواست جدیدی ثبت نشده است.',

                        confirmButtonText: 'باشه',

                        confirmButtonColor: '#C79493'

                    });

                    return;

                }

                let html =

                    `<div class="text-muted small mb-3 text-center">${requests.length} درخواست برای این نوبت ثبت شده است.</div>`;

                requests.forEach((req, index) => {

                    html +=

                        `<div class="slot-request-card"><div class="slot-request-card-title"><span>درخواست شماره ${index + 1}</span><span class="badge bg-warning text-dark">در انتظار بررسی</span></div><div class="slot-request-detail"><span>نام درخواست‌دهنده</span><span>${esc(req.customerName)}</span></div><div class="slot-request-detail"><span>شماره موبایل</span><span>${esc(req.customerMobile)}</span></div><div class="slot-request-detail"><span>آرایشگر</span><span>${esc(req.stylistName)}</span></div><div class="slot-request-detail"><span>خدمت درخواستی</span><span>${esc(req.serviceName)}</span></div><div class="slot-request-detail"><span>ساعت درخواست</span><span dir="ltr">${moment(req.start).format('HH:mm')} - ${moment(req.end).format('HH:mm')}</span></div><div class="slot-request-description"><strong>توضیحات:</strong><div class="mt-1">${esc(req.description)}</div></div></div>`;

                });

                Swal.fire({

                    title: 'درخواست‌های این نوبت',

                    html: html,

                    width: 500,

                    confirmButtonText: 'بستن',

                    confirmButtonColor: '#C79493',

                    customClass: {

                        popup: 'swal-appointment-popup'

                    }

                });

            }

            let dragState = {

                active: false,

                stylistId: null,

                startHour: null,

                endHour: null

            };

            $('#stylistsWrapper').on('mousedown', '.hour-slot', function (e) {

                e.preventDefault();

                let $slot = $(this);

                let $column = $slot.closest('.stylist-column');

                let stylistId = $column.data('stylist-id');

                let hour = $slot.data('hour');

                dragState.active = true;

                dragState.stylistId = stylistId;

                dragState.startHour = hour;

                dragState.endHour = hour;

                clearSelectionHighlights();

                $slot.addClass('selected');

            }).on('mouseenter', '.hour-slot', function () {

                if (!dragState.active) return;

                let $slot = $(this);

                let $column = $slot.closest('.stylist-column');

                let stylistId = $column.data('stylist-id');

                if (stylistId !== dragState.stylistId) return;

                let hour = $slot.data('hour');

                dragState.endHour = hour;

                let min = Math.min(dragState.startHour, dragState.endHour);

                let max = Math.max(dragState.startHour, dragState.endHour);

                $column.find('.hour-slot').each(function () {

                    let h = $(this).data('hour');

                    if (h >= min && h <= max) $(this).addClass('selected');

                    else $(this).removeClass('selected');

                });

            });

            $(window).on('mouseup', function () {

                if (!dragState.active) return;



                function isBlockedByTimeOff(stylistId, startH, endH) {

                    let startMoment = moment(selectedDate).hour(startH);

                    let endMoment = moment(selectedDate).hour(endH + 1);

                    return timeOffs.some(t => {

                        if (t.stylistId != stylistId) return false;

                        let tStart = moment(t.start);

                        let tEnd = moment(t.end);

                        return startMoment.isBefore(tEnd) && endMoment.isAfter(tStart);

                    });

                }

                if (isBlockedByTimeOff(dragState.stylistId, dragState.startHour, dragState.endHour)) {

                    alert('این بازه در مرخصی قرار دارد');

                    clearSelectionHighlights();

                } else {

                    openModalWithRange(dragState.stylistId, dragState.startHour, dragState.endHour);

                }

                dragState.active = false;

                dragState.stylistId = null;

                dragState.startHour = null;

                dragState.endHour = null;

            });

            $('#eventModal').on('hidden.bs.modal', function () {

                clearSelectionHighlights();

            });

            $(document).on('click', '.day-card', function () {

                let dateStr = $(this).data('date');

                selectedDate = new Date(dateStr);

                renderWeekDays();

                loadCalendarData();

            });

            $('#prevWeek').click(function () {

                currentSaturday.setDate(currentSaturday.getDate() - 7);

                let weekDays = getWeekDays(currentSaturday);

                if (selectedDate < weekDays[0] || selectedDate > weekDays[6]) selectedDate = new Date(

                    currentSaturday);

                renderWeekDays();

                loadCalendarData();

            });

            $('#nextWeek').click(function () {

                currentSaturday.setDate(currentSaturday.getDate() + 7);

                let weekDays = getWeekDays(currentSaturday);

                if (selectedDate < weekDays[0] || selectedDate > weekDays[6]) selectedDate = new Date(

                    currentSaturday);

                renderWeekDays();

                loadCalendarData();

            });

            $('#todayBtn').click(function () {

                let today = new Date();

                currentSaturday = getSaturday(today);

                selectedDate = today;

                renderWeekDays();

                loadCalendarData();

            });

            renderHourLabels();

            renderWeekDays();

            loadCalendarData();



            function fillTimeSelects(startVal, endVal) {

                const startSelect = $('#startHour').empty();

                const endSelect = $('#endHour').empty();

                for (let i = 0; i < 48; i++) {

                    const value = i * .5;

                    const label = String(Math.floor(value)).padStart(2, '0') + ':' + (value % 1 === 0 ? '00' :

                        '30');

                    startSelect.append(

                        `<option value="${value}" ${value === startVal ? 'selected' : ''}>${label}</option>`);

                    endSelect.append(`<option value="${value}" ${value === endVal ? 'selected' : ''}>${label}</option>`);

                }

            }



            function setDateHint(stylistId) {

                const jalaliDate = moment(selectedDate).format('jD jMMMM jYYYY');

                const stylistName = stylists.find(s => s.id == stylistId)?.name ?? '';

                $('#dateHint').text(`تاریخ: ${jalaliDate} - آرایشگر: ${stylistName}`);

            }



            function populateStylistSelect(selectedId = '') {

                if (isOperator) {

                    $('#stylistIdInput').val(selectedId);

                    return;

                }



                const $select = $('#stylistSelect');



                $select.empty();

                $select.append('<option value="" disabled>انتخاب آرایشگر</option>');



                stylists.forEach(stylist => {

                    $select.append(`

                    <option value="${stylist.id}">

                        ${esc(stylist.name)}

                    </option>

                `);

                });



                $select.val(String(selectedId));

                $('#stylistIdInput').val(selectedId);

            }

            $('#stylistSelect').on('change', function () {

                const stylistId = $(this).val();



                $('#stylistIdInput').val(stylistId);

                setDateHint(stylistId);

            });



            function unlockCustomerFields() {

                if ($('#customerUserId').val()) $('#customerName,#customerMobile').val('');

                $('#customerUserId').val('');

                $('#customerName,#customerMobile').prop('readonly', false);

            }



            function resetEventForm() {

                editingId = null;

                $('#eventModalTitle').text('نوبت جدید');

                $('#saveEventBtn').text('ذخیره');

                $('#userIdRow').show();

                $('#customerUserCode,#customerUserId,#customerName,#customerMobile').val('');

                $('#customerName,#customerMobile').prop('readonly', false);

                $('#userLookupResult').empty();

                $('#serviceSelect').val('').prop('disabled', false);

                $('#appointmentPrice').val('').prop('disabled', false);

                $('#appointmentPriceRow').hide();

                $('#operatorPrice').val('').prop('disabled', false);

                $('#operatorPriceRow').hide();

                $('#appointmentPriceRow label').text('مبلغ مورد تایید مدیر سالن (تومان)');

                $('#stylistIdInput').val('');

                $('#nextReminderAt').val('');
                $('#nextReminderRow').hide();

                if (!isOperator) {

                    $('#stylistSelect').val('');

                }

            }



            function openModalWithRange(stylistId, startH, endH) {

                resetEventForm();



                populateStylistSelect(stylistId);



                fillTimeSelects(

                    Math.min(startH, endH),

                    Math.max(startH, endH) + 1

                );



                setDateHint(stylistId);

                modal.show();

            }



            function openEditModal(ev) {

                resetEventForm();

                editingId = ev.id;



                const stylistName = stylists.find(s => s.id == ev.stylistId)?.name ?? '';



                $('#eventModalTitle').text('ویرایش نوبت - ' + stylistName);

                $('#saveEventBtn').text('ذخیره تغییرات');



                $('#userIdRow').show();

                $('#nextReminderRow').show();

                if (ev.nextReminderAt) {
                    const gregorianReminderDate = String(ev.nextReminderAt).substring(0, 10);
                    $('#nextReminderAt').val(
                        moment(gregorianReminderDate, 'YYYY-MM-DD').format('jYYYY/jMM/jDD')
                    );
                } else {
                    $('#nextReminderAt').val('');
                }

                $('#customerUserId').val(ev.userId ?? '');

                $('#customerName').val(ev.title).prop('readonly', false);

                $('#customerMobile').val(ev.mobile === '-' ? '' : ev.mobile).prop('readonly', false);



                $('#serviceSelect').val(ev.organServiceId).prop('disabled', false);



                const managerPrice = Number(ev.totalPrice);

                const operatorPrice = Number(ev.operatorPrice);



                const displayPrice = (ev.totalPrice == null || managerPrice === 0) ?

                    operatorPrice :

                    managerPrice;



                $('#appointmentPrice')

                    .val(formatNumber(displayPrice))

                    .prop('disabled', false);



                $('#appointmentPriceRow').show();



                $('#operatorPrice')

                    .val(formatNumber(ev.operatorPrice))

                    .prop('disabled', false);



                $('#operatorPriceRow').show();



                populateStylistSelect(ev.stylistId);



                fillTimeSelects(

                    ev.start.getHours() + ev.start.getMinutes() / 60,

                    ev.end.getHours() + ev.end.getMinutes() / 60

                );



                setDateHint(ev.stylistId);



                modal.show();

            }

            $('#customerUserCode').on('input', function () {

                this.value = this.value.replace(/\D/g, '');

                const code = this.value;

                clearTimeout(userLookupTimer);

                unlockCustomerFields();

                if (!code) {

                    $('#userLookupResult').empty();

                    return;

                }

                $('#userLookupResult').html('<span class="text-muted">در حال جست‌وجو...</span>');

                userLookupTimer = setTimeout(function () {

                    $.get('/dashboard/salon-calendar/user-lookup/' + code).done(function (res) {

                        if ($('#customerUserCode').val() !== code) return;

                        if (res.found) {

                            $('#customerUserId').val(code);

                            $('#customerName').val(res.name || '').prop('readonly', true);

                            $('#customerMobile').val(res.mobile_masked || '').prop(

                                'readonly', true);

                            $('#userLookupResult').html(

                                '<span class="text-success"><i class="bi bi-check-circle-fill"></i> کاربر پیدا شد</span>'

                            );

                        } else {

                            $('#userLookupResult').html(

                                '<span class="text-danger">کاربری با این شناسه پیدا نشد؛ اطلاعات را دستی وارد کنید</span>'

                            );

                        }

                    }).fail(function () {

                        $('#userLookupResult').html(

                            '<span class="text-danger">خطا در جست‌وجو</span>');

                    });

                }, 400);

            });

            $('#customerMobile').on('input', function () {

                if (!this.readOnly) this.value = this.value.replace(/\D/g, '').slice(0, 11);

            });

            $('#saveEventBtn').on('click', function () {

                const $btn = $(this);

                const serviceId = $('#serviceSelect').val();

                const userId = $('#customerUserId').val();

                const name = $('#customerName').val().trim();

                const mobile = $('#customerMobile').val().trim();

                const stylistId = $('#stylistIdInput').val();

                if (!userId && !name) {

                    alert('نام مشتری را وارد کنید');

                    return;

                }

                if (!userId && !/^09\d{9}$/.test(mobile)) {

                    alert('شماره موبایل باید ۱۱ رقم باشد و با 09 شروع شود');

                    return;

                }

                if (!serviceId) {

                    alert('خدمت را انتخاب کنید');

                    return;

                }

                if (!stylistId) {

                    alert('آرایشگر را انتخاب کنید');

                    return;

                }

                const startHourVal = parseFloat($('#startHour').val());

                const endHourVal = parseFloat($('#endHour').val());

                if (endHourVal <= startHourVal) {

                    alert('ساعت پایان باید بعد از شروع باشد');

                    return;

                }

                // حذف کاما و تبدیل ارقام فارسی/عربی به انگلیسی

                const price = numericValue('#appointmentPrice');

                const operatorPrice = numericValue('#operatorPrice');



                if (editingId) {

                    if (price === '' || !Number.isInteger(Number(price)) || Number(price) < 0) {

                        alert('مبلغ مورد تایید مدیر سالن را به‌درستی وارد کنید');

                        return;

                    }

                    if (operatorPrice === '' || !Number.isInteger(Number(operatorPrice)) || Number(

                        operatorPrice) < 0) {

                        alert('مبلغ پیشنهادی ارایشگر را به‌درستی وارد کنید');

                        return;

                    }

                }



                function hourValueToMoment(base, hourVal) {

                    return moment(base).hour(Math.floor(hourVal)).minute(hourVal % 1 === 0 ? 0 : 30).second(

                        0);

                }

                const currentEvent = editingId ? events.find(ev => ev.id == editingId) : null;
                const appointmentDate = currentEvent ? currentEvent.start : selectedDate;
                const reminderInput = $('#nextReminderAt').val().trim();
                let reminderDate = null;

                if (editingId && reminderInput) {
                    const parsedReminder = moment.from(
                        reminderInput,
                        'fa',
                        'YYYY/MM/DD'
                    );

                    if (!parsedReminder || !parsedReminder.isValid()) {
                        alert('تاریخ یادآور را به‌درستی انتخاب کنید');
                        return;
                    }

                    reminderDate = parsedReminder.format('YYYY-MM-DD') + ' 09:00:00';
                }

                const payload = {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    start_at: hourValueToMoment(appointmentDate, startHourVal).format('YYYY-MM-DD HH:mm:ss'),
                    end_at: hourValueToMoment(appointmentDate, endHourVal).format('YYYY-MM-DD HH:mm:ss'),
                    stylist_id: stylistId,
                    organ_service_id: serviceId,
                    name: name,
                    mobile: mobile
                };

                let url = '/dashboard/salon-calendar/store';

                if (editingId) {
                    url = '/dashboard/salon-calendar/update/' + editingId;
                    payload.user_id = userId || null;
                    payload.total_price = price;
                    payload.oprator_price = operatorPrice;
                    payload.next_reminder_at = reminderDate;
                } else if (userId) {
                    payload.user_id = userId;
                }

                $btn.prop('disabled', true);

                $.post(url, payload).done(function (res) {

                    if (res.success) {

                        modal.hide();

                        clearSelectionHighlights();

                        loadCalendarData();

                    }

                }).fail(function (xhr) {

                    alert(xhr.responseJSON?.message || 'خطایی رخ داد');

                }).always(function () {

                    $btn.prop('disabled', false);

                });

            });



            function confirmDelete(ev) {

                Swal.fire({

                    icon: 'warning',

                    title: 'کنسل کردن نوبت',

                    text: 'نوبت «' + ev.title + '» حذف شود؟' + (ev.status === 'paid' ?

                        ' این نوبت پرداخت شده و بازگشت وجه به‌صورت خودکار انجام نمی‌شود.' : ''),

                    showCancelButton: true,

                    confirmButtonText: 'بله، حذف شود',

                    cancelButtonText: 'انصراف',

                    confirmButtonColor: '#dc3545'

                }).then(function (result) {

                    if (!result.isConfirmed) return;

                    $.ajax({

                        url: '/dashboard/salon-calendar/' + ev.id,

                        method: 'DELETE',

                        data: {

                            _token: $('meta[name="csrf-token"]').attr('content')

                        }

                    }).done(function (res) {

                        if (res.success) loadCalendarData();

                    }).fail(function (xhr) {

                        alert(xhr.responseJSON?.message || 'خطایی رخ داد');

                    });

                });

            }

            $(document).on('click', '.slot-request-indicator', function (e) {

                e.preventDefault();

                e.stopPropagation();

                const eventId = $(this).data('event-id');

                const ev = events.find(e => e.id == eventId);

                if (ev) showSlotRequests(ev);

            });

            $(document).on('click', '.event-block', function (e) {

                if ($(e.target).closest('.slot-request-indicator').length) return;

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

                const ev = events.find(e => e.id == eventId);

                if (!ev) return;

                const statusText = ev.status === 'paid' ? 'پرداخت‌شده' : 'در انتظار پرداخت';

                const requestCount = getRequestsForEvent(ev).length;

                Swal.fire({

                    title: false,

                    html: `

                                <div class="swal-appointment-card p-0">

                                    <div class="swal-appointment-header">

                                        <div class="swal-avatar"><i class="fas fa-user"></i></div>

                                        <div class="swal-customer-name">${esc(ev.title)}</div>

                                    </div>

                                    <div class="swal-appointment-body">

                                        <div class="swal-row"><i class="fas fa-hashtag swal-icon"></i><span class="swal-label">کد پیگیری</span><span class="swal-value" dir="ltr">${esc(ev.trackingCode)}</span></div>

                                        <div class="swal-row"><i class="fas fa-phone-alt swal-icon"></i><span class="swal-label">شماره موبایل</span><span class="swal-value">${esc(ev.mobile)}</span></div>

                                        <div class="swal-row"><i class="fas fa-cut swal-icon"></i><span class="swal-label">خدمت</span><span class="swal-value">${esc(ev.serviceNames) || '-'}</span></div>

                                        <div class="swal-row"><i class="fas fa-clock swal-icon"></i><span class="swal-label">ساعت</span><span class="swal-value">${moment(ev.start).format('HH:mm')} - ${moment(ev.end).format('HH:mm')}</span></div>

                                        <div class="swal-row"><i class="fas fa-circle-info swal-icon"></i><span class="swal-label">وضعیت</span><span class="swal-value">${statusText}</span></div>

                                        <div class="swal-row swal-row-price">

                                            <i class="fas fa-wallet swal-icon"></i>

                                            <span class="swal-label">مبلغ پیشنهادی ارایشگر</span>

                                            <span class="swal-value swal-price">${Number(ev.operatorPrice).toLocaleString('fa-IR')} تومان</span>

                                            </div>

                                            <div class="swal-row swal-row-price">

                                                <i class="fas fa-money-bill-wave swal-icon"></i>

                                                <span class="swal-label">مبلغ مورد تایید مدیر سالن</span>

                                                <span class="swal-value swal-price">${Number(ev.totalPrice).toLocaleString('fa-IR')} تومان</span>

                                            </div>

                                        ${requestCount > 0 ? `<button type="button" id="showRequestsFromAppointment" class="btn btn-warning w-100 mt-2"><i class="fas fa-bell me-1"></i> مشاهده ${requestCount} درخواست جدید</button>` : ''}

                                    </div>

                                </div>

                            `,

                    showConfirmButton: true,

                    confirmButtonText: 'ویرایش',

                    confirmButtonColor: '#C79493',

                    showDenyButton: true,

                    denyButtonText: 'کنسل کردن نوبت',

                    denyButtonColor: '#dc3545',

                    showCancelButton: true,

                    cancelButtonText: 'بستن',

                    width: 380,

                    padding: '1.5rem',

                    customClass: {

                        popup: 'swal-appointment-popup'

                    },

                    didOpen: () => {
                        $('#showRequestsFromAppointment').on('click', function () {
                            Swal.close();
                            showSlotRequests(ev);
                        });
                    }
                }).then(function (result) {
                    if (result.isConfirmed) openEditModal(ev);
                    else if (result.isDenied) confirmDelete(ev);
                });
            });
        });
    </script>
@endsection