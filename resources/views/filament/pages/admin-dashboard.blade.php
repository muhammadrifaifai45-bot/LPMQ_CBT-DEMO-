
<x-filament-panels::page>

    <style>
        /* BACKGROUND DASHBOARD */
        body {
            background-image: url('/asset/images/dashboard-background.png') !important;
            background-size: cover !important;
            background-position: center center !important;
            background-attachment: fixed !important;
            background-repeat: no-repeat !important;
        }

        .fi-layout,
        .fi-main-ctn {
            background-color: transparent !important;
        }

        .fi-main {
            background-color: rgba(245, 252, 245, 0.48) !important;
        }

        /* SIDEBAR */
        .fi-sidebar {
            background-color: rgba(240, 249, 241, 0.90) !important;
            backdrop-filter: blur(5px);
        }

        /* TOPBAR */
        .fi-topbar {
            background-color: rgba(255, 255, 255, 0.94) !important;
        }

        /* BANNER */
        .lpmq-banner {
            width: 100%;
            min-height: 210px;
            border-radius: 15px;
            overflow: hidden;

            display: flex;
            align-items: center;

            padding: 28px 40px;
            box-sizing: border-box;

            background-image: url('/asset/images/banner-lpmq.png');

            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;

            box-shadow: 0 5px 18px rgba(0, 70, 30, 0.12);
        }

        .lpmq-banner-content {
            position: relative;
            z-index: 2;
            width: 60%;
            max-width: 60%;
        }

        .lpmq-banner-label {
            font-size: 13px;
            font-weight: 600;
            color: #e5f5df;
            margin-bottom: 10px;
        }

        .lpmq-banner h2 {
            color: #ffffff;
            font-size: 27px;
            font-weight: 700;
            line-height: 1.35;
            margin: 0;
        }

        .lpmq-banner p {
            color: #f0f8ee;
            font-size: 14px;
            line-height: 1.6;
            margin-top: 9px;
            margin-bottom: 0;
        }

        /* RESPONSIVE */
        @media (max-width: 640px) {
            .lpmq-banner {
                min-height: 190px;
                padding: 22px;
                background-position: center;
            }

            .lpmq-banner-content {
                width: 70%;
                max-width: 70%;
            }

            .lpmq-banner h2 {
                font-size: 20px;
            }

            .lpmq-banner p {
                font-size: 12px;
            }
        }
    </style>

    {{-- BANNER DASHBOARD --}}
    <div class="lpmq-banner">
        <div class="lpmq-banner-content">

            <div class="lpmq-banner-label">
                🌙 LPMQ CBT
            </div>

            <h2>
                Assalamu’alaikum,<br>
                Selamat datang di Panel Admin
            </h2>

            <p>
                Kelola ujian, peserta, dan bank soal dengan mudah
                <br>
                dan efisien bersama LPMQ.
            </p>

        </div>
    </div>

    {{-- WIDGET DASHBOARD --}}
    <div style="display: flex; flex-direction: column; gap: 1.5rem;">
        @livewire(\App\Filament\Widgets\ShortcutMenuWidget::class)
        @livewire(\App\Filament\Widgets\PesertaTerbaruWidget::class)
    </div>

</x-filament-panels::page>
