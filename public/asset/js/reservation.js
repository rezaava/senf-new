
// ===========================
// 📌 داده‌های مورد نیاز
// ===========================
const dayNames = [
    "شنبه", "یک‌شنبه", "دوشنبه", "سه‌شنبه", "چهارشنبه", "پنج‌شنبه", "جمعه",
];

const months = [
    "فروردین", "اردیبهشت", "خرداد", "تیر", "مرداد", "شهریور",
    "مهر", "آبان", "آذر", "دی", "بهمن", "اسفند",
];

let service_name = null;

const reservationState = {
    organ_service_id: null,
    operator_id: null,
    date: null,
    slot: null,
    operator_name: null,
};

let currentDate = new Date();
let selectedDate = null;
let selectedTime = null;
let currentStep = 1;
let selectedPaymentMethod = null;
let dayStatusMap = {};

const escapeHtml = s => $('<div>').text(s ?? '').html();

// ===========================
// 📌 توابع کمکی
// ===========================

function setupSteps() {
    if (serviceHasPriceRange) {
        $(".step-indicator").html(`
            <div class="step active">1</div>
            <div class="step-line"></div>
            <div class="step">2</div>
            <div class="step-line"></div>
            <div class="step">3</div>
        `);
    } else {
        $("#step2").addClass("d-none");
        $(".step-indicator").html(`
            <div class="step active">1</div>
            <div class="step-line"></div>
            <div class="step">2</div>
        `);
    }

    currentStep = 1;
    updateStepIndicator();
    $("#prevStep").addClass("d-none");
}

$(document).ready(function () {
    setupSteps();
});

// ===========================
// 📌 محدوده مجاز تاریخ
// ===========================

function getMinDate() {
    return getStartOfWeek(new Date());
}

function getMaxDate() {
    const date = new Date();
    date.setMonth(date.getMonth() + 6);
    return date;
}

function isDateInAllowedRange(date) {
    const checkDate = new Date(date);
    checkDate.setHours(0, 0, 0, 0);

    const minDate = getMinDate();
    const maxDate = getMaxDate();

    minDate.setHours(0, 0, 0, 0);
    maxDate.setHours(0, 0, 0, 0);

    return checkDate >= minDate && checkDate <= maxDate;
}

function updateWeekButtons() {
    const minDate = getMinDate();
    const maxDate = getMaxDate();

    const currentWeekStart = getStartOfWeek(currentDate);

    const previousWeekStart = new Date(currentWeekStart);
    previousWeekStart.setDate(previousWeekStart.getDate() - 7);

    const nextWeekStart = new Date(currentWeekStart);
    nextWeekStart.setDate(nextWeekStart.getDate() + 7);

    $("#prevWeek").prop("disabled", previousWeekStart < minDate);
    $("#nextWeek").prop("disabled", nextWeekStart > maxDate);

    const currentPersian = toPersianDate(currentDate);
    const previousMonth = toGregorianDate(
        currentPersian.year,
        currentPersian.month - 1 || 12,
        1
    );

    if (currentPersian.month === 1) {
        previousMonth.setFullYear(previousMonth.getFullYear() - 1);
    }

    const nextMonth = toGregorianDate(
        currentPersian.month === 12 ? currentPersian.year + 1 : currentPersian.year,
        currentPersian.month === 12 ? 1 : currentPersian.month + 1,
        1
    );

    $("#prevMonth").prop("disabled", previousMonth < minDate);
    $("#nextMonth").prop("disabled", nextMonth > maxDate);
}

// ===========================
// 📌 تبدیل تاریخ میلادی به شمسی
// ===========================

function toPersianDate(gDate) {
    const g_y = gDate.getFullYear();
    const g_m = gDate.getMonth() + 1;
    const g_d = gDate.getDate();

    const g_days_in_month = [31, 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];
    const j_days_in_month = [31, 31, 31, 31, 31, 31, 30, 30, 30, 30, 30, 29];

    let gy = g_y - 1600;
    let gm = g_m - 1;
    let gd = g_d - 1;

    let g_day_no =
        365 * gy +
        Math.floor((gy + 3) / 4) -
        Math.floor((gy + 99) / 100) +
        Math.floor((gy + 399) / 400);

    for (let i = 0; i < gm; ++i) g_day_no += g_days_in_month[i];

    if (gm > 1 && ((gy % 4 === 0 && gy % 100 !== 0) || gy % 400 === 0))
        ++g_day_no;

    g_day_no += gd;

    let j_day_no = g_day_no - 79;
    let j_np = Math.floor(j_day_no / 12053);
    j_day_no = j_day_no % 12053;

    let jy = 979 + 33 * j_np + 4 * Math.floor(j_day_no / 1461);
    j_day_no %= 1461;

    if (j_day_no >= 366) {
        jy += Math.floor((j_day_no - 1) / 365);
        j_day_no = (j_day_no - 1) % 365;
    }

    let i;

    for (i = 0; i < 11 && j_day_no >= j_days_in_month[i]; ++i)
        j_day_no -= j_days_in_month[i];

    let jm = i + 1;
    let jd = j_day_no + 1;

    return {
        year: jy,
        month: jm,
        monthName: months[jm - 1],
        day: jd
    };
}

// ===========================
// 📌 تبدیل تاریخ شمسی به میلادی
// ===========================

function toGregorianDate(jy, jm, jd) {
    const j_days_in_month = [31, 31, 31, 31, 31, 31, 30, 30, 30, 30, 30, 29];
    const g_days_in_month = [31, 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];

    let jy2 = jy - 979;

    let j_day_no =
        365 * jy2 +
        Math.floor(jy2 / 33) * 8 +
        Math.floor(((jy2 % 33) + 3) / 4);

    for (let i = 0; i < jm - 1; ++i)
        j_day_no += j_days_in_month[i];

    j_day_no += jd - 1;

    let g_day_no = j_day_no + 79;

    let gy = 1600 + 400 * Math.floor(g_day_no / 146097);
    g_day_no = g_day_no % 146097;

    let leap = true;

    if (g_day_no >= 36525) {
        g_day_no--;
        gy += 100 * Math.floor(g_day_no / 36524);
        g_day_no = g_day_no % 36524;

        if (g_day_no >= 365) g_day_no++;
        else leap = false;
    }

    gy += 4 * Math.floor(g_day_no / 1461);
    g_day_no %= 1461;

    if (g_day_no >= 366) {
        leap = false;
        g_day_no--;
        gy += Math.floor(g_day_no / 365);
        g_day_no = g_day_no % 365;
    }

    let gd = g_day_no + 1;

    const isLeapG =
        (gy % 4 === 0 && gy % 100 !== 0) || gy % 400 === 0;

    const gDaysInMonth = g_days_in_month.slice();
    gDaysInMonth[1] = isLeapG ? 29 : 28;

    let gm = 0;

    while (gm < 12 && gd > gDaysInMonth[gm]) {
        gd -= gDaysInMonth[gm];
        gm++;
    }

    gm += 1;

    return new Date(gy, gm - 1, gd);
}

// ===========================
// 📌 شروع هفته
// ===========================

function getStartOfWeek(date) {
    const d = new Date(date);
    const jsDay = d.getDay();
    const persianDayIndex = (jsDay + 1) % 7;

    d.setDate(d.getDate() - persianDayIndex);
    d.setHours(0, 0, 0, 0);

    return d;
}

function formatLocalDate(date) {
    const y = date.getFullYear();
    const m = String(date.getMonth() + 1).padStart(2, "0");
    const d = String(date.getDate()).padStart(2, "0");

    return `${y}-${m}-${d}`;
}

// ===========================
// 📌 دریافت آرایشگرها از بک‌اند
// ===========================

function loadStylists(organServiceId = null) {
    $("#stylistsLoader").removeClass("d-none");
    $("#stylistsList").empty();

    $.ajax({
        url: "/api/operators",
        method: "GET",
        data: { organ_service_id: organServiceId },

        success: function (response) {
            renderStylists(response.data);
        },

        error: function () {
            $("#stylistsList").html(
                '<li class="text-center text-danger">خطا در بارگذاری آرایشگرها</li>'
            );
        },

        complete: function () {
            $("#stylistsLoader").addClass("d-none");
        },
    });
}

function renderStylists(stylists) {
    const container = $("#stylistsList");

    if (window.splideInstance) {
        window.splideInstance.destroy();
        window.splideInstance = null;
    }

    container.empty();

    if (!stylists || stylists.length === 0) {
        container.html(
            '<li class="splide__slide text-center text-muted">اپراتوری وجود ندارد</li>'
        );

        $("#nextStep").prop("disabled", true);
        return;
    }

    $("#nextStep").prop("disabled", false);

    container.append(`
        <li class="splide__slide">
            <a href="#" class="text-decoration-none text-reset select-stylist automatic-stylist"
               data-id=""
               data-name="هر آرایشگری">
                <div class="d-inline-block">
                    <div class="service-card stylist-card">
                        <div class="service-icon">
                            <i class="fas fa-random fa-2x"></i>
                        </div>
                        هر آرایشگری
                    </div>
                </div>
            </a>
        </li>
    `);

    stylists.forEach(stylist => {
        container.append(`
            <li class="splide__slide">
                <a href="#" class="text-decoration-none text-reset select-stylist"
                   data-id="${stylist.id}"
                   data-name="${escapeHtml(stylist.name)}">
                    <div class="d-inline-block">
                        <div class="service-card stylist-card">
                            <div class="service-icon">
                                <img src="${stylist.profile_image || '/files/no-image.png'}"
                                     alt="${escapeHtml(stylist.name)}">
                            </div>
                            ${escapeHtml(stylist.name)}
                        </div>
                    </div>
                </a>
            </li>
        `);
    });

    window.splideInstance = new Splide("#categories", {
        direction: "rtl",
        perPage: 4,
        arrows: false,
        pagination: false,
        padding: "1rem",
        breakpoints: {
            768: {
                perPage: 4,
                gap: ".7rem",
                arrows: false
            },
            390: {
                perPage: 3,
                arrows: false,
                gap: ".7rem"
            }
        }
    });

    window.splideInstance.mount();
}

// ===========================
// 📌 دریافت روزهای قابل رزرو
// ===========================

function loadAvailableDays(stylistId = null, organServiceId) {
    $("#daysLoader").removeClass("d-none");
    $("#daySlider").empty();

    const minDate = getMinDate();
    const maxDate = getMaxDate();

    if (currentDate < minDate) {
        currentDate = new Date(minDate);
    }

    if (currentDate > maxDate) {
        currentDate = new Date(maxDate);
    }

    const fromDate = formatLocalDate(currentDate);

    $.ajax({
        url: "/api/available-days",
        method: "GET",
        data: {
            operator_id: stylistId,
            organ_service_id: organServiceId,
            from: fromDate,
        },

        success: function (response) {
            const days = response.data.days;

            dayStatusMap = {};

            if (Array.isArray(days)) {
                days.forEach(d => {
                    dayStatusMap[d.date] = d.status;
                });
            }

            renderWeek(currentDate);
            $("#weekContainer").removeClass("d-none");
        },

        error: function (error) {
            console.error(
                "خطا در دریافت روزهای قابل رزرو:",
                error.status,
                error.responseText
            );

            dayStatusMap = {};
            renderWeek(currentDate);
        },

        complete: function () {
            $("#daysLoader").addClass("d-none");
        },
    });
}

// ===========================
// 📌 نمایش هفته
// ===========================

function renderWeek(date) {
    const slider = $("#daySlider");
    slider.empty();

    const minDate = getMinDate();
    const maxDate = getMaxDate();

    if (date < minDate) {
        date = new Date(minDate);
        currentDate = new Date(minDate);
    }

    if (date > maxDate) {
        date = new Date(maxDate);
        currentDate = new Date(maxDate);
    }

    const startOfWeek = getStartOfWeek(date);
    const todayIso = formatLocalDate(new Date());

    for (let i = 0; i < 7; i++) {
        const d = new Date(startOfWeek);
        d.setDate(startOfWeek.getDate() + i);

        const isoDate = formatLocalDate(d);
        const persianDate = toPersianDate(d);

        const status = dayStatusMap[isoDate] || null;
        const inRange = isDateInAllowedRange(d);

        const clickable =
            inRange &&
            (status === "available" || status === "full");

        const classes = ["day-item"];

        if (!clickable) classes.push("disabled");
        if (status === "full") classes.push("full-day");
        if (status === "off") classes.push("off-day");
        if (isoDate === todayIso) classes.push("today");

        const flag =
            status === "full"
                ? '<small class="day-flag">پر</small>'
                : status === "off"
                    ? '<small class="day-flag">تعطیل</small>'
                    : `<small>${persianDate.monthName}</small>`;

        slider.append(`
            <div class="${classes.join(" ")}"
                 data-date="${isoDate}"
                 ${!clickable ? 'style="opacity:.5;cursor:not-allowed"' : ""}>
                <div>${dayNames[i]}</div>
                <div class="fw-bold">${persianDate.day}</div>
                ${flag}
            </div>
        `);
    }

    $("#monthTitle").text(toPersianDate(date).monthName);

    updateWeekButtons();
}

// ===========================
// 📌 دریافت زمان‌های قابل رزرو
// ===========================

function loadTimeSlots() {
    if (!reservationState.date) {
        $("#timeSlots").html(
            '<p class="text-center text-muted">لطفاً ابتدا تاریخ را انتخاب کنید.</p>'
        );
        return;
    }

    $("#slotsLoader").removeClass("d-none");
    $("#timeSlots").empty();

    $.ajax({
        url: `/api/reservations/available-slots`,
        method: "GET",
        data: {
            operator_id: reservationState.operator_id,
            organ_service_id: reservationState.organ_service_id,
            date: reservationState.date,
        },

        success: function (response) {
            renderSlots(response.data.slots || []);
        },

        error: function (error) {
            console.error("خطا در دریافت زمان‌ها:", error);

            $("#timeSlots").html(
                '<p class="text-center text-danger">خطا در دریافت زمان‌های قابل رزرو</p>'
            );
        },

        complete: function () {
            $("#slotsLoader").addClass("d-none");
        },
    });
}

function renderSlots(slots) {
    const container = $("#timeSlots");
    container.empty();

    if (!slots || slots.length === 0) {
        container.html(
            '<p class="text-muted text-center">در این روز زمان آزادی وجود ندارد</p>'
        );
        return;
    }

    slots.forEach((slot) => {
        const free = slot.is_available !== false;

        let operatorsHtml = "";

        if (free && !reservationState.operator_id && Array.isArray(slot.operators)) {
            const names = slot.operators
                .map(operator => escapeHtml(operator.name))
                .join("، ");

            if (names) {
                operatorsHtml = `
                    <small class="text-muted d-block mt-1">
                        آرایشگرهای آزاد: ${names}
                    </small>
                `;
            }
        }

        container.append(`
            <div class="time-slot ${free ? "" : "full"}"
                 data-start="${slot.start_at}"
                 data-end="${slot.end_at}"
                 data-duration="${slot.duration_minutes}">

                <div class="fw-bold">${slot.start} - ${slot.end}</div>

                ${free
                ? `
                        <small class="text-muted">
                            ${slot.duration_minutes} دقیقه
                        </small>
                        ${operatorsHtml}
                    `
                : `
                        <small class="slot-full-label">
                            پر است · ارسال درخواست
                        </small>
                    `
            }
            </div>
        `);
    });
}

// ===========================
// 📌 خلاصه رزرو
// ===========================

function fillSummary() {
    if (reservationState.date) {
        const dateObj = new Date(reservationState.date + "T00:00:00");
        const persianDate = toPersianDate(dateObj);
        const persianDayIndex = (dateObj.getDay() + 1) % 7;

        $("#summaryDate").text(
            `${dayNames[persianDayIndex]}، ${persianDate.day} ${persianDate.monthName} ${persianDate.year}`
        );
    }

    if (reservationState.slot && reservationState.slot.start_at) {
        const start = reservationState.slot.start_at.substring(11, 16);
        const end = reservationState.slot.end_at.substring(11, 16);

        $("#summaryTime").text(`${start} - ${end}`);
    }

    $("#summaryService").text(service_name);

    let priceText = Number(servicePrice).toLocaleString("fa-IR");

    if (servicePriceMax && servicePriceMax > 0) {
        priceText += " تا " + Number(servicePriceMax).toLocaleString("fa-IR");
    }

    $("#summaryPrice").text(priceText);

    const prepaymentAmount =
        Number(basePrice) * Number(prepaymentPercentage) / 100;

    $("#summaryPrepayment").text(
        prepaymentAmount.toLocaleString("fa-IR")
    );
}

// ===========================
// 📌 رویدادهای انتخاب آرایشگر
// ===========================

$(document).on("click", ".select-stylist", function (e) {
    e.preventDefault();

    const stylistId = $(this).data("id") || null;
    const stylistName = $(this).data("name");

    reservationState.operator_id = stylistId;
    reservationState.operator_name = stylistName;

    reservationState.date = null;
    reservationState.slot = null;

    $(".stylist-card").removeClass("selected");
    $(this).find(".stylist-card").addClass("selected");

    $("#finalStaff").text(stylistName);
    $("#finalService").text(service_name);
    $("#finalDate").text("");
    $("#finalTime").text("");

    $("#timeSlots").html(
        '<p class="text-muted text-center">لطفاً روز مورد نظر را انتخاب کنید.</p>'
    );

    loadAvailableDays(
        reservationState.operator_id,
        reservationState.organ_service_id
    );
});

// ===========================
// 📌 انتخاب تاریخ
// ===========================

$(document).on("click", ".day-item:not(.disabled)", function () {
    const selected = new Date($(this).data("date") + "T00:00:00");

    if (!isDateInAllowedRange(selected)) return;

    $(".day-item").removeClass("active");
    $(this).addClass("active");

    reservationState.date = $(this).data("date");
    reservationState.slot = null;

    $("#finalTime").text("");

    const persianDate = toPersianDate(selected);
    const persianDayIndex = (selected.getDay() + 1) % 7;

    $("#finalDate").text(
        `${dayNames[persianDayIndex]}، ${persianDate.day} ${persianDate.monthName} ${persianDate.year}`
    );

    loadTimeSlots();
});

// ===========================
// 📌 انتخاب ساعت خالی
// ===========================

$(document).on("click", ".time-slot:not(.full)", function () {
    $(".time-slot").removeClass("active");
    $(this).addClass("active");

    reservationState.slot = {
        start_at: $(this).data("start"),
        end_at: $(this).data("end"),
    };

    $("#finalTime").text($(this).data("start").substring(11, 16));
});

// ===========================
// 📌 ساعت پر: درخواست به مدیر سالن
// ===========================

$(document).on("click", ".time-slot.full", function () {
    const start = $(this).data("start");
    const end = $(this).data("end");

    const dateObj = new Date(reservationState.date + "T00:00:00");
    const pd = toPersianDate(dateObj);
    const dayName = dayNames[(dateObj.getDay() + 1) % 7];

    Swal.fire({
        title: "این ساعت پر است",

        html: `<div class="small text-muted mb-1">
                   ${escapeHtml(dayName)}، ${pd.day} ${pd.monthName} · ساعت ${start.substring(11, 16)} تا ${end.substring(11, 16)}
               </div>
               <div class="small text-muted">آرایشگر: ${escapeHtml(reservationState.operator_name)}</div>`,

        input: "textarea",
        inputLabel: "توضیح درخواست",
        inputPlaceholder: "بنویسید چرا به این ساعت نیاز دارید...",
        inputAttributes: { maxlength: 500 },

        showCancelButton: true,
        confirmButtonText: "ارسال درخواست",
        cancelButtonText: "انصراف",
        showLoaderOnConfirm: true,

        allowOutsideClick: () => !Swal.isLoading(),

        inputValidator: (v) =>
            (!v || v.trim().length < 5)
                ? "لطفاً توضیح بنویسید (حداقل ۵ حرف)"
                : null,

        preConfirm: (text) => {
            return fetch("/slot-requests", {
                method: "POST",

                headers: {
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content"),
                    "Accept": "application/json",
                    "Content-Type": "application/json",
                },

                body: JSON.stringify({
                    organ_service_id: reservationState.organ_service_id,
                    operator_id: reservationState.operator_id,
                    start_at: start,
                    description: text.trim(),
                }),
            })
                .then(async (res) => {
                    const data = await res.json().catch(() => ({}));

                    if (!res.ok) {
                        const firstError = data.errors
                            ? Object.values(data.errors)[0][0]
                            : null;

                        throw new Error(
                            data.message || firstError || "خطا در ارسال درخواست"
                        );
                    }

                    return data;
                })
                .catch((err) => Swal.showValidationMessage(err.message));
        },
    }).then((result) => {
        if (result.isConfirmed && result.value && result.value.success) {
            Swal.fire({
                icon: "success",
                title: "درخواست ثبت شد",
                text: result.value.message
            });
        }
    });
});

// ===========================
// 📌 هفته قبل و بعد
// ===========================

$("#prevWeek").click(function () {
    const newDate = new Date(currentDate);
    newDate.setDate(newDate.getDate() - 7);

    if (getStartOfWeek(newDate) < getMinDate()) return;

    currentDate = newDate;

    loadAvailableDays(
        reservationState.operator_id,
        reservationState.organ_service_id
    );
});

$("#nextWeek").click(function () {
    const newDate = new Date(currentDate);
    newDate.setDate(newDate.getDate() + 7);

    if (newDate > getMaxDate()) return;

    currentDate = newDate;

    loadAvailableDays(
        reservationState.operator_id,
        reservationState.organ_service_id
    );
});

// ===========================
// 📌 تغییر ماه
// ===========================

function goToMonth(offset) {
    const persianDate = toPersianDate(currentDate);

    let jy = persianDate.year;
    let jm = persianDate.month + offset;

    if (jm > 12) {
        jm = 1;
        jy++;
    } else if (jm < 1) {
        jm = 12;
        jy--;
    }

    const newDate = toGregorianDate(jy, jm, 1);

    const minDate = getMinDate();
    const maxDate = getMaxDate();

    const targetWeek = getStartOfWeek(newDate);

    if (targetWeek < minDate || newDate > maxDate) return;

    currentDate = newDate;

    loadAvailableDays(
        reservationState.operator_id,
        reservationState.organ_service_id
    );
}

$("#prevMonth").click(function () {
    goToMonth(-1);
});

$("#nextMonth").click(function () {
    goToMonth(1);
});

// ===========================
// 📌 مدیریت مراحل
// ===========================

$("#nextStep").click(function () {
    if (currentStep === 1) {
        if (!reservationState.date || !reservationState.slot) {
            alert("لطفاً آرایشگر، تاریخ و زمان را کامل انتخاب کنید.");
            return;
        }

        goToNextStep();
        return;
    }

    if (currentStep === 2 && serviceHasPriceRange) {
        if (
            !$("#noReferenceImage").is(":checked") &&
            !$("#previewImage").is(":visible")
        ) {
            if (!confirm("عکس مرجع انتخاب نشده، ادامه می‌دهید؟")) return;
        }

        goToNextStep();
    }
});

function goToNextStep() {
    $("#step" + currentStep).addClass("d-none");
    currentStep++;

    if (currentStep === 2) fillSummary();

    $("#step" + currentStep).removeClass("d-none");

    updateStepIndicator();

    $("#prevStep").removeClass("d-none");
    $("#nextStep").addClass("d-none");
    $("#confirmReserve").removeClass("d-none");

    if (currentStep === 3) {
        $("#nextStep").addClass("d-none");
        $("#confirmReserve").removeClass("d-none");
    }
}

$("#prevStep").click(function () {
    $("#step" + currentStep).addClass("d-none");
    currentStep--;

    if (!serviceHasPriceRange && currentStep === 2) {
        currentStep = 1;
    }

    $("#step" + currentStep).removeClass("d-none");

    updateStepIndicator();

    $("#confirmReserve").addClass("d-none");
    $("#nextStep").removeClass("d-none");

    if (currentStep === 1) {
        $("#prevStep").addClass("d-none");
    }
});

function updateStepIndicator() {
    $(".step").removeClass("active completed");
    $(".step-line").removeClass("completed");

    for (let i = 1; i <= currentStep; i++) {
        if (i < currentStep) {
            $(`.step:nth-child(${i * 2 - 1})`).addClass("completed");
            $(`.step-line:nth-child(${i * 2})`).addClass("completed");
        } else {
            $(`.step:nth-child(${i * 2 - 1})`).addClass("active");
        }
    }
}

// ===========================
// 📌 تایید نهایی رزرو
// ===========================

$("#confirmReserve").click(function () {
    if (
        !reservationState.date ||
        !reservationState.slot ||
        !isDateInAllowedRange(new Date(reservationState.date + "T00:00:00"))
    ) {
        alert("تاریخ یا زمان انتخاب‌شده معتبر نیست.");
        return;
    }

    const formData = new FormData();

    if (
        reservationState.operator_id &&
        reservationState.operator_id !== "null"
    ) {
        formData.append("operator_id", reservationState.operator_id);
    }

    formData.append("organ_service_id", reservationState.organ_service_id);
    formData.append("date", reservationState.date);
    formData.append("start_at", reservationState.slot.start_at);
    formData.append("end_at", reservationState.slot.end_at);
    formData.append("payment_method", selectedPaymentMethod);

    const token = document.querySelector('meta[name="csrf-token"]').getAttribute("content");

    formData.append("_token", token);

    $.ajax({
        url: "/reservations/store",
        method: "POST",
        data: formData,
        processData: false,
        contentType: false,

        success: function (response) {
            $("#reservationModal").modal("hide");
            resetForm();

            Swal.fire({
                icon: "success",
                title: "رزرو موقت ثبت شد",
                text: "رزرو شما پس از پرداخت نهایی می‌شود. تا ۵ ثانیه دیگر به سبد خرید منتقل می‌شوید.",
                timer: 5000,
                timerProgressBar: true,
                showConfirmButton: false,
                allowOutsideClick: false,
                allowEscapeKey: false
            }).then(() => {
                window.location.href = "/cart";
            });
        },

        error: function (error) {
            console.error("خطا در رزرو:", error);
            alert("خطا در رزرو نوبت. لطفاً دوباره تلاش کنید.");
        },
    });
});

// ===========================
// 📌 بازنشانی فرم
// ===========================

function resetForm() {
    setTimeout(function () {
        $("#step1, #step2, #step3").addClass("d-none");
        $("#step1").removeClass("d-none");

        currentStep = 1;
        updateStepIndicator();

        $("#weekContainer").addClass("d-none");
        $("#daySlider").empty();
        $("#monthTitle").text("");

        $("#prevStep").addClass("d-none");
        $("#nextStep").removeClass("d-none");
        $("#confirmReserve").addClass("d-none");

        $(".day-item").removeClass("active");
        $(".time-slot").removeClass("active");
        $(".stylist-card").removeClass("selected");
        $(".payment-option").removeClass("active");

        $("#agreeTerms").prop("checked", false);
        $("#noReferenceImage").prop("checked", false);

        reservationState.operator_id = null;
        reservationState.operator_name = null;
        reservationState.date = null;
        reservationState.slot = null;

        selectedPaymentMethod = null;

        $("#previewImage").hide();
        $("#uploadArea").removeClass("active");
        $("#uploadArea h5").text("برای آپلود عکس اینجا کلیک کنید");
        $("#uploadArea p").text("فرمت‌های مجاز: JPG, PNG (حداکثر 5MB)");

        currentDate = new Date();

        loadStylists(reservationState.organ_service_id);

        loadAvailableDays(
            null,
            reservationState.organ_service_id
        );

        $("#timeSlots").html(
            '<p class="text-muted text-center">لطفاً روز مورد نظر را انتخاب کنید.</p>'
        );
    }, 500);
}

// ===========================
// 📌 رویدادهای مودال
// ===========================

$("#reservationModal").on("shown.bs.modal", function () {
    currentDate = new Date();

    reservationState.operator_id = null;
    reservationState.operator_name = null;
    reservationState.date = null;
    reservationState.slot = null;

    loadStylists(reservationState.organ_service_id);

    loadAvailableDays(
        null,
        reservationState.organ_service_id
    );

    $("#finalStaff").text("هر آرایشگری");
    $("#finalDate").text("");
    $("#finalTime").text("");

    $("#nextStep").prop("disabled", false);
});

$("#reservationModal").on("hidden.bs.modal", function () {
    resetForm();
});

$(document).ready(function () {
    updateWeekButtons();
});
