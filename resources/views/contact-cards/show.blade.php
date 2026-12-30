<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $employee->full_name }} | کارت تماس دیجیتال</title>
    <style>
        :root {
            --bg-gradient-start: #0f172a;
            --bg-gradient-end: #1e3a5f;
            --card-bg: #ffffff;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --surface: #f8fafc;
            --border: #e2e8f0;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Tahoma, Arial, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: linear-gradient(145deg, var(--bg-gradient-start), var(--bg-gradient-end));
            color: var(--text-main);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
        }

        .card-shell {
            width: 100%;
            max-width: 440px;
            background: var(--card-bg);
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.35);
        }

        .card-hero {
            background: linear-gradient(135deg, #1d4ed8, #0f172a);
            color: #ffffff;
            padding: 28px 24px 24px;
            text-align: center;
        }

        .company-brand {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.14);
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 13px;
            margin-bottom: 18px;
        }

        .company-logo {
            width: 24px;
            height: 24px;
            border-radius: 6px;
            object-fit: cover;
            background: #ffffff;
        }

        .avatar-wrap {
            margin-bottom: 14px;
        }

        .avatar {
            width: 104px;
            height: 104px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid rgba(255, 255, 255, 0.85);
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.25);
        }

        .full-name {
            margin: 0;
            font-size: 22px;
            font-weight: 700;
            line-height: 1.4;
        }

        .job-title {
            margin: 6px 0 0;
            font-size: 14px;
            color: rgba(255, 255, 255, 0.86);
        }

        .card-body {
            padding: 22px 20px 26px;
        }

        .save-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 14px 18px;
            border-radius: 14px;
            background: var(--primary);
            color: #ffffff;
            text-decoration: none;
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 20px;
            transition: background-color 0.2s ease, transform 0.15s ease;
        }

        .save-btn:hover {
            background: var(--primary-hover);
            transform: translateY(-1px);
        }

        .info-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .info-item {
            display: flex;
            flex-direction: column;
            gap: 4px;
            padding: 12px 14px;
            border-radius: 14px;
            background: var(--surface);
            border: 1px solid var(--border);
            text-decoration: none;
            color: inherit;
        }

        .info-item-link:hover {
            border-color: #93c5fd;
            background: #eff6ff;
        }

        .info-label {
            font-size: 12px;
            color: var(--text-muted);
        }

        .info-value {
            font-size: 14px;
            font-weight: 600;
            word-break: break-word;
        }

        .ltr {
            direction: ltr;
            text-align: right;
            unicode-bidi: plaintext;
        }

        .social-section {
            margin-top: 18px;
        }

        .section-title {
            margin: 0 0 10px;
            font-size: 13px;
            color: var(--text-muted);
        }

        .social-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .social-chip {
            display: inline-flex;
            align-items: center;
            padding: 8px 14px;
            border-radius: 999px;
            background: var(--surface);
            border: 1px solid var(--border);
            color: var(--text-main);
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        .social-chip:hover {
            border-color: var(--primary);
            color: var(--primary);
        }
    </style>
</head>
<body>
    <main class="card-shell">
        <header class="card-hero">
            @if ($employee->company_name || $employee->company_logo_url)
                <div class="company-brand">
                    @if ($employee->company_logo_url)
                        <img src="{{ $employee->company_logo_url }}" alt="{{ $employee->company_name ?? 'لوگو شرکت' }}" class="company-logo">
                    @endif
                    @if ($employee->company_name)
                        <span>{{ $employee->company_name }}</span>
                    @endif
                </div>
            @endif

            @if ($employee->avatar_url)
                <div class="avatar-wrap">
                    <img src="{{ $employee->avatar_url }}" alt="{{ $employee->full_name }}" class="avatar">
                </div>
            @endif

            <h1 class="full-name">{{ $employee->full_name }}</h1>

            @if ($employee->job_title)
                <p class="job-title">{{ $employee->job_title }}</p>
            @endif
        </header>

        <section class="card-body">
            <a href="{{ route('contact-cards.vcard', $employee->token) }}" class="save-btn">
                ذخیره مخاطب
            </a>

            <div class="info-list">
                @if ($employee->mobile)
                    <a href="tel:{{ preg_replace('/\s+/', '', $employee->mobile) }}" class="info-item info-item-link">
                        <span class="info-label">شماره موبایل</span>
                        <span class="info-value ltr">{{ $employee->mobile }}</span>
                    </a>
                @endif

                @if ($employee->phone)
                    <a href="tel:{{ preg_replace('/\s+/', '', $employee->phone) }}" class="info-item info-item-link">
                        <span class="info-label">تلفن ثابت</span>
                        <span class="info-value ltr">{{ $employee->phone }}</span>
                    </a>
                @endif

                @if ($employee->email)
                    <a href="mailto:{{ $employee->email }}" class="info-item info-item-link">
                        <span class="info-label">ایمیل</span>
                        <span class="info-value ltr">{{ $employee->email }}</span>
                    </a>
                @endif

                @if ($employee->website)
                    <a href="{{ $employee->website }}" target="_blank" rel="noopener noreferrer" class="info-item info-item-link">
                        <span class="info-label">وب‌سایت</span>
                        <span class="info-value ltr">{{ $employee->website }}</span>
                    </a>
                @endif

                @if ($employee->company_address)
                    <div class="info-item">
                        <span class="info-label">آدرس شرکت</span>
                        <span class="info-value">{{ $employee->company_address }}</span>
                    </div>
                @endif

                @if ($employee->notes)
                    <div class="info-item">
                        <span class="info-label">توضیحات تکمیلی</span>
                        <span class="info-value">{{ $employee->notes }}</span>
                    </div>
                @endif
            </div>

            @if ($employee->normalized_social_links !== [])
                <div class="social-section">
                    <h2 class="section-title">شبکه‌های اجتماعی و راه‌های ارتباطی</h2>
                    <div class="social-grid">
                        @foreach ($employee->normalized_social_links as $link)
                            <a href="{{ $link['url'] }}" target="_blank" rel="noopener noreferrer" class="social-chip">
                                {{ $link['label'] }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </section>
    </main>
</body>
</html>
