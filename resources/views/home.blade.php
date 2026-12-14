@extends('layouts.app')

@section('title', 'Home | CMS System')

@section('content')

    <style>
        /* =========================
           HOME PAGE
        ========================= */

        .home-page {
            width: 100%;
        }

        /* HERO SECTION */

        .hero-section {
            background: linear-gradient(135deg, #1e40af, #2563eb, #3b82f6);
            border-radius: 18px;
            padding: 75px 40px;
            text-align: center;
            color: white;
            margin-bottom: 35px;
            overflow: hidden;
        }

        .hero-badge {
            display: inline-block;
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.25);
            padding: 7px 16px;
            border-radius: 30px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .hero-section h1 {
            color: white;
            font-size: 42px;
            margin: 0 0 20px;
            line-height: 1.3;
        }

        .hero-section p {
            max-width: 650px;
            margin: 0 auto 30px;
            color: #dbeafe;
            font-size: 16px;
            line-height: 1.8;
        }

        .hero-button {
            display: inline-block;
            background: white;
            color: #2563eb;
            padding: 13px 25px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
            transition: 0.2s;
        }

        .hero-button:hover {
            background: #eff6ff;
            transform: translateY(-2px);
        }

        /* SECTION GENERAL */

        .home-section {
            margin-bottom: 40px;
        }

        .home-section-header {
            text-align: center;
            margin-bottom: 25px;
        }

        .home-section-header h2 {
            font-size: 27px;
            margin: 0 0 10px;
        }

        .home-section-header p {
            color: #6b7280;
            font-size: 14px;
            line-height: 1.7;
            margin: 0 auto;
            max-width: 650px;
        }

        /* ABOUT SECTION */

        .about-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            padding: 35px;
            text-align: center;
        }

        .about-card p {
            color: #4b5563;
            font-size: 15px;
            line-height: 1.9;
            max-width: 800px;
            margin: auto;
        }

        /* FEATURES SECTION */

        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .feature-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 25px;
            transition: 0.2s;
        }

        .feature-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 22px rgba(0, 0, 0, 0.06);
        }

        .feature-icon {
            width: 48px;
            height: 48px;
            background: #eff6ff;
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            font-size: 23px;
            margin-bottom: 18px;
        }

        .feature-card h3 {
            font-size: 17px;
            margin: 0 0 12px;
        }

        .feature-card p {
            color: #6b7280;
            font-size: 13px;
            line-height: 1.7;
            margin: 0;
        }

        /* CALL TO ACTION */

        .cta-section {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 14px;
            padding: 40px 25px;
            text-align: center;
            margin-bottom: 20px;
        }

        .cta-section h2 {
            font-size: 24px;
            margin: 0 0 12px;
        }

        .cta-section p {
            color: #6b7280;
            font-size: 14px;
            margin: 0 0 22px;
            line-height: 1.7;
        }

        .cta-button {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 12px 23px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: 0.2s;
        }

        .cta-button:hover {
            background: #1d4ed8;
        }

        /* RESPONSIVE */

        @media (max-width: 700px) {

            .hero-section {
                padding: 50px 20px;
            }

            .hero-section h1 {
                font-size: 30px;
            }

            .hero-section p {
                font-size: 14px;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }

            .about-card {
                padding: 25px 20px;
            }

            .home-section-header h2 {
                font-size: 23px;
            }

            .cta-section {
                padding: 30px 20px;
            }

        }
    </style>


    <div class="home-page">

        {{-- HERO SECTION --}}

        <section class="hero-section">

            <span class="hero-badge">
                Content Management System
            </span>

            <h1>
                Welcome to CMS System
            </h1>

            <p>
                A simple and efficient platform to create, manage,
                organize, and translate your content across multiple languages.
            </p>

            <a href="{{ route('contents.index') }}" class="hero-button">
                Explore Contents →
            </a>

        </section>


        {{-- ABOUT SECTION --}}

        <section class="home-section">

            <div class="home-section-header">

                <h2>About Our System</h2>

                <p>
                    Everything you need to manage your content in one place.
                </p>

            </div>

            <div class="about-card">

                <p>
                    CMS System is a content management platform designed
                    to make content creation and organization easier.
                    It allows you to create original content, manage its details,
                    upload images, and add translations in different languages.

                    <br><br>

                    The system provides a centralized way to manage multilingual
                    content while keeping original content and its translations
                    organized together.
                </p>

            </div>

        </section>


        {{-- FEATURES SECTION --}}

        <section class="home-section">

            <div class="home-section-header">

                <h2>What Can You Do?</h2>

                <p>
                    Discover the main features available in our content management system.
                </p>

            </div>

            <div class="features-grid">

                <div class="feature-card">

                    <div class="feature-icon">
                        ✏️
                    </div>

                    <h3>Content Management</h3>

                    <p>
                        Create, edit, view, and delete your content
                        through a simple and organized interface.
                    </p>

                </div>


                <div class="feature-card">

                    <div class="feature-icon">
                        🌍
                    </div>

                    <h3>Multiple Languages</h3>

                    <p>
                        Add translations for your original content
                        and manage different languages independently.
                    </p>

                </div>


                <div class="feature-card">

                    <div class="feature-icon">
                        🖼️
                    </div>

                    <h3>Image Management</h3>

                    <p>
                        Upload images for your original content
                        and display them alongside content details.
                    </p>

                </div>

            </div>

        </section>


        {{-- CALL TO ACTION --}}

        <section class="cta-section">

            <h2>Ready to Manage Your Content?</h2>

            <p>
                Start creating and organizing your content today.
            </p>

            <a href="{{ route('contents.index') }}" class="cta-button">
                Go to Content Management →
            </a>

        </section>

    </div>

@endsection
