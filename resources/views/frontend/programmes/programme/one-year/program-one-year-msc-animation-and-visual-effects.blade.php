@extends('frontend.master')
@section('title', 'M.Sc. - Animation and Visual Effects (1 Year) at Royal Global University – Postgraduate Program in Assam')
@section('meta_description',
    'Explore the 1 Year PG M.Sc. - Animation and Visual Effects program at Royal School of Communications & Media (RSCOM), The Assam Royal Global University — eligibility, selection criteria, and fee structure.')
@section('meta_keywords', 'M.Sc. - Animation and Visual Effects, 1 Year M.Sc. - Animation and Visual Effects, RSCOM, Royal Global University')
@section('content')
    <div class="rgu-prog-page" style="background-image: url(/mobile-assets/programme-details/bg.svg); background-size: cover;">

        <div class="mobile">
            @include('frontend/components/mobileheader')
        </div>

        <div class="website">
            @include('frontend/components/aheader')
        </div>

        <style>
            .rgu-prog-page {
                overflow-x: hidden;
            }

            /* Unified Responsive Programme Header */
            .rgu-prog-header {
                padding: 48px 15px 10px;
                text-align: center;
            }

            .rgu-prog-title {
                color: #27467A;
                font-weight: 900;
                margin-bottom: 10px;
            }

            .rgu-prog-meta {
                color: #24477f;
                margin-bottom: 6px;
            }

            /* Basic Page Styling */
            .section-f {
                padding: 2rem 0 3rem;
            }

            .section-body {
                margin: 0;
                padding: 20px 15px;
                display: flex;
                justify-content: center;
                min-height: 50vh;
                align-items: flex-start;
            }

            .tabs-container {
                width: 100%;
                max-width: 1300px;
                background-color: #fff;
                border-radius: 8px;
                box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
                overflow: hidden;
            }

            .tab-buttons {
                display: flex;
                background-color: #f1f1f1;
                border-bottom: 2px solid #ddd;
            }

            .tab-button {
                flex: 1;
                padding: 15px 10px;
                cursor: pointer;
                border: none;
                outline: none;
                background-color: transparent;
                font-size: 16px;
                font-weight: 600;
                text-align: center;
                transition: background-color 0.3s, color 0.3s;
                border-bottom: 3px solid transparent;
            }

            .tab-button:hover {
                background-color: #e7e7e7;
            }

            .tab-button.active {
                color: #007BFF;
                border-bottom-color: #007BFF;
            }

            .tab-content {
                padding: 0 25px;
                line-height: 1.6;
                max-height: 0;
                overflow: hidden;
                transition: max-height 0.4s ease-out, padding 0.4s ease-out;
            }

            .tab-content.active {
                padding: 25px;
            }

            .tab-content h3 {
                margin-top: 0;
                color: #333;
            }

            .tab-content ol {
                padding-left: 20px;
                margin-bottom: 1rem;
            }

            .tab-content ol li {
                margin-bottom: 6px;
            }

            .brochure-card-box {
                padding: 18px 20px;
                border: 1px solid #e68a1a;
                border-radius: 10px;
                background-color: #FFF8F0;
                display: flex;
                justify-content: center;
                align-items: center;
                flex-direction: column;
                text-align: center;
            }

            .brochure-card-box img {
                max-width: 100%;
                height: auto;
            }

            .apply-cta-box {
                padding: 20px 30px;
                border: 1px solid #e68a1a;
                border-radius: 10px;
                background-color: #FFF8F0;
                margin-top: 20px;
            }

            @keyframes uniquePulseAnimation {
                0% {
                    transform: scale(1);
                    box-shadow: 0 0 0 0 rgba(255, 154, 30, 0.7);
                }

                70% {
                    transform: scale(1.05);
                    box-shadow: 0 0 0 15px rgba(255, 154, 30, 0);
                }

                100% {
                    transform: scale(1);
                    box-shadow: 0 0 0 0 rgba(255, 154, 30, 0);
                }
            }

            .animated-pulse-button {
                padding: 14px 36px;
                background-color: #FF9A1E;
                color: #fff !important;
                border-radius: 10px;
                font-size: 20px;
                display: inline-block;
                transform: scale(1);
                text-decoration: none;
                animation: uniquePulseAnimation 2s infinite;
                transition: transform 0.3s ease, background-color 0.3s ease;
            }

            .animated-pulse-button:hover {
                animation-play-state: paused;
                transform: scale(1.05);
                background-color: #e68a1a;
            }

            @media (max-width: 991.98px) {
                .rgu-prog-header {
                    padding-top: 120px;
                }
            }

            @media (max-width: 767.98px) {
                .section-f {
                    padding: 1rem 0 2rem;
                }

                .section-body {
                    padding: 12px;
                }

                .tab-content {
                    padding: 0 16px;
                }

                .tab-content.active {
                    padding: 18px 16px;
                }

                .apply-cta-box {
                    padding: 16px;
                }

                .animated-pulse-button {
                    padding: 12px 26px;
                    font-size: 16px;
                }
            }

            @media (max-width: 600px) {
                .tab-buttons {
                    flex-direction: column;
                }

                .tab-button {
                    border-bottom: 1px solid #ddd;
                    padding: 12px 10px;
                }

                .tab-button.active {
                    border-bottom: 3px solid #007BFF;
                }
            }
        </style>

        <!-- Unified Programme Heading (Visible on both Website & Mobile) -->
        <div class="container rgu-prog-header">
            <h2 class="mobile-headd1 fw-bold text-center rgu-prog-title">
                M.Sc. - Animation and Visual Effects
            </h2>
            <p class="mobile-headd1 text-center rgu-prog-meta">
                Duration - 1 Year (PG)
            </p>
            <p class="mobile-headd1 text-center rgu-prog-meta">
                Royal School of Communications &amp; Media (RSCOM)
            </p>
        </div>

        <div class="section-f">
            <div class="section-body">
                <div class="tabs-container">
                    <div class="tab-buttons mobile-headd3">
                        <button type="button" class="tab-button active" data-tab="fee">Fee</button>
                        <button type="button" class="tab-button" data-tab="eligibility">Eligibility</button>
                        <button type="button" class="tab-button" data-tab="brochure">Brochure</button>
                        <button type="button" class="tab-button" data-tab="scholarship">Scholarship</button>
                        <button type="button" class="tab-button" data-tab="apply">How to Apply</button>
                    </div>

                    <div id="fee" class="tab-content active mobile-para1">
                        <h2 class="mobile-headd3 fw-bold" style="color: #27467A;">
                            A.) Registration &amp; Admission Fees (To Be Paid Once Only)
                        </h2>

                        <ol class="mobile-para1 text-dark">
                            <li>
                                Admission Fee - Rs. 60,000/- (One Time)
                            </li>
                            <li>
                                Registration Fee - Rs. 10,000/- (One Time)
                            </li>
                            <li>
                                Caution Money - Rs. 10,000/- (One Time, Refundable)
                            </li>
                        </ol>

                        <h2 class="mobile-headd3 fw-bold" style="color: #27467A;">
                            B.) Programme Fee (Yearly / Semester Payment)
                        </h2>

                        <ol class="mobile-para1 text-dark">
                            <li>
                                Semester Wise Payment - Rs. 46,500/-
                            </li>
                            <li>
                                Yearly Payment - Rs. 90,000/-
                            </li>
                        </ol>
                    </div>

                    <div id="eligibility" class="tab-content mobile-para1">
                        <h2 class="mobile-headd3 fw-bold" style="color: #27467A;">
                            Eligibility Criteria
                        </h2>

                        <p class="mobile-para1 text-dark">
                            Four-year Bachelor&#x27;s degree (Honours./Honours with Research) in relevant subject with minimum 45% marks or equivalent grade (5% relaxation to SC/ST/OBC – Non-Creamy Layer).
                        </p>

                        <h2 class="mobile-headd3 fw-bold mt-3" style="color: #27467A;">
                            Selection Process
                        </h2>

                        <p class="mobile-para1 text-dark">
                            Based on fulfillment of eligibility criteria.
                        </p>
                    </div>

                    <div id="brochure" class="tab-content mobile-para1">
                        <div class="brochure-card-box">
                            <img src="/mobile-assets/programme-details/brochurethumb.png" alt="M.Sc. - Animation and Visual Effects Brochure">

                            <a target="_blank" class="text-danger fw-bold mobile-headd3 pt-2"
                                href="/mobile-assets/Domestic/M.Sc-Animation_Effects.pdf">Download Brochure
                                <i class="fa-solid fa-file-pdf" style="color: #e66363;"></i>
                            </a>
                        </div>
                    </div>

                    <div id="scholarship" class="tab-content mobile-para1">
                        <h2 class="mobile-headd3 fw-bold" style="color: #27467A;">
                            Scholarships
                        </h2>

                        <ol class="mobile-para1 text-dark">
                            <li>
                                Royal Global University offers several scholarships to help students pay for their
                                education.
                            </li>
                            <li>
                                Generally, merit scholarships are reserved for students with special qualifications, such as
                                academic performance, athletic or artistic talent and other endowment schemes.
                            </li>
                        </ol>

                        <h2 class="mobile-headd3 fw-bold" style="color: #27467A;">
                            Application Process
                        </h2>

                        <ol class="mobile-para1 text-dark">
                            <li>
                                Students seeking Scholarships will have to submit an application as per the category for
                                which the student seeks scholarship.
                            </li>
                            <li>
                                For fresh students seeking admission, if interested for applying scholarship can select the
                                scholarship facility during the online application process.
                            </li>
                            <li>
                                Existing students can seek help from their departmental coordinators to keep themselves
                                updated for the scholarship application deadlines and process.
                            </li>
                        </ol>

                        <h2 class="mobile-headd3 fw-bold mb-3" style="color: #27467A;">
                            For More Details
                        </h2>

                        <a class="mobile-para1 fw-bold d-inline-block"
                            style="padding: 10px 15px; background-color: #FF9A1E; color: #fff; border-radius: 10px; text-decoration: none;"
                            href="/scholarship&funding">
                            Click to View
                        </a>
                    </div>

                    <div id="apply" class="tab-content mobile-para1">
                        <h2 class="mobile-headd3 fw-bold" style="color: #27467A;">
                            How to Apply
                        </h2>

                        <p class="mobile-para1 text-dark">
                            Admission to Royal Global University is highly competitive. You need to meet both admissions
                            &amp; subject requirements before we make an unconditional offer of admission. At RGU you will
                            learn from outstanding teachers, access groundbreaking research and state-of-the-art facilities,
                            and make invaluable contacts and lifelong friends.
                        </p>

                        <a target="_blank" class="mobile-headd3 fw-bold" style="color: #FF9A1E;" href="/how-to-apply">
                            For more details, click to view
                        </a>

                        <div class="apply-cta-box">
                            <h2 class="mobile-headd1 fw-bold mt-2 text-center" style="color: #27467A;">
                                FULLY ONLINE ADMISSION PROCESS
                            </h2>

                            <div class="mt-4 mb-2 text-center">
                                <a class="mobile-para1 fw-bold animated-pulse-button" href="https://admissions.rgu.ac/">
                                    Apply Now
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <script>
                document.addEventListener('DOMContentLoaded', () => {
                    const tabButtons = document.querySelectorAll('.tab-button');
                    const tabContents = document.querySelectorAll('.tab-content');

                    function updateActiveHeight() {
                        const activeContent = document.querySelector('.tab-content.active');
                        if (activeContent) {
                            activeContent.style.maxHeight = (activeContent.scrollHeight + 40) + 'px';
                        }
                    }

                    function setActiveTab(targetTab) {
                        tabContents.forEach(content => {
                            const contentId = content.getAttribute('id');

                            if (contentId === targetTab) {
                                content.classList.add('active');
                                content.style.maxHeight = (content.scrollHeight + 40) + 'px';
                            } else {
                                content.classList.remove('active');
                                content.style.maxHeight = '0px';
                            }
                        });
                    }

                    tabButtons.forEach(button => {
                        button.addEventListener('click', () => {
                            const targetTab = button.getAttribute('data-tab');

                            tabButtons.forEach(btn => btn.classList.remove('active'));
                            button.classList.add('active');

                            setActiveTab(targetTab);
                        });
                    });

                    const initialActiveTab = document.querySelector('.tab-button.active');
                    if (initialActiveTab) {
                        setActiveTab(initialActiveTab.getAttribute('data-tab'));
                    }

                    const observer = new ResizeObserver(entries => {
                        for (let entry of entries) {
                            const content = entry.target;
                            if (content.classList.contains('active')) {
                                content.style.maxHeight = (content.scrollHeight + 40) + 'px';
                            }
                        }
                    });

                    tabContents.forEach(content => {
                        observer.observe(content);
                    });

                    window.addEventListener('resize', updateActiveHeight);
                });
            </script>
        </div>

    </div>
@endsection
