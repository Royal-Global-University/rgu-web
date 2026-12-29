@extends('frontend/new-master')
@section('content')
    <style>
        .header-actions-mobile .mobile-apply-btn,
        .glass-nav .apply-btn {
            display: none !important;
        }

        @media (max-width: 768px) {
            .rgu-agri-page-heading h1 {
                font-size: 2.9rem !important;
            }

            .rgu-agri-page-heading h2 {
                font-size: 2.3rem !important;
                padding-top: 15px !important;
            }
        }
    </style>
    <section class="pg-hero" style="height: 50vh;">
        <div class="pg-hero-bg" style="background-color: #18345C;"></div>

        <div class="pg-hero-bg"></div>
        <div class="pg-hero-overlay"></div>

        <div class="pg-hero-inner">

            <div class="rgu-agri-page-heading" style="padding-top: 25vh;">

                <h1 style="font-size: 3.5rem;">
                    Integrated Teacher<span> Education Programme (ITEP)</span> <br>
                </h1>

                <h2 style="font-size: 3rem;">
                    <span>Royal School of</span>
                    Education (RSED)
                </h2>

            </div>

        </div>

    </section>

    <section class="rgu-educationn-page">

        <!-- =========================================================
         FLOATING LEFT NAVIGATION
         ========================================================= -->

        <div class="rgu-educationn-floating-nav">

            <!-- Home -->

            <a href="#rgu-educationn-home" class="rgu-educationn-floating-btn" aria-label="Home">

                <i class="fa fa-home"></i>

            </a>


            <!-- Courses -->

            <a href="#rgu-educationn-courses" class="rgu-educationn-floating-btn" aria-label="Courses">

                <i class="fa fa-book"></i>

            </a>


            <!-- Infrastructure -->

            <a href="#rgu-educationn-infrastructure" class="rgu-educationn-floating-btn" aria-label="Infrastructure">

                <i class="fa fa-building"></i>

            </a>


            <!-- Syllabus -->

            <!-- <a href="#rgu-educationn-syllabus" class="rgu-educationn-floating-btn" aria-label="Syllabus">

                    <i class="fa fa-file"></i>

                </a> -->

        </div>


        <section class="rgu-educationn-page" id="rgu-educationn-home">

            <!-- =====================================================
             PAGE HEADING
             ===================================================== -->

            <!-- <div class="rgu-educationn-page-heading">

                <h1>
                    Department of <span>Forestry</span>
                </h1>

                <p class="rgu-educationn-school-name">
                    Royal School of Life Sciences (RSLSC)
                </p>

            </div> -->


            <!-- =====================================================
             ABOUT DEPARTMENT
             ===================================================== -->

            <section class="rgu-educationn-about">

                <div class="rgu-educationn-container">

                    <div class="rgu-educationn-about-grid">

                        <!-- Image -->

                        <div class="rgu-educationn-about-image">

                            <img src="/mobile-assets/itet/rse/dp.png" alt="Department of Forestry">

                        </div>


                        <!-- Content -->

                        <div class="rgu-educationn-about-content">

                            <h2>
                                About <span>Department</span>
                            </h2>

                            <p>
                                Royal School of Education (RSED) offering the Integrated Teacher Education Programme (ITEP)
                                aims to prepare competent, skilled, and professionally committed teachers for the
                                future. The programme integrates undergraduate studies with professional teacher
                                education, providing students with a strong foundation in both disciplinary knowledge
                                and pedagogical skills. It emphasizes on innovative teaching methods, child development,
                                educational psychology, inclusive education, ICT integration, and practical classroom
                                experiences. Through school internships, teaching practice, and experiential learning,
                                the programme helps prospective teachers develop the knowledge, skills, values, and
                                competencies required to meet the diverse learning needs of students. The course is
                                committed to promoting quality teacher education by nurturing reflective, responsible,
                                and socially conscious educators who can contribute meaningfully to the transformation
                                of the education system for the different stages of school education namely
                                foundational, preparatory/primary, middle, and secondary levels.
                            </p>

                        </div>

                    </div>

                </div>

            </section>

            <div style="background-color: #fff; padding: 20px;">
                <section class="rgu-educationn-about container" style="text-align: justify;">
                    <h2 style="padding-bottom: 30px; font-size: 28px;" >Scope of the programme </h2>
                    <p>“The ITEP aims at the dual purpose of providing student teachers disciplinary knowledge along
                        with the professional knowledge in an integrated manner. Since the program will be equivalent to
                        an Undergraduate Degree (B.Sc./B.A./ B.Com.) and Teacher Education Degree, the curriculum of
                        this program includes different courses and activities essential for both the degrees.” </p>
                    <p>The B.A. B.Ed. programme focuses on humanities and social sciences, developing teachers’
                        abilities to teach languages, social sciences, and related subjects, particularly at the middle
                        and secondary levels. The B.Sc. B.Ed. programme emphasizes science and mathematics education,
                        empowering prospective teachers with subject knowledge, scientific reasoning, and practical
                        teaching skills to support learners across the different levels of school stages. The B.Com.
                        B.Ed. programme integrates commerce education with professional teacher training, preparing
                        teachers to teach commerce, business studies, accountancy, and related subjects, especially at
                        the secondary level. </p>

                </section>
            </div>

            <!-- =====================================================
             VISION & MISSION
             ===================================================== -->

            <!-- <section class="rgu-educationn-vision-section">

                    <div class="rgu-educationn-container">

                        <div class="rgu-educationn-section-title">

                            <h2>
                                Vision <span>&amp; Mission</span>
                            </h2>

                        </div>


                        <div class="rgu-educationn-vision-card">



                            <div class="rgu-educationn-vm-block">

                                <h3>Our Vision</h3>

                                <ul>

                                    <li>
                                        To develop environmentally conscious leaders with
                                        comprehensive forestry knowledge, empowering them
                                        to lead sustainable practices and create innovative
                                        solutions for forest stewardship.
                                    </li>

                                </ul>

                            </div>



                            <div class="rgu-educationn-vm-block">

                                <h3>Our Mission</h3>

                                <ul>

                                    <li>
                                        To provide a quality education that is
                                        student-centric, innovative, research-intensive,
                                        and industry-oriented.
                                    </li>

                                    <li>
                                        To equip students with the skills and knowledge to
                                        address complex forestry challenges, fostering
                                        ethical conduct and a strong commitment to
                                        conservation and sustainable practices.
                                    </li>

                                    <li>
                                        To develop graduates who are responsible stewards
                                        of the environment and active contributors to
                                        society.
                                    </li>

                                </ul>

                            </div>

                        </div>

                    </div>

                </section> -->


            <!-- =====================================================
             COURSES OFFERED
             ===================================================== -->

            <section class="rgu-educationn-courses-section pt-5" id="rgu-educationn-courses">

                <div class="rgu-educationn-container">

                    <div class="rgu-educationn-section-title">

                        <h2>
                            Courses <span>Offered</span>
                        </h2>

                    </div>


                    <!-- =================================================
                     M.SC.
                     ================================================= -->

                    <div class="rgu-educationn-course-item">

                        <div class="rgu-educationn-course-header">

                            <span>
                                BA B.Ed. (Secondary)
                            </span>


                            <div class="rgu-educationn-course-actions">

                                <!--
                            COMMENT / UNCOMMENT THIS BLOCK
                            TO SHOW / HIDE THE DETAILS BUTTON
                            -->

                                <a href="/departmentrse-ba-bed-sec" class="rgu-educationn-details-btn">
                                    View details
                                </a>

                            </div>


                            <span class="rgu-educationn-course-corner"></span>

                        </div>


                        <div class="rgu-educationn-course-duration">

                            <strong>
                                Duration: 4 Years
                            </strong>

                            <strong>
                                Annual Intake: 50
                            </strong>

                        </div>

                    </div>


                    <!-- =================================================
                     B.SC.
                     ================================================= -->

                    <div class="rgu-educationn-course-item">

                        <div class="rgu-educationn-course-header">

                            <span>
                                B.Sc. B.Ed. (Secondary)
                            </span>


                            <div class="rgu-educationn-course-actions">

                                <!--
                            COMMENT / UNCOMMENT THIS BLOCK
                            TO SHOW / HIDE THE DETAILS BUTTON
                            -->

                                <a href="/department-rse-bsc-bed-sec" class="rgu-educationn-details-btn">
                                    View details
                                </a>

                            </div>


                            <span class="rgu-educationn-course-corner"></span>

                        </div>


                        <div class="rgu-educationn-course-duration">

                            <strong>
                                Duration: 4 Years
                            </strong>

                            <strong>
                                Annual Intake: 50
                            </strong>

                        </div>

                    </div>

                    <!-- =================================================
                     B.SC.
                     ================================================= -->

                    <div class="rgu-educationn-course-item">

                        <div class="rgu-educationn-course-header">

                            <span>
                                BA B.Ed. (Middle)
                            </span>


                            <div class="rgu-educationn-course-actions">

                                <!--
                            COMMENT / UNCOMMENT THIS BLOCK
                            TO SHOW / HIDE THE DETAILS BUTTON
                            -->

                                <a href="/department-rse-bsc-bed-middle" class="rgu-educationn-details-btn">
                                    View details
                                </a>

                            </div>


                            <span class="rgu-educationn-course-corner"></span>

                        </div>


                        <div class="rgu-educationn-course-duration">

                            <strong>
                                Duration: 4 Years
                            </strong>

                            <strong>
                                Annual Intake: 50
                            </strong>

                        </div>

                    </div>

                    <!-- =================================================
                     B.SC.
                     ================================================= -->

                    <div class="rgu-educationn-course-item">

                        <div class="rgu-educationn-course-header">

                            <span>
                                B.Com. B.Ed. (Secondary)
                            </span>


                            <div class="rgu-educationn-course-actions">

                                <!--
                            COMMENT / UNCOMMENT THIS BLOCK
                            TO SHOW / HIDE THE DETAILS BUTTON
                            -->

                                <a href="/department-rse-B-Com-B-Ed" class="rgu-educationn-details-btn">
                                    View details
                                </a>

                            </div>


                            <span class="rgu-educationn-course-corner"></span>

                        </div>


                        <div class="rgu-educationn-course-duration">

                            <strong>
                                Duration: 4 Years
                            </strong>

                            <strong>
                                Annual Intake: 50
                            </strong>

                        </div>

                    </div>

                                        <!-- =================================================
                     B.SC.
                     ================================================= -->

                    <div class="rgu-educationn-course-item">

                        <div class="rgu-educationn-course-header">

                            <span>
                                B.PED
                            </span>


                            <div class="rgu-educationn-course-actions">

                                <!--
                            COMMENT / UNCOMMENT THIS BLOCK
                            TO SHOW / HIDE THE DETAILS BUTTON
                            -->

                                <a href="/programme-b-ped" class="rgu-educationn-details-btn">
                                    View details
                                </a>

                            </div>


                            <span class="rgu-educationn-course-corner"></span>

                        </div>


                        <div class="rgu-educationn-course-duration">

                            <strong>
                                Duration: 2 Years
                            </strong>

                            <strong>
                                Annual Intake: 100
                            </strong>

                        </div>

                    </div>

                    <!-- =================================================
                     B.SC.
                     ================================================= -->

                    <div class="rgu-educationn-course-item">

                        <div class="rgu-educationn-course-header">

                            <span>
                                M.PED
                            </span>


                            <div class="rgu-educationn-course-actions">

                                <!--
                            COMMENT / UNCOMMENT THIS BLOCK
                            TO SHOW / HIDE THE DETAILS BUTTON
                            -->

                                <a href="/programme-m-ped" class="rgu-educationn-details-btn">
                                    View details
                                </a>

                            </div>


                            <span class="rgu-educationn-course-corner"></span>

                        </div>


                        <div class="rgu-educationn-course-duration">

                            <strong>
                                Duration: 2 Years
                            </strong>

                            <strong>
                                Annual Intake: 40
                            </strong>

                        </div>

                    </div>



                    

                </div>

            </section>


            <!-- <section class="rgu-educationn-courses-section pt-5" id="rgu-educationn-courses">
                <div class="rgu-educationn-container">
                     <a href="/assets/img/LOI.jpeg" target="_blank" style="font-size: 24px; padding: 18px;" class="rgu-educationn-details-btn rounded">
                                    Letter of Intent (LOI) received from NCTE
                                </a>
                </div>
            </section> -->

            <!-- =====================================================
             Infrastructure
             ===================================================== -->

            <section class="rgu-educationn-infra-section pt-5 pb-5" id="rgu-educationn-infrastructure">

                <div class="rgu-educationn-container">

                    <div class="rgu-educationn-section-title">

                        <h2>
                            Our <span>Infrastructure</span>
                        </h2>

                    </div>

                    <div class="rgu-educationn-infra-group">
                        <figure class="rgu-educationn-infra-card rgu-educationn-infra-wide">
                            <div class="rgu-educationn-infra-media">
                                <img src="/new-web/assets/school-img/1.png"
                                    alt="The Assam Royal Global University Academic Campus Building"
                                    loading="lazy" decoding="async">
                            </div>
                        </figure>
                    </div>

                    @php
                        $infraGroups = [
                            [
                                'title' => 'Auditorium',
                                'images' => [
                                    '/new-web/assets/education/images/Auditorium/1.jpeg',
                                    '/new-web/assets/education/images/Auditorium/2.jpeg',
                                    '/new-web/assets/education/images/Auditorium/3.jpeg',
                                ],
                            ],
                            [
                                'title' => 'Classroom',
                                'images' => [
                                    '/new-web/assets/education/images/classroom/27caea5a-b4ed-48b0-bf41-e827d08d6cf4.JPG',
                                    '/new-web/assets/education/images/classroom/36f10736-dde8-41f4-a8f6-f5b70cb74384.JPG',
                                    '/new-web/assets/education/images/classroom/df353f96-4f19-417d-992f-20bab4b0b854.JPG',
                                ],
                            ],
                            [
                                'title' => 'Computer Lab',
                                'images' => [
                                    '/new-web/assets/education/images/computer lab/WhatsApp Image 2026-12-29 at 09.37.20.jpeg',
                                    '/new-web/assets/education/images/computer lab/WhatsApp Image 2026-12-29 at 09.37.21.jpeg',
                                    '/new-web/assets/education/images/computer lab/WhatsApp Image 2026-12-29 at 09.37.21 (1).jpeg',
                                ],
                            ],
                            [
                                'title' => 'Physics Lab',
                                'images' => [
                                    '/new-web/assets/education/images/physics/3b43c19e-319f-4fe1-bba1-afe5c14ef3c4.JPG',
                                    '/new-web/assets/education/images/physics/a92758fe-8121-49f3-8808-23591485527f.JPG',
                                    '/new-web/assets/education/images/physics/cea7847d-62c4-4178-ab2e-fdb8b1a2e2e5.JPG',
                                ],
                            ],
                            [
                                'title' => 'Chemistry Lab',
                                'images' => [
                                    '/new-web/assets/education/images/chemistry/1d7088c3-8cd8-4f8a-aca2-625130f0701c.JPG',
                                    '/new-web/assets/education/images/chemistry/98dd605d-15c8-4287-9bb7-a5feda5050f9.JPG',
                                    '/new-web/assets/education/images/chemistry/cb0e5232-a31c-4112-888a-26d98c4b4791.JPG',
                                ],
                            ],
                            [
                                'title' => 'Faculty Lounge',
                                'images' => [
                                    '/new-web/assets/education/images/Faculty launge/2 (1).jpeg',
                                    '/new-web/assets/education/images/Faculty launge/3.jpg',
                                    '/new-web/assets/education/images/Faculty launge/5.jpeg',
                                ],
                            ],
                            [
                                'title' => 'Royal Garden',
                                'images' => [
                                    '/new-web/assets/education/images/Royal garden/1.JPG',
                                    '/new-web/assets/education/images/Royal garden/2.png',
                                    '/new-web/assets/education/images/Royal garden/3.JPG',
                                ],
                            ],
                        ];
                    @endphp

                    @foreach ($infraGroups as $infraGroup)
                        <div class="rgu-educationn-infra-group">
                            <div class="rgu-educationn-infra-group-head">
                                <h3>{{ $infraGroup['title'] }}</h3>
                            </div>

                            <div class="rgu-educationn-infra-grid">
                                @foreach ($infraGroup['images'] as $imgIdx => $imgSrc)
                                    <figure class="rgu-educationn-infra-card">
                                        <div class="rgu-educationn-infra-media">
                                            <img src="{{ $imgSrc }}"
                                                alt="{{ $infraGroup['title'] }} {{ $imgIdx + 1 }}"
                                                loading="lazy" decoding="async">
                                        </div>
                                    </figure>
                                @endforeach
                            </div>
                        </div>
                    @endforeach

                </div>

            </section>


        </section>

        <style>
            /* =========================================================
       RGU FORESTRY PAGE
       PART 1 — COMPLETE CSS
       ========================================================= */

            .rgu-educationn-page {

                --forestry-blue: #2B4D82;
                --forestry-blue-dark: #203D6A;
                --forestry-orange: #F7941D;
                --forestry-bg: #FFF9F1;
                --forestry-white: #FFFFFF;

                width: 100%;

                overflow: hidden;

                color: var(--forestry-blue);

                font-family:
                    "Times New Roman",
                    Times,
                    serif;

                background:
                    var(--forestry-bg);
            }


            .rgu-educationn-page *,
            .rgu-educationn-page *::before,
            .rgu-educationn-page *::after {

                box-sizing: border-box;
            }


            /* =========================================================
       CONTAINER
       ========================================================= */

            .rgu-educationn-container {

                width: min(1300px,
                        calc(100% - 50px));

                margin-left: auto;
                margin-right: auto;
            }


            /* =========================================================
       PAGE HEADING
       ========================================================= */

            .rgu-educationn-page-heading {

                text-align: center;

                padding:
                    18px 20px 38px;
            }


            .rgu-educationn-page-heading h1 {

                margin: 0;

                color: var(--forestry-blue);

                font-size:
                    clamp(28px,
                        3vw,
                        38px);

                font-weight: 400;

                line-height: 1.15;
            }


            .rgu-educationn-page-heading h1 span {

                color: var(--forestry-orange);
            }


            .rgu-educationn-school-name {

                margin:
                    5px 0 0;

                color: var(--forestry-blue);

                font-size: 18px !important;

                line-height: 1.3;
            }


            /* =========================================================
       ABOUT SECTION
       ========================================================= */

            .rgu-educationn-about {

                padding:
                    0 0 45px;

                padding-top: 40px;
            }


            .rgu-educationn-about-grid {

                display: grid;

                grid-template-columns:
                    0.9fr 1.1fr;

                align-items: center;

                gap: 28px;
            }


            /* =========================================================
       ABOUT IMAGE
       ========================================================= */

            .rgu-educationn-about-image {

                width: 100%;

                max-width: 600px;

                margin: 0 auto;

                overflow: hidden;

                border-radius: 20px;
            }


            .rgu-educationn-about-image img {

                display: block;

                width: 100%;

                height: 300px;

                object-fit: cover;
            }


            /* =========================================================
       ABOUT CONTENT
       ========================================================= */

            .rgu-educationn-about-content {

                padding-right: 8px;
            }


            .rgu-educationn-about-content h2 {

                margin:
                    0 0 14px;

                color: var(--forestry-blue);

                font-size: 25px;

                font-weight: 400;

                line-height: 1.2;
            }


            .rgu-educationn-about-content h2 span {

                color: var(--forestry-orange);
            }


            /* =========================================================
       PARAGRAPH
       ========================================================= */

            .rgu-educationn-page p {

                font-size: 18px;

                line-height: 1.6;

                color: var(--forestry-blue);
            }


            .rgu-educationn-about-content p {

                margin: 0;

                text-align: justify;
            }


            /* =========================================================
       SECTION TITLE
       ========================================================= */

            .rgu-educationn-section-title {

                text-align: center;

                margin-bottom: 24px;
            }


            .rgu-educationn-section-title h2 {

                margin: 0;

                color: var(--forestry-blue);

                font-size: 25px;

                font-weight: 400;

                line-height: 1.2;
            }


            .rgu-educationn-section-title h2 span {

                color: var(--forestry-orange);
            }


            /* =========================================================
       VISION & MISSION SECTION
       ========================================================= */

            .rgu-educationn-vision-section {

                padding:
                    0 0 25px;
            }


            /* =========================================================
       VISION & MISSION CARD
       ========================================================= */

            .rgu-educationn-vision-card {

                background:
                    var(--forestry-white);

                border-top:
                    2px solid var(--forestry-orange);

                border-radius: 7px;

                padding:
                    18px 22px;

                box-shadow:
                    0 7px 20px rgba(0, 0, 0, 0.07);
            }


            /* =========================================================
       VISION / MISSION BLOCK
       ========================================================= */

            .rgu-educationn-vm-block {

                margin-bottom: 15px;
            }


            .rgu-educationn-vm-block:last-child {

                margin-bottom: 0;
            }


            .rgu-educationn-vm-block h3 {

                margin:
                    0 8px;

                color: var(--forestry-blue);

                font-size: 17px;

                font-weight: 400;
            }


            .rgu-educationn-vm-block ul {

                margin: 0;

                padding-left: 19px;

                list-style: none;
            }


            .rgu-educationn-vm-block li {

                position: relative;

                margin-bottom: 7px;

                padding-left: 9px;

                color: var(--forestry-blue);

                font-size: 18px;

                line-height: 1.45;
            }


            .rgu-educationn-vm-block li::before {

                content: "";

                position: absolute;

                left: -10px;

                top: 7px;

                width: 5px;
                height: 5px;

                border:
                    1px solid var(--forestry-orange);

                background:
                    transparent;
            }


            /* =========================================================
       COURSES SECTION
       ========================================================= */

            .rgu-educationn-courses-section {

                padding:
                    0 0 40px;
            }


            /* =========================================================
       COURSE ITEM
       ========================================================= */

            .rgu-educationn-course-item {

                margin-bottom: 14px;
            }


            /* =========================================================
       COURSE HEADER
       ========================================================= */

            .rgu-educationn-course-header {

                position: relative;

                min-height: 52px;

                display: flex;

                align-items: center;

                padding:
                    0 12px;

                background:
                    var(--forestry-blue);

                color:
                    #FFFFFF;

                border-radius: 4px;

                font-size: 18px;

                font-weight: 700;

                overflow: hidden;
            }


            /* =========================================================
       COURSE ACTIONS
       ========================================================= */

            .rgu-educationn-course-actions {

                margin-left: auto;

                position: relative;

                z-index: 3;

                display: flex;

                align-items: center;
            }


            /* =========================================================
       DETAILS BUTTON
       ========================================================= */

            .rgu-educationn-details-btn {

                display: inline-flex;

                align-items: center;

                justify-content: center;

                min-width: 68px;

                height: 30px;

                padding:
                    0 10px;

                background:
                    var(--forestry-orange);

                color:
                    #FFFFFF;

                border:
                    1px solid var(--forestry-orange);

                border-radius: 2px;

                font-family:
                    "Times New Roman",
                    Times,
                    serif;

                font-size: 11px;

                font-weight: 700;

                text-decoration: none;

                transition:
                    all 0.2s ease;
            }


            .rgu-educationn-details-btn:hover {

                background:
                    #FFFFFF;

                color:
                    var(--forestry-orange);
            }


            /* =========================================================
       ORANGE CORNER
       ========================================================= */

            .rgu-educationn-course-corner {

                position: absolute;

                right: 0;
                bottom: 0;

                width: 0;
                height: 0;

                border-left:
                    12px solid transparent;

                border-bottom:
                    12px solid var(--forestry-orange);
            }


            /* =========================================================
       COURSE DURATION
       ========================================================= */

            .rgu-educationn-course-duration {

                width:
                    calc(100% - 30px);

                min-height: 43px;

                margin:
                    0 auto;

                display: flex;

                align-items: center;

                justify-content: space-between;

                flex-wrap: wrap;

                gap: 6px 16px;

                padding:
                    8px 16px;

                background:
                    #FFFFFF;

                color:
                    var(--forestry-blue);

                box-shadow:
                    0 4px 10px rgba(0, 0, 0, 0.06);

                border-radius:
                    0 0 3px 3px;

                font-size: 18px;
            }


            .rgu-educationn-course-duration strong {

                font-weight: 700;
            }


            /* =========================================================
       INFRASTRUCTURE SECTION
       ========================================================= */

            .rgu-educationn-infra-section {

                padding:
                    15px 0 60px;
            }


            .rgu-educationn-infra-group {

                margin-bottom: 38px;
            }


            .rgu-educationn-infra-group:last-child {

                margin-bottom: 0;
            }


            .rgu-educationn-infra-group-head {

                display: flex;

                align-items: center;

                gap: 12px;

                margin-bottom: 18px;

                padding-bottom: 10px;

                border-bottom: 2px solid rgba(43, 77, 130, 0.14);
            }


            .rgu-educationn-infra-group-head::before {

                content: "";

                width: 5px;

                height: 24px;

                border-radius: 3px;

                background: var(--forestry-orange);

                flex-shrink: 0;
            }


            .rgu-educationn-infra-group-head h3 {

                margin: 0;

                color: var(--forestry-blue);

                font-size: 24px;

                font-weight: 700;

                line-height: 1.25;
            }


            .rgu-educationn-infra-grid {

                display: grid;

                grid-template-columns: repeat(3, 1fr);

                gap: 22px;
            }


            .rgu-educationn-infra-card {

                margin: 0;

                display: flex;

                flex-direction: column;

                background:
                    var(--forestry-white);

                border-top:
                    3px solid var(--forestry-orange);

                border-radius: 7px;

                overflow: hidden;

                box-shadow:
                    0 7px 20px rgba(0, 0, 0, 0.08);

                transition:
                    transform 0.3s ease,
                    box-shadow 0.3s ease;
            }


            .rgu-educationn-infra-card:hover {

                transform: translateY(-4px);

                box-shadow:
                    0 14px 28px rgba(43, 77, 130, 0.14);
            }


            .rgu-educationn-infra-wide {

                grid-column: span 2;
            }


            .rgu-educationn-infra-media {

                width: 100%;

                flex: 1;

                min-height: 300px;

                height: 300px;

                overflow: hidden;

                background: #eef2f7;
            }


            .rgu-educationn-infra-wide .rgu-educationn-infra-media {

                min-height: 380px;

                height: 380px;
            }


            .rgu-educationn-infra-wide .rgu-educationn-infra-media img {

                object-position: center top;
            }


            .rgu-educationn-infra-media img {

                width: 100%;

                height: 100%;

                object-fit: cover;

                display: block;

                transition: transform 0.45s ease;
            }


            .rgu-educationn-infra-card:hover .rgu-educationn-infra-media img {

                transform: scale(1.04);
            }


            @media (max-width: 991px) {

                .rgu-educationn-infra-grid {

                    grid-template-columns: repeat(2, 1fr);

                    gap: 16px;
                }


                .rgu-educationn-infra-wide {

                    grid-column: span 2;
                }


                .rgu-educationn-infra-media {

                    min-height: 250px;

                    height: 250px;
                }


                .rgu-educationn-infra-wide .rgu-educationn-infra-media {

                    min-height: 310px;

                    height: 310px;
                }
            }


            @media (max-width: 600px) {

                .rgu-educationn-infra-grid {

                    grid-template-columns: 1fr;

                    gap: 14px;
                }


                .rgu-educationn-infra-wide {

                    grid-column: span 1;
                }


                .rgu-educationn-infra-media {

                    min-height: 220px;

                    height: 220px;
                }


                .rgu-educationn-infra-wide .rgu-educationn-infra-media {

                    min-height: 260px;

                    height: 260px;
                }
            }


            /* =========================================================
       TABLET
       ========================================================= */

            @media (max-width: 991px) {

                .rgu-educationn-container {

                    width:
                        min(92%,
                            760px);
                }


                .rgu-educationn-about-grid {

                    grid-template-columns: 1fr;

                    gap: 25px;
                }


                .rgu-educationn-about-image {

                    max-width: 500px;
                }


                .rgu-educationn-about-content {

                    padding-right: 0;
                }

            }


            /* =========================================================
       MOBILE
       ========================================================= */

            @media (max-width: 767px) {

                .rgu-educationn-container {

                    width:
                        calc(100% - 28px);
                }


                .rgu-educationn-page-heading {

                    padding:
                        16px 12px 28px;
                }


                .rgu-educationn-page-heading h1 {

                    font-size: 27px;
                }


                .rgu-educationn-school-name {

                    font-size: 16px !important;
                }


                .rgu-educationn-about {

                    padding-bottom: 35px;
                }


                .rgu-educationn-about-image {

                    max-width: 100%;
                }


                .rgu-educationn-about-image img {

                    height: 260px;
                }


                .rgu-educationn-about-content h2 {

                    font-size: 24px;
                }


                .rgu-educationn-page p {

                    font-size: 18px !important;

                    line-height: 1.55;
                }


                .rgu-educationn-section-title h2 {

                    font-size: 24px;
                }


                .rgu-educationn-vision-card {

                    padding:
                        15px 16px;
                }


                .rgu-educationn-course-header {

                    min-height: 50px;

                    padding:
                        0 10px;

                    font-size: 18px;
                }


                .rgu-educationn-details-btn {

                    min-width: 64px;

                    height: 28px;

                    font-size: 10px;

                    padding:
                        0 8px;
                }


                .rgu-educationn-course-duration {

                    width:
                        calc(100% - 22px);

                    min-height: 42px;

                    font-size: 12px;
                }

            }


            /* =========================================================
       SMALL MOBILE
       ========================================================= */

            @media (max-width: 480px) {

                .rgu-educationn-page-heading h1 {

                    font-size: 24px;
                }


                .rgu-educationn-school-name {

                    font-size: 15px !important;
                }


                .rgu-educationn-about-image img {

                    height: 230px;
                }


                .rgu-educationn-about-content h2 {

                    font-size: 22px;
                }


                .rgu-educationn-section-title h2 {

                    font-size: 22px;
                }


                .rgu-educationn-course-header {

                    font-size: 18px;
                }

            }
        </style>

        <!-- =========================================================
         COURSES STRUCTURE & SYLLABUS
         ========================================================= -->

        <!-- <section class="rgu-educationn-syllabus-section" id="rgu-educationn-syllabus">

                <div class="rgu-educationn-container">

                    <div class="rgu-educationn-section-title">

                        <h2>
                            Courses Structure
                            <span>and Syllabus</span>
                        </h2>

                    </div> -->


        <!-- =================================================
                 UNDER GRADUATE
                 ================================================= -->

        <!-- <div class="rgu-educationn-accordion-item active">

                        <button type="button" class="rgu-educationn-accordion-header"
                            onclick="rguForestryToggleAccordion(this)">

                            <span>
                                <i class="fa fa-graduation-cap"></i>
                                Under Graduate
                            </span>

                            <i class="fa fa-chevron-up rgu-educationn-accordion-arrow"></i>

                        </button>


                        <div class="rgu-educationn-accordion-content">

                            <a href="#" class="rgu-educationn-syllabus-link">

                                <span>
                                    <i class="fa fa-file-alt"></i>

                                    Structure of Syllabus - BA B.Ed (Secondary)
                                </span>

                                <i class="fa fa-download"></i>

                            </a>


                            <a href="#" class="rgu-educationn-syllabus-link">

                                <span>
                                    <i class="fa fa-file-alt"></i>

                                    Detailed Syllabus - BA B.Ed (Secondary)
                                </span>

                                <i class="fa fa-download"></i>

                            </a>

                            <div style="height: 2px; background-color: #18345C; border-radius: 20px;"></div>

                             <a href="#" class="rgu-educationn-syllabus-link">

                                <span>
                                    <i class="fa fa-file-alt"></i>

                                    Structure of Syllabus - B.Sc B.Ed (Secondary)
                                </span>

                                <i class="fa fa-download"></i>

                            </a>


                            <a href="#" class="rgu-educationn-syllabus-link">

                                <span>
                                    <i class="fa fa-file-alt"></i>

                                    Detailed Syllabus - B.Sc B.Ed (Secondary)
                                </span>

                                <i class="fa fa-download"></i>

                            </a>

                            <div style="height: 2px; background-color: #18345C; border-radius: 20px;"></div>


                             <a href="#" class="rgu-educationn-syllabus-link">

                                <span>
                                    <i class="fa fa-file-alt"></i>

                                    Structure of Syllabus - B.Sc B.Ed (Middle)
                                </span>

                                <i class="fa fa-download"></i>

                            </a>


                            <a href="#" class="rgu-educationn-syllabus-link">

                                <span>
                                    <i class="fa fa-file-alt"></i>

                                    Detailed Syllabus - B.Sc B.Ed (Middle)
                                </span>

                                <i class="fa fa-download"></i>

                            </a>

                            <div style="height: 2px; background-color: #18345C; border-radius: 20px;"></div>

                             <a href="#" class="rgu-educationn-syllabus-link">

                                <span>
                                    <i class="fa fa-file-alt"></i>

                                    Structure of Syllabus - B.Com B.Ed (Secondary)
                                </span>

                                <i class="fa fa-download"></i>

                            </a>


                            <a href="#" class="rgu-educationn-syllabus-link">

                                <span>
                                    <i class="fa fa-file-alt"></i>

                                    Detailed Syllabus - B.Com B.Ed (Secondary)
                                </span>

                                <i class="fa fa-download"></i>

                            </a>

                        </div>

                    </div> -->


        <!-- =================================================
                 POST GRADUATE
                 ================================================= -->

        <!-- <div class="rgu-educationn-accordion-item">

                        <button type="button" class="rgu-educationn-accordion-header"
                            onclick="rguForestryToggleAccordion(this)">

                            <span>
                                <i class="fa fa-graduation-cap"></i>
                                Post Graduate
                            </span>

                            <i class="fa fa-chevron-down rgu-educationn-accordion-arrow"></i>

                        </button>


                        <div class="rgu-educationn-accordion-content">

                            <a href="#" class="rgu-educationn-syllabus-link">

                                <span>
                                    <i class="fa fa-file-alt"></i>

                                    Structure of Syllabus - M.Sc. Forestry
                                </span>

                                <i class="fa fa-download"></i>

                            </a>


                            <a href="#" class="rgu-educationn-syllabus-link">

                                <span>
                                    <i class="fa fa-file-alt"></i>

                                    Detailed Syllabus - M.Sc. Forestry
                                </span>

                                <i class="fa fa-download"></i>

                            </a>

                        </div>

                    </div> -->


        <!-- =================================================
                 DOCTORAL PROGRAMME
                 ================================================= -->

        <!-- <div class="rgu-educationn-accordion-item">

                        <button type="button" class="rgu-educationn-accordion-header"
                            onclick="rguForestryToggleAccordion(this)">

                            <span>
                                <i class="fa fa-book"></i>
                                Doctoral Programme
                            </span>

                            <i class="fa fa-chevron-down rgu-educationn-accordion-arrow"></i>

                        </button>


                        <div class="rgu-educationn-accordion-content">

                            <div class="rgu-educationn-phd-content">

                                <p>
                                    Explore the Doctoral Programme in Forestry,
                                    including programme details, eligibility,
                                    research areas and other relevant information.
                                </p>


                                <a href="phd-forestry.html" class="rgu-educationn-phd-explore">
                                    Click here to explore
                                    <i class="fa fa-arrow-right"></i>
                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            </section> -->


        <style>
            /* =========================================================
       COURSES STRUCTURE & SYLLABUS
       ========================================================= */

            .rgu-educationn-syllabus-section {

                padding:
                    8px 0 38px;

                background:
                    var(--forestry-bg);
            }


            /* =========================================================
       ACCORDION ITEM
       ========================================================= */

            .rgu-educationn-accordion-item {

                margin-bottom: 8px;

                border-radius: 5px;

                overflow: hidden;
            }


            /* =========================================================
       ACCORDION HEADER
       ========================================================= */

            .rgu-educationn-accordion-header {

                width: 100%;

                min-height: 46px;

                display: flex;

                align-items: center;

                justify-content: space-between;

                padding:
                    0 13px;

                border: 0;

                outline: none;

                background:
                    var(--forestry-blue);

                color:
                    #FFFFFF;

                font-family:
                    "Times New Roman",
                    Times,
                    serif;

                font-size: 18px;

                font-weight: 700;

                text-align: left;

                cursor: pointer;

                transition:
                    background 0.2s ease;
            }


            .rgu-educationn-accordion-header:hover {

                background:
                    var(--forestry-blue-dark);
            }


            /* Left Content */

            .rgu-educationn-accordion-header>span {

                display: flex;

                align-items: center;

                gap: 8px;
            }


            .rgu-educationn-accordion-header>span i {

                font-size: 12px;
            }


            /* Arrow */

            .rgu-educationn-accordion-arrow {

                font-size: 11px;

                transition:
                    transform 0.25s ease;
            }


            /* =========================================================
       ACCORDION CONTENT
       ========================================================= */

            .rgu-educationn-accordion-content {

                display: none;

                background:
                    #FFFFFF;

                padding:
                    5px 13px 7px;
            }


            .rgu-educationn-accordion-item.active .rgu-educationn-accordion-content {

                display: block;
            }


            /* =========================================================
       SYLLABUS LINKS
       ========================================================= */

            .rgu-educationn-syllabus-link {

                min-height: 36px;

                display: flex;

                align-items: center;

                justify-content: space-between;

                padding:
                    5px 2px;

                color:
                    var(--forestry-blue);

                text-decoration: none;

                font-size: 18px;

                border-bottom:
                    1px solid rgba(43, 77, 130, 0.08);

                transition:
                    color 0.2s ease,
                    padding-left 0.2s ease;
            }


            .rgu-educationn-syllabus-link:last-child {

                border-bottom: 0;
            }


            .rgu-educationn-syllabus-link span {

                display: flex;

                align-items: center;

                gap: 8px;
            }


            .rgu-educationn-syllabus-link span i {

                font-size: 11px;
            }


            .rgu-educationn-syllabus-link>i {

                color:
                    var(--forestry-orange);

                font-size: 18px;
            }


            .rgu-educationn-syllabus-link:hover {

                color:
                    var(--forestry-orange);

                padding-left: 7px;
            }


            /* =========================================================
       PHD CONTENT
       ========================================================= */

            .rgu-educationn-phd-content {

                padding:
                    4px 2px 5px;
            }


            .rgu-educationn-phd-content p {

                margin:
                    0 0 7px;

                font-size: 18px !important;

                line-height: 1.5;
            }


            /* =========================================================
       CLICK HERE TO EXPLORE
       ========================================================= */

            .rgu-educationn-phd-explore {

                display: inline-flex;

                align-items: center;

                gap: 7px;

                color:
                    var(--forestry-orange);

                text-decoration: none;

                font-size: 18px;

                font-weight: 700;

                transition:
                    gap 0.2s ease,
                    color 0.2s ease;
            }


            .rgu-educationn-phd-explore:hover {

                color:
                    var(--forestry-blue);

                gap: 11px;
            }


            /* =========================================================
       EVENT HIGHLIGHTS
       ========================================================= */

            .rgu-educationn-events-section {

                padding:
                    0 0 45px;

                background:
                    var(--forestry-bg);
            }


            /* =========================================================
       EVENT ITEM
       ========================================================= */

            .rgu-educationn-event-item {

                margin-bottom: 8px;

                background:
                    #FFFFFF;

                border-top:
                    2px solid var(--forestry-orange);

                border-radius: 6px;

                overflow: hidden;

                box-shadow:
                    0 3px 12px rgba(0, 0, 0, 0.055);
            }


            /* =========================================================
       EVENT HEADER
       ========================================================= */

            .rgu-educationn-event-header {

                width: 100%;

                display: flex;

                align-items: flex-start;

                justify-content: space-between;

                gap: 15px;

                padding:
                    10px 12px;

                border: 0;

                outline: none;

                background:
                    #FFFFFF;

                color:
                    var(--forestry-blue);

                font-family:
                    "Times New Roman",
                    Times,
                    serif;

                font-size: 18px;

                line-height: 1.45;

                text-align: left;

                cursor: pointer;
            }


            .rgu-educationn-event-header>span {

                flex: 1;
            }


            .rgu-educationn-event-arrow {

                flex-shrink: 0;

                margin-top: 2px;

                font-size: 10px;

                color:
                    var(--forestry-blue);
            }


            /* =========================================================
       EVENT CONTENT
       ========================================================= */

            .rgu-educationn-event-content {

                display: none;

                padding:
                    3px 12px 14px;

                background:
                    #FFFFFF;
            }


            .rgu-educationn-event-item.active .rgu-educationn-event-content {

                display: block;
            }


            /* =========================================================
       EVENT IMAGE
       ========================================================= */

            .rgu-educationn-event-image {

                display: block;

                width: 100%;

                max-width: 100%;

                height: auto;

                max-height: 500px;

                object-fit: contain;

                margin:
                    3px auto 0;

                border-radius: 3px;
            }


            /* =========================================================
       EVENT HOVER
       ========================================================= */

            .rgu-educationn-event-header:hover {

                color:
                    var(--forestry-orange);
            }


            /* =========================================================
       TABLET
       ========================================================= */

            @media (max-width: 991px) {

                .rgu-educationn-event-image {

                    max-height: 450px;
                }

            }


            /* =========================================================
       MOBILE
       ========================================================= */

            @media (max-width: 767px) {

                .rgu-educationn-syllabus-section {

                    padding-bottom: 30px;
                }


                .rgu-educationn-accordion-header {

                    min-height: 43px;

                    padding:
                        0 10px;

                    font-size: 18px;
                }


                .rgu-educationn-accordion-content {

                    padding:
                        4px 10px 6px;
                }


                .rgu-educationn-syllabus-link {

                    min-height: 38px;

                    font-size: 12px;
                }


                .rgu-educationn-phd-content p {

                    font-size: 18px !important;

                    line-height: 1.5;
                }


                .rgu-educationn-phd-explore {

                    font-size: 18px;
                }


                .rgu-educationn-event-header {

                    padding:
                        9px 10px;

                    font-size: 12px;

                    line-height: 1.45;
                }


                .rgu-educationn-event-content {

                    padding:
                        3px 10px 10px;
                }


                .rgu-educationn-event-image {

                    max-height: 350px;

                    object-fit: contain;
                }

            }
        </style>



    </section>

    <style>
        /* =========================================================
       BOARD OF STUDIES
       ========================================================= */

        .rgu-educationn-bos-section {

            padding:
                0 0 35px;

            background:
                var(--forestry-bg);
        }


        /* =========================================================
       BOS ITEM
       ========================================================= */

        .rgu-educationn-bos-item {

            margin-bottom: 8px;

            border-radius: 6px;

            overflow: hidden;

            background:
                #FFFFFF;
        }


        /* =========================================================
       BOS HEADER
       ========================================================= */

        .rgu-educationn-bos-header {

            width: 100%;

            min-height: 45px;

            display: flex;

            align-items: center;

            justify-content: space-between;

            padding:
                0 13px;

            border: 0;

            outline: none;

            background:
                var(--forestry-blue);

            color:
                #FFFFFF;

            font-family:
                "Times New Roman",
                Times,
                serif;

            font-size: 18px;

            font-weight: 700;

            text-align: left;

            cursor: pointer;
        }


        .rgu-educationn-bos-header:hover {

            background:
                var(--forestry-blue-dark);
        }


        .rgu-educationn-bos-arrow {

            font-size: 11px;
        }


        /* =========================================================
       BOS CONTENT
       ========================================================= */

        .rgu-educationn-bos-content {

            display: none;

            padding:
                10px;

            background:
                #FFFFFF;
        }


        .rgu-educationn-bos-item.active .rgu-educationn-bos-content {

            display: block;
        }


        /* =========================================================
       TABLE WRAPPER
       ========================================================= */

        .rgu-educationn-table-wrapper {

            width: 100%;

            overflow-x: auto;

            -webkit-overflow-scrolling: touch;
        }


        /* =========================================================
       BOS TABLE
       ========================================================= */

        .rgu-educationn-bos-table {

            width: 100%;

            border-collapse: collapse;

            color:
                var(--forestry-blue);

            font-family:
                "Times New Roman",
                Times,
                serif;

            font-size: 16px;
        }


        /* =========================================================
       TABLE HEADER
       ========================================================= */

        .rgu-educationn-bos-table thead th {

            padding:
                9px 10px;

            background:
                #18345C;

            color:
                #FFFFFF;

            border:
                1px solid #18345C;

            font-weight: 700;

            text-align: left;

            white-space: nowrap;
        }


        /* =========================================================
       TABLE BODY
       ========================================================= */

        .rgu-educationn-bos-table tbody td {

            padding:
                8px 10px;

            border:
                1px solid #E5E5E5;

            background:
                #FFFFFF;

            vertical-align: middle;

            line-height: 1.4;
        }


        /* S.No. */

        .rgu-educationn-bos-table th:first-child,
        .rgu-educationn-bos-table td:first-child {

            width: 55px;

            text-align: center;
        }


        /* =========================================================
       TABLE HOVER
       ========================================================= */

        .rgu-educationn-bos-table tbody tr:hover td {

            background:
                #FFF9F1;
        }


        /* =========================================================
       DRC
       ========================================================= */

        .rgu-educationn-drc-item {

            margin-bottom: 8px;

            border-radius: 6px;

            overflow: hidden;
        }


        /* =========================================================
       DRC HEADER
       ========================================================= */

        .rgu-educationn-drc-header {

            width: 100%;

            min-height: 45px;

            display: flex;

            align-items: center;

            justify-content: space-between;

            padding:
                0 13px;

            border: 0;

            outline: none;

            background:
                var(--forestry-blue);

            color:
                #FFFFFF;

            font-family:
                "Times New Roman",
                Times,
                serif;

            font-size: 18px;

            font-weight: 700;

            text-align: left;

            cursor: pointer;
        }


        .rgu-educationn-drc-header:hover {

            background:
                var(--forestry-blue-dark);
        }


        .rgu-educationn-drc-arrow {

            font-size: 11px;
        }


        /* =========================================================
       DRC CONTENT
       ========================================================= */

        .rgu-educationn-drc-content {

            display: none;

            padding:
                12px;

            background:
                #FFFFFF;
        }


        .rgu-educationn-drc-item.active .rgu-educationn-drc-content {

            display: block;
        }


        .rgu-educationn-drc-placeholder p {

            margin:
                0;

            font-size: 18px !important;

            line-height: 1.5;
        }


        /* =========================================================
       FLOATING NAVIGATION
       ========================================================= */

        .rgu-educationn-floating-nav {

            position: fixed;

            left: 8px;

            top: 50%;

            transform:
                translateY(-50%);

            z-index: 999;

            display: flex;

            flex-direction: column;

            gap: 6px;
        }


        /* =========================================================
       FLOATING BUTTON
       ========================================================= */

        .rgu-educationn-floating-btn {

            width: 52px;

            height: 52px;

            display: flex;

            align-items: center;

            justify-content: center;

            background:
                var(--forestry-orange);

            color:
                #FFFFFF;

            border-radius: 6px;

            text-decoration: none;

            box-shadow:
                0 3px 7px rgba(0, 0, 0, 0.2);

            font-size: 18px;

            transition:
                transform 0.2s ease,
                background 0.2s ease;
        }


        .rgu-educationn-floating-btn:hover {

            background:
                var(--forestry-blue);

            color:
                #FFFFFF;

            transform:
                translateX(3px);
        }


        /* =========================================================
       MOBILE FLOATING NAV
       ========================================================= */

        @media (max-width: 767px) {

            .rgu-educationn-floating-nav {

                left: 5px;

                gap: 5px;
            }


            .rgu-educationn-floating-btn {

                width: 30px;

                height: 30px;

                font-size: 12px;

                border-radius: 5px;
            }


            .rgu-educationn-bos-header,
            .rgu-educationn-drc-header {

                min-height: 43px;

                padding:
                    0 10px;

                font-size: 18px;
            }


            .rgu-educationn-bos-content {

                padding: 6px;
            }


            .rgu-educationn-bos-table {

                min-width: 700px;

                font-size: 11px;
            }


            .rgu-educationn-bos-table thead th,
            .rgu-educationn-bos-table tbody td {

                padding:
                    7px 8px;
            }

        }
    </style>

    <script>
        /* =========================================================
               BOARD OF STUDIES ACCORDION
               ========================================================= */

        function rguForestryToggleBOS(button) {

            const item = button.closest(
                ".rgu-educationn-bos-item"
            );

            const arrow = button.querySelector(
                ".rgu-educationn-bos-arrow"
            );

            const isActive =
                item.classList.contains("active");


            if (isActive) {

                item.classList.remove("active");

                arrow.classList.remove(
                    "fa-minus"
                );

                arrow.classList.add(
                    "fa-plus"
                );

            } else {

                item.classList.add("active");

                arrow.classList.remove(
                    "fa-plus"
                );

                arrow.classList.add(
                    "fa-minus"
                );

            }

        }



        /* =========================================================
           DEPARTMENTAL RESEARCH COMMITTEE
           ========================================================= */

        function rguForestryToggleDRC(button) {

            const item = button.closest(
                ".rgu-educationn-drc-item"
            );

            const arrow = button.querySelector(
                ".rgu-educationn-drc-arrow"
            );

            const isActive =
                item.classList.contains("active");


            if (isActive) {

                item.classList.remove("active");

                arrow.classList.remove(
                    "fa-minus"
                );

                arrow.classList.add(
                    "fa-plus"
                );

            } else {

                item.classList.add("active");

                arrow.classList.remove(
                    "fa-plus"
                );

                arrow.classList.add(
                    "fa-minus"
                );

            }

        }



        /* =========================================================
           SMOOTH SCROLL FOR FLOATING NAVIGATION
           ========================================================= */

        document
            .querySelectorAll(
                ".rgu-educationn-floating-btn"
            )
            .forEach(function(button) {

                button.addEventListener(
                    "click",
                    function(event) {

                        const targetId =
                            this.getAttribute("href");

                        const target =
                            document.querySelector(targetId);

                        if (target) {

                            event.preventDefault();

                            target.scrollIntoView({
                                behavior: "smooth",
                                block: "start"
                            });

                        }

                    }
                );

            });
    </script>

    <script>
        /* =========================================================
               FORESTRY SYLLABUS ACCORDION
               ========================================================= */

        function rguForestryToggleAccordion(button) {

            const item = button.closest(
                ".rgu-educationn-accordion-item"
            );

            const arrow = button.querySelector(
                ".rgu-educationn-accordion-arrow"
            );

            const isActive = item.classList.contains("active");


            /* Close all accordion items */

            document
                .querySelectorAll(
                    ".rgu-educationn-accordion-item"
                )
                .forEach(function(otherItem) {

                    otherItem.classList.remove("active");

                    const otherArrow =
                        otherItem.querySelector(
                            ".rgu-educationn-accordion-arrow"
                        );

                    if (otherArrow) {

                        otherArrow.classList.remove(
                            "fa-chevron-up"
                        );

                        otherArrow.classList.add(
                            "fa-chevron-down"
                        );

                    }

                });


            /* Open selected item */

            if (!isActive) {

                item.classList.add("active");

                arrow.classList.remove(
                    "fa-chevron-down"
                );

                arrow.classList.add(
                    "fa-chevron-up"
                );

            }

        }



        /* =========================================================
           FORESTRY EVENT ACCORDION
           ========================================================= */

        function rguForestryToggleEvent(button) {

            const item = button.closest(
                ".rgu-educationn-event-item"
            );

            const arrow = button.querySelector(
                ".rgu-educationn-event-arrow"
            );

            const isActive =
                item.classList.contains("active");


            /* Close all events */

            document
                .querySelectorAll(
                    ".rgu-educationn-event-item"
                )
                .forEach(function(otherItem) {

                    otherItem.classList.remove("active");

                    const otherArrow =
                        otherItem.querySelector(
                            ".rgu-educationn-event-arrow"
                        );

                    if (otherArrow) {

                        otherArrow.classList.remove(
                            "fa-chevron-up"
                        );

                        otherArrow.classList.add(
                            "fa-chevron-down"
                        );

                    }

                });


            /* Open selected event */

            if (!isActive) {

                item.classList.add("active");

                arrow.classList.remove(
                    "fa-chevron-down"
                );

                arrow.classList.add(
                    "fa-chevron-up"
                );

            }

        }
    </script>
@endsection
