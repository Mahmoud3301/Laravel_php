<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'CMS System')</title>

    <style>
        /* =========================
           GLOBAL
        ========================= */

        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f7fb;
            margin: 0;
            padding: 30px 20px;
            color: #333;
        }

        .main {
            max-width: 1100px;
            margin: auto;
            min-height: 60vh;
        }

        h1,
        h2,
        h3,
        h4 {
            color: #111827;
        }

        h1 {
            text-align: center;
            margin: 0 0 30px;
        }

        .card {
            background: white;
            padding: 25px;
            margin-bottom: 20px;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
        }

        /* =========================
           BUTTONS
        ========================= */

        .btn {
            display: inline-block;
            padding: 10px 16px;
            border: none;
            border-radius: 7px;
            color: white;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
            transition: 0.2s;
        }

        .btn-primary {
            background: #2563eb;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .btn-success {
            background: #16a34a;
        }

        .btn-success:hover {
            background: #15803d;
        }

        .btn-danger {
            background: #dc2626;
        }

        .btn-danger:hover {
            background: #b91c1c;
        }

        .btn-secondary {
            background: #64748b;
        }

        .btn-secondary:hover {
            background: #475569;
        }

        /* =========================
           GENERAL FORMS
        ========================= */

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 600;
            color: #374151;
        }

        input,
        textarea,
        select {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
            background: white;
        }

        input:focus,
        textarea:focus,
        select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        /* =========================
           TABLES
        ========================= */

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th,
        td {
            padding: 13px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }

        th {
            background: #f3f4f6;
            font-weight: 600;
        }

        /* =========================
           ALERTS
        ========================= */

        .alert-success {
            background: #dcfce7;
            color: #166534;
            padding: 14px;
            margin-bottom: 20px;
            border: 1px solid #bbf7d0;
            border-radius: 8px;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            padding: 14px;
            margin-bottom: 20px;
            border: 1px solid #fecaca;
            border-radius: 8px;
        }

        .alert-error p {
            margin: 5px 0;
        }

        /* =========================
           OTHER ELEMENTS
        ========================= */

        .badge {
            display: inline-block;
            background: #eff6ff;
            color: #1d4ed8;
            padding: 5px 10px;
            border-radius: 6px;
            font-size: 12px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 20px;
        }

        .actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        /* =========================
           INDEX PAGE
        ========================= */

        .contents-page {
            width: 100%;
        }

        .contents-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .contents-header h2 {
            margin: 0 0 7px;
            font-size: 27px;
            font-weight: 700;
        }

        .contents-header p {
            margin: 0;
            color: #6b7280;
            font-size: 14px;
        }

        .filters-section {
            background: #ffffff;
            padding: 20px;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
            margin-bottom: 25px;
        }

        .filters-title {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 15px;
            color: #111827;
        }

        .filter-buttons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .filter-btn {
            display: inline-block;
            padding: 8px 17px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            background: #f3f4f6;
            color: #4b5563;
            transition: 0.2s;
        }

        .filter-btn:hover {
            background: #e5e7eb;
        }

        .filter-btn.active {
            background: #2563eb;
            color: white;
        }

        .contents-list-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
        }

        .contents-list-header h3 {
            margin: 0;
            font-size: 19px;
            color: #111827;
        }

        .contents-count {
            color: #6b7280;
            font-size: 13px;
        }

        .contents-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 22px;
        }

        .content-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            overflow: hidden;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .content-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 22px rgba(0, 0, 0, 0.07);
        }

        .content-image-wrapper {
            width: 100%;
            height: 190px;
            background: #f3f4f6;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .content-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .image-placeholder {
            color: #9ca3af;
            font-size: 14px;
        }

        .content-card-body {
            padding: 18px;
        }

        .content-card-title {
            font-size: 17px;
            font-weight: 700;
            color: #111827;
            margin: 0 0 12px;
            overflow-wrap: anywhere;
        }

        .content-card-meta {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 15px;
        }

        .content-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            background: #eff6ff;
            color: #2563eb;
        }

        .content-badge.translation {
            background: #fef3c7;
            color: #92400e;
        }

        .content-description {
            font-size: 13px;
            color: #6b7280;
            line-height: 1.6;
            margin-bottom: 17px;
            overflow-wrap: anywhere;
        }

        .content-actions {
            display: flex;
            gap: 8px;
            border-top: 1px solid #f3f4f6;
            padding-top: 15px;
        }

        .content-actions a,
        .content-actions button {
            flex: 1;
            text-align: center;
            padding: 8px 10px;
            border-radius: 7px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
        }

        .view-btn {
            background: #eff6ff;
            color: #2563eb;
        }

        .edit-btn {
            background: #ecfdf5;
            color: #059669;
        }

        .delete-btn {
            background: #fef2f2;
            color: #dc2626;
        }

        .content-actions a:hover,
        .content-actions button:hover {
            opacity: 0.8;
        }

        .empty-state {
            background: white;
            border: 1px dashed #d1d5db;
            border-radius: 12px;
            padding: 55px 20px;
            text-align: center;
            color: #6b7280;
        }

        .empty-state h3 {
            color: #374151;
            margin-bottom: 8px;
        }

        /* =========================
           CREATE PAGE
        ========================= */

        .create-page {
            max-width: 850px;
            margin: auto;
        }

        .create-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        .create-header h2 {
            font-size: 27px;
            color: #111827;
            margin: 0 0 7px;
        }

        .create-header p {
            color: #6b7280;
            font-size: 14px;
            margin: 0;
        }

        .back-link {
            text-decoration: none;
            color: #2563eb;
            font-size: 14px;
            font-weight: 600;
        }

        .create-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            padding: 30px;
        }

        .create-card .form-group {
            margin-bottom: 23px;
        }

        .create-card .form-group label {
            font-size: 14px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 9px;
        }

        .form-control {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 14px;
            color: #111827;
            background: #fff;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        textarea.form-control {
            min-height: 150px;
            resize: vertical;
            line-height: 1.7;
        }

        .error-message {
            color: #dc2626;
            font-size: 12px;
            margin-top: 7px;
        }

        .original-info {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            padding: 15px;
            border-radius: 9px;
            margin-bottom: 23px;
        }

        .original-info strong {
            color: #1e40af;
            font-size: 13px;
            display: block;
            margin-bottom: 5px;
        }

        .original-info span {
            color: #374151;
            font-size: 14px;
            overflow-wrap: anywhere;
        }

        .image-preview {
            display: none;
            margin-top: 15px;
            background: #f9fafb;
            padding: 15px;
            border-radius: 9px;
            border: 1px solid #e5e7eb;
        }

        .image-preview h3 {
            font-size: 14px;
            color: #374151;
            margin: 0 0 12px;
        }

        .image-preview img {
            width: 100%;
            max-width: 300px;
            height: 190px;
            object-fit: cover;
            border-radius: 9px;
            display: block;
        }

        .help-text {
            color: #6b7280;
            font-size: 12px;
            display: block;
            margin-top: 8px;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            border-top: 1px solid #f3f4f6;
            padding-top: 22px;
            margin-top: 10px;
        }

        .submit-btn,
        .cancel-btn {
            padding: 11px 20px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            text-align: center;
        }

        .submit-btn {
            background: #2563eb;
            color: white;
        }

        .submit-btn:hover {
            background: #1d4ed8;
        }

        .cancel-btn {
            background: #f3f4f6;
            color: #4b5563;
        }

        .cancel-btn:hover {
            background: #e5e7eb;
        }

        /* =========================
           EDIT PAGE
        ========================= */

        .edit-page {
            max-width: 850px;
            margin: auto;
        }

        .edit-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        .edit-header h2 {
            font-size: 27px;
            color: #111827;
            margin: 0 0 7px;
        }

        .edit-header p {
            color: #6b7280;
            font-size: 14px;
            margin: 0;
        }

        .edit-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            padding: 30px;
        }

        .edit-card .form-group {
            margin-bottom: 23px;
        }

        .edit-card .form-group label {
            font-size: 14px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 9px;
        }

        .edit-card .form-control {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 14px;
            color: #111827;
            background: #fff;
            outline: none;
        }

        .edit-card textarea.form-control {
            min-height: 150px;
            resize: vertical;
            line-height: 1.7;
        }

        .image-section {
            margin-bottom: 23px;
        }

        .image-section h3 {
            font-size: 15px;
            margin: 0 0 12px;
        }

        .current-image {
            width: 100%;
            max-width: 300px;
            height: 190px;
            object-fit: cover;
            display: block;
            border-radius: 9px;
            border: 1px solid #e5e7eb;
            margin-bottom: 15px;
        }

        .edit-page .no-image {
            width: 100%;
            max-width: 300px;
            height: 150px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f3f4f6;
            color: #9ca3af;
            border-radius: 9px;
            margin-bottom: 15px;
        }

        .edit-page .image-preview {
            display: none;
            margin-top: 15px;
            background: #f9fafb;
            padding: 15px;
            border-radius: 9px;
            border: 1px solid #e5e7eb;
        }

        .edit-page .image-preview img {
            width: 100%;
            max-width: 300px;
            height: 190px;
            object-fit: cover;
            border-radius: 9px;
            display: block;
        }

        .save-btn {
            padding: 11px 20px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            background: #2563eb;
            color: white;
        }

        .save-btn:hover {
            background: #1d4ed8;
        }

        /* =========================
           SHOW PAGE
        ========================= */

        .details-page {
            max-width: 950px;
            margin: auto;
        }

        .details-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        .details-header h1 {
            text-align: left;
            font-size: 27px;
            margin: 0 0 7px;
        }

        .details-header p {
            color: #6b7280;
            font-size: 14px;
            margin: 0;
        }

        .details-card,
        .section-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            padding: 30px;
            margin-bottom: 22px;
        }

        .details-main {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            gap: 30px;
            align-items: start;
        }

        .details-image-wrapper {
            width: 100%;
            height: 350px;
            background: #f3f4f6;
            border-radius: 10px;
            overflow: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .details-image {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .details-image-wrapper .no-image {
            color: #9ca3af;
            font-size: 14px;
        }

        .details-info {
            min-width: 0;
        }

        .details-info h2 {
            font-size: 25px;
            margin: 0 0 18px;
            overflow-wrap: anywhere;
        }

        .details-badges {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        .details-meta {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .details-meta span {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            background: #eff6ff;
            color: #2563eb;
            font-size: 12px;
            font-weight: 600;
        }

        .description-title {
            font-size: 18px;
            margin: 0 0 12px;
        }

        .description-text {
            color: #4b5563;
            font-size: 14px;
            line-height: 1.8;
            overflow-wrap: anywhere;
            white-space: pre-line;
            margin: 0;
        }

        .section-card {
            padding: 25px;
        }

        .section-title {
            font-size: 19px;
            color: #111827;
            margin: 0 0 18px;
        }

        /* Language links */

        .language-list,
        .language-links {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .language-link {
            display: inline-block;
            padding: 9px 17px;
            border-radius: 7px;
            text-decoration: none;
            background: #f3f4f6;
            color: #4b5563;
            font-size: 13px;
            font-weight: 600;
            transition: 0.2s;
        }

        .language-link:hover {
            background: #e5e7eb;
        }

        .language-link.active {
            background: #2563eb;
            color: #ffffff;
        }

        /* Translation cards */

        .translations-grid,
        .translation-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 15px;
        }

        .translation-card {
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 18px;
            min-width: 0;
        }

        .translation-card h4 {
            font-size: 15px;
            margin: 0 0 12px;
        }

        .translation-card p {
            color: #6b7280;
            font-size: 13px;
            line-height: 1.6;
            margin: 0 0 15px;
            overflow-wrap: anywhere;
        }

        .translation-actions {
            display: flex;
            gap: 10px;
        }

        .translation-actions a,
        .translation-actions button {
            flex: 1;
            text-align: center;
            padding: 8px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            border: none;
            cursor: pointer;
        }

        .view-translation {
            background: #eff6ff;
            color: #2563eb;
        }

        .edit-translation {
            background: #ecfdf5;
            color: #059669;
        }

        .translation-actions a:hover,
        .translation-actions button:hover {
            opacity: 0.8;
        }

        .empty-translations {
            color: #6b7280;
            font-size: 14px;
        }

        /* Main actions */

        .main-actions,
        .details-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
        }

        .main-actions a,
        .main-actions button,
        .details-actions a,
        .details-actions button {
            display: inline-block;
            padding: 10px 16px;
            border-radius: 7px;
            border: none;
            text-decoration: none;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            text-align: center;
        }

        .edit-original {
            background: #ecfdf5;
            color: #059669;
        }

        .add-translation {
            background: #2563eb;
            color: white;
        }

        .delete-content {
            background: #fef2f2;
            color: #dc2626;
        }

        .main-actions a:hover,
        .main-actions button:hover,
        .details-actions a:hover,
        .details-actions button:hover {
            opacity: 0.8;
        }

        .main-actions form,
        .details-actions form {
            margin: 0;
        }

        /* =========================
           NAVIGATION HEADER
        ========================= */

        .site-header {
            max-width: 1100px;
            margin: 0 auto 35px;
            padding: 15px 25px;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .site-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: #111827;
            font-size: 20px;
            font-weight: 700;
        }

        .site-logo {
            width: 42px;
            height: 42px;
            object-fit: contain;
        }

        .site-nav {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .site-nav a {
            text-decoration: none;
            color: #4b5563;
            padding: 9px 16px;
            border-radius: 7px;
            font-size: 14px;
            font-weight: 600;
            transition: 0.2s;
        }

        .site-nav a:hover,
        .site-nav a.active {
            background: #eff6ff;
            color: #2563eb;
        }

        /* =========================
           FOOTER
        ========================= */

        .site-footer {
            max-width: 1100px;
            margin: 45px auto 0;
            padding: 25px 20px;
            text-align: center;
            border-top: 1px solid #e5e7eb;
            color: #6b7280;
            font-size: 13px;
        }

        .footer-logo {
            width: 55px;
            height: 55px;
            object-fit: contain;
            margin-bottom: 10px;
        }

        .site-footer p {
            margin: 5px 0;
        }

        .site-footer strong {
            color: #111827;
        }

        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 700px) {

            body {
                padding: 20px 12px;
            }

            .card {
                padding: 18px;
            }

            table {
                display: block;
                overflow-x: auto;
                white-space: nowrap;
            }

            .contents-header {
                align-items: flex-start;
            }

            .contents-header h2 {
                font-size: 22px;
            }

            .contents-grid {
                grid-template-columns: 1fr;
            }

            .create-card,
            .edit-card,
            .details-card,
            .section-card {
                padding: 20px;
            }

            .create-header h2,
            .edit-header h2 {
                font-size: 22px;
            }

            .details-header {
                align-items: flex-start;
            }

            .details-header h1 {
                font-size: 22px;
            }

            .form-actions {
                flex-direction: column;
            }

            .submit-btn,
            .cancel-btn {
                width: 100%;
            }

            .details-main {
                grid-template-columns: 1fr;
                gap: 22px;
            }

            .details-image-wrapper {
                height: 250px;
            }

            .translations-grid,
            .translation-list {
                grid-template-columns: 1fr;
            }

            .main-actions,
            .details-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .main-actions a,
            .main-actions button,
            .details-actions a,
            .details-actions button {
                width: 100%;
            }

            .main-actions form,
            .details-actions form {
                width: 100%;
            }

            .site-header {
                justify-content: center;
                padding: 15px;
            }

            .site-nav {
                width: 100%;
                justify-content: center;
            }

            .site-nav a {
                padding: 9px 12px;
            }
        }
    </style>

</head>

<body>

    {{-- =========================
         NAVIGATION HEADER
    ========================= --}}

    <header class="site-header">

        <a href="{{ route('home') }}" class="site-brand">

            <img
                src="{{ asset('images/logo.png') }}"
                alt="CMS Logo"
                class="site-logo"
            >

            <span>CMS System</span>

        </a>

        <nav class="site-nav">

            <a
                href="{{ route('home') }}"
                class="{{ request()->routeIs('home') ? 'active' : '' }}"
            >
                Home
            </a>

            <a
                href="{{ route('contents.index') }}"
                class="{{ request()->routeIs('contents.*') ? 'active' : '' }}"
            >
                Contents
            </a>

        </nav>

    </header>


    {{-- =========================
         MAIN CONTENT
    ========================= --}}

    <div class="main">

        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert-error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        @yield('content')

    </div>


    {{-- =========================
         FOOTER
    ========================= --}}

    <footer class="site-footer">

        <img
            src="{{ asset('images/logo.png') }}"
            alt="CMS Logo"
            class="footer-logo"
        >

        <p>Made by <strong>Mahmoud Saeed</strong></p>

        <p>© 2026 CMS System. All rights reserved.</p>

    </footer>


    {{-- =========================
         IMAGE PREVIEW
         CREATE & EDIT
    ========================= --}}

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const imageInput = document.getElementById('image');
            const imagePreview = document.getElementById('imagePreview');
            const previewImage = document.getElementById('previewImage');

            if (!imageInput || !imagePreview || !previewImage) {
                return;
            }

            imageInput.addEventListener('change', function(event) {

                const file = event.target.files[0];

                if (!file) {
                    imagePreview.style.display = 'none';
                    previewImage.removeAttribute('src');
                    return;
                }

                const allowedTypes = [
                    'image/jpeg',
                    'image/png',
                    'image/webp'
                ];

                if (!allowedTypes.includes(file.type)) {
                    alert('Please select a JPG, PNG, or WEBP image.');

                    imageInput.value = '';
                    imagePreview.style.display = 'none';
                    previewImage.removeAttribute('src');

                    return;
                }

                const imageUrl = URL.createObjectURL(file);

                previewImage.onload = function() {
                    URL.revokeObjectURL(imageUrl);
                };

                previewImage.src = imageUrl;
                imagePreview.style.display = 'block';

            });

        });
    </script>

</body>

</html>