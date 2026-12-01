<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title-site')</title>
    <!-- Bootstrap 5 RTL CSS -->
    <link rel="stylesheet" href="{{ asset('boot/bootstrap.rtl.min.css') }}">
    <link rel="shortcut icon" href="{{ asset('img/logo.ico') }}" type="image/x-icon">
    <!-- Vazirmatn Font -->
    {{-- <link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css" rel="stylesheet" type="text/css" /> --}}
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://lib.arvancloud.ir/font-awesome/6.3.0/css/all.css">
    <link href="https://lib.arvancloud.ir/sweetalert2/9.17.4/sweetalert2.min.css" rel="stylesheet">
    <style>
        
        .join-req-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 12px;
            border: 1px solid #f0e5e4;
            border-radius: 14px;
            margin-bottom: 10px;
        }

        .join-req-name {
            font-weight: 700;
        }

        .join-req-meta {
            font-size: 12px;
            color: #888;
            margin: 2px 0;
            word-break: break-word;
        }

        .join-req-text {
            font-size: 13px;
            color: #555;
        }

        .join-req-actions {
            display: flex;
            gap: 6px;
            flex-shrink: 0;
        }

        .join-detail-modal .modal-content {
            border: none;
            border-radius: 20px;
            overflow: hidden;
        }

        .join-detail-modal .modal-header {
            background: #faf6f5;
            border-bottom: 1px solid #f0e5e4;
            padding: 18px 22px;
        }

        .join-detail-modal .modal-title {
            font-weight: 700;
            color: #333;
        }

        .join-detail-modal .modal-body {
            padding: 22px;
            max-height: 65vh;
            overflow-y: auto;
        }

        .join-detail-profile {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px;
            background: #faf7f6;
            border-radius: 15px;
            margin-bottom: 20px;
        }

        .join-detail-profile img,
        .join-detail-avatar {
            width: 75px;
            height: 75px;
            border-radius: 50%;
            object-fit: cover;
            flex-shrink: 0;
        }

        .join-detail-avatar {
            background: #f0dedc;
            color: #c79493;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 27px;
        }

        .join-detail-profile h6 {
            font-weight: 700;
            margin-bottom: 5px;
        }

        .join-detail-profile small {
            color: #888;
        }

        .detail-section {
            margin-bottom: 20px;
        }

        .detail-section-title {
            font-size: 14px;
            font-weight: 700;
            color: #555;
            padding-bottom: 10px;
            margin-bottom: 12px;
            border-bottom: 1px solid #eee;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .detail-field {
            background: #fafafa;
            border: 1px solid #f0f0f0;
            border-radius: 10px;
            padding: 12px;
            min-width: 0;
        }

        .detail-field.full-width {
            grid-column: 1 / -1;
        }

        .detail-field span {
            display: block;
            color: #999;
            font-size: 12px;
            margin-bottom: 6px;
        }

        .detail-field strong {
            display: block;
            color: #444;
            font-size: 13px;
            font-weight: 600;
            overflow-wrap: anywhere;
            white-space: pre-wrap;
        }

        .join-detail-actions {
            display: flex;
            gap: 10px;
            padding: 15px 22px;
            border-top: 1px solid #eee;
        }

        .join-detail-actions button {
            flex: 1;
            padding: 10px;
            border-radius: 10px;
        }

        .bell-btn {
            position: relative;
            width: 46px;
            height: 46px;
            border-radius: 50%;
            border: 0;
            background: #fff;
            color: #555;
            font-size: 19px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, .08);
        }

        .bell-btn:hover {
            color: var(--color-primary, #C79493);
        }

        .bell-badge {
            position: absolute;
            top: -4px;
            left: -4px;
            min-width: 20px;
            height: 20px;
            padding: 0 5px;
            border-radius: 10px;
            background: #dc3545;
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
        }


        :root {
            /* پالت اصلی */
            --primary-color: #C79493;
            --secondary-color: #B57F7E;
            --there-color: #D9AFAE;
            --accent-color: #F0DEDD;

            /* پس‌زمینه‌ها */
            --main-bg: #FBF5F4;
            --sidebar-bg: #F5E7E6;
            --card-bg: #FFFFFF;
            --card-border: #E6D2D1;

            /* متن */
            --text-main: #6B4544;
            --text-secondary: #B57F7E;

            /* تعاملات */
            --hover-color: #F5E7E6;
            --active-color: #F0DEDD;

            /* فرم‌ها */
            --input-bg: #FFFFFF;
            --input-border: #E0BFBE;
            --input-focus-border: #C79493;
            --input-focus-shadow: rgba(199, 148, 147, 0.25);

            --input-placeholder: #C9A19F;
            --input-disabled-bg: #F5EDEC;
            --input-disabled-text: #B39A99;

            /* دکمه اصلی */
            --btn-primary-bg: #C79493;
            --btn-primary-hover: #B57F7E;
            --btn-primary-active: #9F6B6A;
            --btn-primary-text: #FFFFFF;

            /* دکمه ثانویه */
            --btn-secondary-bg: #D9AFAE;
            --btn-secondary-hover: #C79493;
            --btn-secondary-active: #B57F7E;
            --btn-secondary-text: #FFFFFF;

            /* اسکرول */
            --scroll-track: #F5E7E6;
            --scroll-thumb: #C79493;
            --scroll-thumb-hover: #B57F7E;

            /* سایر */
            --construction-color: #C79493;
            --light-color: #FFFFFF;
            --dark-color: #6B4544;

            --card-radius: 20px;
            --sidebar-width: 240px;
            --sidebar-width-collapsed: 75px;
            --sidebar-icon-size: 1.4rem;
            --transition: 0.35s cubic-bezier(0.2, 0.8, 0.4, 1);
            --scroll-width: 10px;
        }

        @font-face {
            font-family: dana;
            src: url({{ asset('fonts/woff/IRANSansXFaNum-regular.woff') }});
        }

        @font-face {
            font-family: dana-lg;
            src: url({{ asset('fonts/woff/IRANSansXFaNum-black.woff') }});
        }

        .header {
            background: var(--card-bg);
            padding: 10px 30px;
            border-radius: var(--card-radius);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            /* margin-bottom: 25px; */
        }

        body {
            font-family: dana;
            background: var(--main-bg);
            color: var(--text-main);
        }

        .btn-success {
            background-color: var(--btn-primary-bg);
            color: var(--btn-primary-text);
            border: none;
        }

        .btn-success:hover {
            background-color: var(--btn-primary-hover);
        }

        .form-control {
            background-color: var(--input-bg);
            border: 2px solid var(--input-border);
            color: var(--input-disabled-text);
        }

        .form-select {
            background-color: var(--input-bg);
            border: 2px solid var(--input-border);
            color: var(--input-disabled-text);
        }

        .form-control:focus {
            border: 2px solid var(--input-focus-border);
            box-shadow: 0 0 2px 4px var(--input-focus-shadow);
        }

        .form-control::placeholder {
            color: var(--input-placeholder);
            opacity: 0.8;
        }

        .sidebar {
            font-family: dana;
            background: var(--sidebar-bg);
            height: 100vh;
            position: fixed;
            right: 0;
            top: 0;
            width: var(--sidebar-width);
            transition: width var(--transition);
            z-index: 1000;
            display: flex;
            flex-direction: column;
            align-items: stretch;
            padding-top: 0;
            box-shadow: 0 0 10px 0 #000a;
            overflow-y: auto;
            overflow-x: hidden;
        }

        .sidebar.collapsed {
            width: var(--sidebar-width-collapsed);
        }

        .sidebar .sidebar-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 24px 20px 12px 12px;
        }

        .sidebar .sidebar-logo {
            color: var(--accent-green);
            font-size: 2rem;
            display: flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            user-select: none;
        }

        .sidebar .sidebar-title {
            color: var(--text-main);
            font-family: dana-lg;
            font-size: 1.3rem;
            margin-right: 8px;
            transition: opacity var(--transition);
        }

        .sidebar.collapsed .sidebar-title {
            opacity: 0;
            width: 0;
            overflow: hidden;
        }

        .sidebar .sidebar-toggle {
            background: none;
            border: none;
            color: var(--text-secondary);
            font-size: 1.5rem;
            cursor: pointer;
            transition: color 0.2s;
        }

        .sidebar .sidebar-toggle:hover {
            color: var(--accent-green);
        }

        .sidebar .nav {
            width: 100%;
            margin-top: 24px;
        }

        .sidebar .nav-link {
            color: var(--text-secondary);
            display: flex;
            align-items: center;
            height: 48px;
            font-size: var(--sidebar-icon-size);
            border-radius: 12px;
            margin: 8px 0;
            transition: background 0.2s, color 0.2s, padding var(--transition);
            padding-right: 18px;
            gap: 16px;
            white-space: nowrap;
        }

        .sidebar .nav-link.active {
            background: linear-gradient(135deg, var(--primary-color), var(--there-color));
            color: #fff !important;
            font-weight: bold;
            box-shadow: 0 5px 15px rgba(67, 233, 123, 0.3);
        }

        .sidebar .nav-link .menu-label.active {
            color: var(--light-color);
        }

        .sidebar .nav-link.active1 {
            color: var(--accent-green);
            list-style-type: disc;
            font-weight: bold;

        }

        .activeLi {
            color: var(--accent-green);
        }

        .sidebar .nav-link:hover:not(.active) {
            background: var(--hover-color);
            color: var(--text-main);
            transform: translateX(-3px)
        }

        .sidebar .nav-link .menu-label {
            font-size: 1rem;
            color: var(--text-main);
            transition: opacity var(--transition);
        }

        .sidebar.collapsed .nav-link .menu-label {
            opacity: 0;
            width: 0;
            overflow: hidden;
        }

        .sidebar .nav-link .fa {
            margin-left: 0;
        }

        .main-content {
            margin-right: var(--sidebar-width);
            padding: 40px 32px 32px 32px;
            min-height: 100vh;
            background: var(--main-bg);
            transition: margin-right var(--transition);
        }

        .main-content.expanded {
            margin-right: var(--sidebar-width-collapsed);
        }

        .header .user-info {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .header .user-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--accent-green);
        }

        .header .user-name {
            color: var(--text-main);
            font-weight: 600;
            font-size: 1.1rem;
            font-family: dana;
        }

        .header .desc {
            color: var(--text-secondary);
            font-size: 1rem;
        }

        .stat-card {
            background: var(--card-bg);
            border-radius: var(--card-radius);
            box-shadow: 0 2px 16px 0 #0003;
            padding: 28px 24px 20px 24px;
            margin-bottom: 24px;
            border: 1px solid var(--card-border);
            color: var(--text-main);
            margin-top: 2rem;
        }

        .stat-card .stat-title {
            color: var(--text-secondary);
            font-size: 1.1rem;
            margin-bottom: 8px;
        }

        .stat-card .stat-value {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .stat-card .stat-desc {
            color: var(--accent-green);
            font-size: 1rem;
        }

        .card {
            background: var(--card-bg);
            border-radius: var(--card-radius);
            box-shadow: 0 2px 16px 0 #0003;
            border: 1px solid var(--card-border);
            color: var(--text-main);
        }

        .card-header {
            background: transparent;
            border-bottom: none;
            color: var(--text-main);
            font-weight: 600;
            font-size: 1.1rem;
        }

        .notification-area {
            background: var(--card-bg);
            border-radius: var(--card-radius);
            box-shadow: 0 2px 16px 0 #0003;
            border: 1px solid var(--card-border);
            padding: 20px 24px;
            margin-bottom: 24px;
        }

        .notification-area .notif-title {
            color: var(--accent-green);
            font-weight: 700;
            margin-bottom: 12px;
        }

        .notification-area .notif-item {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 10px;
        }

        .notification-area .notif-icon {
            font-size: 1.3rem;
            color: var(--accent-green);
        }

        .notification-area .notif-text {
            color: var(--text-main);
            font-size: 1rem;
        }

        .chart-card {
            background: var(--card-bg);
            border-radius: var(--card-radius);
            box-shadow: 0 2px 16px 0 #0003;
            border: 1px solid var(--card-border);
            padding: 24px 24px 12px 24px;
            margin-bottom: 24px;
        }

        .chart-placeholder {
            width: 100%;
            height: 180px;
            background: linear-gradient(90deg, #232b39 60%, #181f2a 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-secondary);
            font-size: 1.2rem;
            font-weight: 500;
        }

        @media (max-width: 991px) {
            .main-content {
                padding: 24px 8px 8px 8px;
            }
        }

        @media (max-width: 767px) {
            .main-content {
                margin-right: 0;
                padding: 16px 4px 16px 4px;
            }

            .sidebar {
                display: none;
            }

            .sidebar.offcanvas-mobile {
                display: none !important;
            }

            .sidebar.offcanvas-mobile.show {
                display: flex !important;
                flex-direction: column;
                position: fixed;
                top: 0;
                right: 0;
                left: 0;
                bottom: 0;
                width: 100vw;
                height: 100vh;
                background: var(--sidebar-bg);
                z-index: 2000;
                box-shadow: 0 0 32px 0 #000a;
                animation: slideInRight 0.3s cubic-bezier(.4, 2, .6, 1);
            }

            @keyframes slideInRight {
                from {
                    right: -100vw;
                }

                to {
                    right: 0;
                }
            }

            .sidebar-header {
                display: flex !important;
                flex-direction: row;
                align-items: center;
                justify-content: space-between;
                padding: 24px 20px 12px 12px;
            }

            .sidebar .close-offcanvas {
                display: block;
                background: none;
                border: none;
                color: var(--text-secondary);
                font-size: 2rem;
                cursor: pointer;
            }

            .sidebar .nav {
                flex-direction: column;
                width: 100%;
                margin-top: 32px;
                align-items: flex-start;
            }

            .sidebar .nav-link {
                margin: 0 0 8px 0;
                padding: 0 24px;
                height: 48px;
                flex-direction: row;
                justify-content: flex-start;
                align-items: center;
                font-size: 1.3rem;
                gap: 16px;
            }

            .sidebar .nav-link .menu-label {
                display: block;
                font-size: 1.05rem;
                color: var(--text-main);
                opacity: 1;
                width: auto;
            }

            .dashboard-header {
                flex-direction: row;
                align-items: center;
                text-align: right;
                gap: 8px;
                justify-content: space-between;
            }

            .dashboard-header .user-info {
                flex-direction: row;
                gap: 8px;
            }

            .dashboard-header .user-avatar {
                width: 36px;
                height: 36px;
            }

            .mobile-menu-btn {
                display: inline-flex !important;
                align-items: center;
                justify-content: center;
                background: var(--card-bg);
                border: 1px solid var(--card-border);
                color: var(--accent-green);
                font-size: 1.3rem;
                padding: 6px 10px;
                border-radius: 12px;
                /* position: fixed;
                top: 36px;
                right: 36px;
                z-index: 2100; */
                box-shadow: 0 2px 8px 0 #0002;
                transition: all 0.2s;
                /* margin-top: 1rem; */
            }

            .mobile-menu-btn:hover {
                background: var(--accent-green);
                color: var(--card-bg);
            }
        }

        @media (min-width: 768px) {
            .mobile-menu-btn {
                display: none !important;
            }
        }

        /* WebKit (Chrome, Edge, Safari) */
        ::-webkit-scrollbar {
            width: var(--scroll-width);
        }

        ::-webkit-scrollbar-track {
            background: var(--scroll-track);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background-color: var(--scroll-thumb);
            border-radius: 10px;
            border: 2px solid var(--scroll-track);
            transition: background-color 0.3s ease;
        }

        ::-webkit-scrollbar-thumb:hover {
            background-color: var(--scroll-thumb-hover);
        }

        /* Firefox */
        * {
            scrollbar-width: thin;
            scrollbar-color: var(--scroll-thumb) var(--scroll-track);
        }

        /* Optional: smooth scrolling */
        html {
            scroll-behavior: smooth;
        }
    </style>
    @yield('head')
    @yield('title')
</head>
