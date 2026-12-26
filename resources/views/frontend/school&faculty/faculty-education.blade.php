@extends('frontend.master')
@section('title', 'Faculty | Royal School of Education (RSED)')
@section('content')
@php
    $facultyGroups = [
        [
            'title' => 'B.A. B.Ed. (Secondary)',
            'sheet_name' => 'B.A B.ED Secondary',
            'faculty' => [
                [
                    'name' => 'Dr. Baishali Rajkhowa',
                    'designation' => 'HOD',
                    'initials' => 'BR',
                    'image' => '/mobile-assets/updated-faculty-img/Dr-Baishalee-Rajkhowa-RSL.png',
                    'sl_no' => 1,
                    'b_ed' => 'Yes',
                    'm_ed' => 'Yes',
                    'ma_education' => 'No',
                    'masters_degree_in_school_subject' => 'M.A. English',
                    'b_p_ed' => 'N/A',
                    'm_p_ed' => 'N/A',
                    'subject_of_teaching' => 'Education',
                    'phd_education_or_phd_subject' => 'Yes',
                    'ugc_net_or_equivalent' => 'No',
                    'teaching_experience_years' => '15 Years',
                    'teaching_experience_recognised_school_or_bed_college' => '15 Years',
                    'date_of_initial_appointment_and_ncte_regulation' => null,
                    'joining_date_in_institution' => null,
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
                [
                    'name' => 'Dr. Saswati Bordoloi',
                    'designation' => 'Assistant Professor',
                    'initials' => 'SB',
                    'image' => '/mobile-assets/iks/Dr.SaswatiBordoloi.jpeg',
                    'sl_no' => 1,
                    'b_ed' => 'Yes',
                    'm_ed' => 'No',
                    'ma_education' => 'No',
                    'masters_degree_in_school_subject' => 'M.A. Assamese & Folklore',
                    'b_p_ed' => 'N/A',
                    'm_p_ed' => 'N/A',
                    'subject_of_teaching' => 'History',
                    'phd_education_or_phd_subject' => 'Ph.D. in Faculty of Arts (Folklore Research)',
                    'ugc_net_or_equivalent' => 'Assamese',
                    'teaching_experience_years' => '11 Years',
                    'teaching_experience_recognised_school_or_bed_college' => '5 Years',
                    'date_of_initial_appointment_and_ncte_regulation' => null,
                    'joining_date_in_institution' => null,
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
                [
                    'name' => 'Prof. Chaitali Brahma',
                    'designation' => 'Professor',
                    'initials' => 'CB',
                    'image' => '/mobile-assets/updated-faculty-img/Chaitali.jpeg',
                    'sl_no' => 2,
                    'b_ed' => 'Yes',
                    'm_ed' => 'No',
                    'ma_education' => 'No',
                    'masters_degree_in_school_subject' => 'M.A. Geography',
                    'b_p_ed' => 'N/A',
                    'm_p_ed' => 'N/A',
                    'subject_of_teaching' => 'Geography',
                    'phd_education_or_phd_subject' => 'Ph.D. in Design & Engineering',
                    'ugc_net_or_equivalent' => 'No',
                    'teaching_experience_years' => '10 Years',
                    'teaching_experience_recognised_school_or_bed_college' => '6 Years',
                    'date_of_initial_appointment_and_ncte_regulation' => null,
                    'joining_date_in_institution' => null,
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
                [
                    'name' => 'Ms. Mousumi Bhattacharjee',
                    'designation' => 'Assistant Professor',
                    'initials' => 'MB',
                    'image' => '/new-web/assets/school-img/faculty/MOUSUMI BHATTACHARJEE.JPG.jpeg',
                    'sl_no' => 3,
                    'b_ed' => 'Yes',
                    'm_ed' => 'No',
                    'ma_education' => 'No',
                    'masters_degree_in_school_subject' => 'M.A. Political Science',
                    'b_p_ed' => 'N/A',
                    'm_p_ed' => 'N/A',
                    'subject_of_teaching' => 'Political Science',
                    'phd_education_or_phd_subject' => 'No',
                    'ugc_net_or_equivalent' => 'Yes',
                    'teaching_experience_years' => '28 Years',
                    'teaching_experience_recognised_school_or_bed_college' => '28 Years',
                    'date_of_initial_appointment_and_ncte_regulation' => null,
                    'joining_date_in_institution' => null,
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
                [
                    'name' => 'Prof. Hiren Chandra Nath',
                    'designation' => 'Professor',
                    'initials' => 'HN',
                    'image' => '/mobile-assets/updated-faculty-img/Hiren-Chandra%20Nath-RSLA.png',
                    'sl_no' => 4,
                    'b_ed' => 'Yes',
                    'm_ed' => 'No',
                    'ma_education' => 'No',
                    'masters_degree_in_school_subject' => 'M.A. Economics & M.A. Political Science',
                    'b_p_ed' => 'N/A',
                    'm_p_ed' => 'N/A',
                    'subject_of_teaching' => 'Economics',
                    'phd_education_or_phd_subject' => 'Ph.D. in Criminal Law',
                    'ugc_net_or_equivalent' => 'No',
                    'teaching_experience_years' => '22 Years',
                    'teaching_experience_recognised_school_or_bed_college' => '22 Years',
                    'date_of_initial_appointment_and_ncte_regulation' => null,
                    'joining_date_in_institution' => null,
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
                [
                    'name' => 'Ms. Binita Kumari',
                    'designation' => 'Assistant Professor',
                    'initials' => 'BK',
                    'image' => '/new-web/assets/school-img/faculty/BINITA KUMAR.JPG.jpeg',
                    'sl_no' => 5,
                    'b_ed' => 'Yes',
                    'm_ed' => 'Yes',
                    'ma_education' => 'Yes',
                    'masters_degree_in_school_subject' => null,
                    'b_p_ed' => 'N/A',
                    'm_p_ed' => 'N/A',
                    'subject_of_teaching' => 'Assamese',
                    'phd_education_or_phd_subject' => null,
                    'ugc_net_or_equivalent' => 'Yes',
                    'teaching_experience_years' => '7 Years',
                    'teaching_experience_recognised_school_or_bed_college' => '7 Years',
                    'date_of_initial_appointment_and_ncte_regulation' => null,
                    'joining_date_in_institution' => null,
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
                [
                    'name' => 'Dr. Florence Handique',
                    'designation' => 'Associate Professor',
                    'initials' => 'FH',
                    'image' => '/mobile-assets/updated-faculty-img/Florence-Handique-Rabha.png',
                    'sl_no' => 6,
                    'b_ed' => 'Yes',
                    'm_ed' => 'No',
                    'ma_education' => 'No',
                    'masters_degree_in_school_subject' => 'MCJ',
                    'b_p_ed' => 'N/A',
                    'm_p_ed' => 'N/A',
                    'subject_of_teaching' => 'Communicative Skills in English',
                    'phd_education_or_phd_subject' => 'Ph.D. in Journalism & Mass Comm',
                    'ugc_net_or_equivalent' => 'Yes',
                    'teaching_experience_years' => '30 Years',
                    'teaching_experience_recognised_school_or_bed_college' => '30 Years',
                    'date_of_initial_appointment_and_ncte_regulation' => null,
                    'joining_date_in_institution' => null,
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
                [
                    'name' => 'Ms. Gitarthi Goswami',
                    'designation' => 'Assistant Professor',
                    'initials' => 'GG',
                    'image' => '/mobile-assets/department-all/dept-sanskrit/gitarthi.png',
                    'sl_no' => 7,
                    'b_ed' => 'Yes',
                    'm_ed' => 'No',
                    'ma_education' => 'No',
                    'masters_degree_in_school_subject' => null,
                    'b_p_ed' => 'N/A',
                    'm_p_ed' => 'N/A',
                    'subject_of_teaching' => 'Communicative skills in MIL/Classical Languages (Sanskrit)',
                    'phd_education_or_phd_subject' => 'No',
                    'ugc_net_or_equivalent' => 'Yes',
                    'teaching_experience_years' => '25 Years',
                    'teaching_experience_recognised_school_or_bed_college' => '25 Years',
                    'date_of_initial_appointment_and_ncte_regulation' => null,
                    'joining_date_in_institution' => null,
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
                [
                    'name' => 'Dr. Punita Deori',
                    'designation' => 'Assistant Professor',
                    'initials' => 'PD',
                    'image' => '/new-web/assets/school-img/faculty/Punita.png',
                    'sl_no' => 8,
                    'b_ed' => 'Yes',
                    'm_ed' => 'Yes',
                    'ma_education' => 'Yes',
                    'masters_degree_in_school_subject' => 'Science & Psychology',
                    'b_p_ed' => 'N/A',
                    'm_p_ed' => 'N/A',
                    'subject_of_teaching' => 'Educational Studies',
                    'phd_education_or_phd_subject' => 'Yes',
                    'ugc_net_or_equivalent' => 'Yes',
                    'teaching_experience_years' => '12 Years',
                    'teaching_experience_recognised_school_or_bed_college' => '12 Years',
                    'date_of_initial_appointment_and_ncte_regulation' => null,
                    'joining_date_in_institution' => null,
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
                [
                    'name' => 'Mr. Shankha Shekhar Rakshit',
                    'designation' => 'Assistant Professor',
                    'initials' => 'SR',
                    'image' => '/new-web/assets/school-img/faculty/Shankha Shekhar.png',
                    'sl_no' => 9,
                    'b_ed' => 'Yes',
                    'm_ed' => 'Yes',
                    'ma_education' => 'Yes',
                    'masters_degree_in_school_subject' => 'Psychology',
                    'b_p_ed' => 'N/A',
                    'm_p_ed' => 'N/A',
                    'subject_of_teaching' => 'Educational Studies',
                    'phd_education_or_phd_subject' => 'Yes',
                    'ugc_net_or_equivalent' => 'Yes - Education',
                    'teaching_experience_years' => '2 Years',
                    'teaching_experience_recognised_school_or_bed_college' => '2 Years',
                    'date_of_initial_appointment_and_ncte_regulation' => null,
                    'joining_date_in_institution' => null,
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
                [
                    'name' => 'Dr. Apurba Sarma',
                    'designation' => 'Assistant Professor',
                    'initials' => 'AS',
                    'image' => '/new-web/assets/school-img/faculty/Apurba Sarma.png',
                    'sl_no' => 10,
                    'b_ed' => 'Yes',
                    'm_ed' => 'Yes',
                    'ma_education' => 'Yes',
                    'masters_degree_in_school_subject' => 'Sanskrit',
                    'b_p_ed' => 'N/A',
                    'm_p_ed' => 'N/A',
                    'subject_of_teaching' => 'Educational Studies',
                    'phd_education_or_phd_subject' => 'Yes',
                    'ugc_net_or_equivalent' => 'No',
                    'teaching_experience_years' => '12 Years',
                    'teaching_experience_recognised_school_or_bed_college' => '12 Years',
                    'date_of_initial_appointment_and_ncte_regulation' => null,
                    'joining_date_in_institution' => null,
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
                [
                    'name' => 'Pooja Srivastav',
                    'designation' => 'Assistant Professor',
                    'initials' => 'PS',
                    'image' => '/new-web/assets/school-img/faculty/Pooja Srivastav.png',
                    'sl_no' => 11,
                    'b_ed' => 'Yes',
                    'm_ed' => 'Yes',
                    'ma_education' => 'No',
                    'masters_degree_in_school_subject' => 'Visual Arts',
                    'b_p_ed' => 'N/A',
                    'm_p_ed' => 'N/A',
                    'subject_of_teaching' => 'Arts Education',
                    'phd_education_or_phd_subject' => 'Yes',
                    'ugc_net_or_equivalent' => 'Yes',
                    'teaching_experience_years' => '6 Years',
                    'teaching_experience_recognised_school_or_bed_college' => '6 Years',
                    'date_of_initial_appointment_and_ncte_regulation' => null,
                    'joining_date_in_institution' => null,
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
            ],
        ],
        [
            'title' => 'B.A. B.Ed. (Middle)',
            'sheet_name' => 'B.A B.ED Middle',
            'faculty' => [
                [
                    'name' => 'Ms. Mahua G Kanungoe',
                    'designation' => 'Assistant Professor',
                    'initials' => 'MK',
                    'image' => '/new-web/assets/school-img/faculty/MAHUA G KANUNGOE.jpg.jpeg',
                    'sl_no' => 1,
                    'b_ed' => 'Yes',
                    'm_ed' => 'No',
                    'ma_education' => 'No',
                    'masters_degree_in_school_subject' => 'Geography',
                    'b_p_ed' => 'N/A',
                    'm_p_ed' => 'N/A',
                    'subject_of_teaching' => 'Geography',
                    'phd_education_or_phd_subject' => 'No',
                    'ugc_net_or_equivalent' => 'Yes',
                    'teaching_experience_years' => '16 Years',
                    'teaching_experience_recognised_school_or_bed_college' => '16 Years',
                    'date_of_initial_appointment_and_ncte_regulation' => null,
                    'joining_date_in_institution' => null,
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
                [
                    'name' => 'Dr. Susan Kaji',
                    'designation' => 'Assistant Professor',
                    'initials' => 'SK',
                    'image' => '/new-web/assets/school-img/faculty/Susan Kaji.png',
                    'sl_no' => 2,
                    'b_ed' => 'Yes',
                    'm_ed' => 'Yes',
                    'ma_education' => 'No',
                    'masters_degree_in_school_subject' => 'M.A. Political Science',
                    'b_p_ed' => 'N/A',
                    'm_p_ed' => 'N/A',
                    'subject_of_teaching' => 'Political Science',
                    'phd_education_or_phd_subject' => 'Yes',
                    'ugc_net_or_equivalent' => 'No',
                    'teaching_experience_years' => '5 Years',
                    'teaching_experience_recognised_school_or_bed_college' => '5 Years',
                    'date_of_initial_appointment_and_ncte_regulation' => null,
                    'joining_date_in_institution' => null,
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
                [
                    'name' => 'Nirmali Masahari',
                    'designation' => 'Assistant Professor',
                    'initials' => 'NM',
                    'image' => '/new-web/assets/school-img/faculty/Nirmali Masahari.png',
                    'sl_no' => 3,
                    'b_ed' => 'Yes',
                    'm_ed' => 'Yes',
                    'ma_education' => 'No',
                    'masters_degree_in_school_subject' => 'M.A. History',
                    'b_p_ed' => 'N/A',
                    'm_p_ed' => 'N/A',
                    'subject_of_teaching' => 'History',
                    'phd_education_or_phd_subject' => 'No',
                    'ugc_net_or_equivalent' => 'Yes',
                    'teaching_experience_years' => '0 Years',
                    'teaching_experience_recognised_school_or_bed_college' => '0 Years',
                    'date_of_initial_appointment_and_ncte_regulation' => null,
                    'joining_date_in_institution' => null,
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
                [
                    'name' => 'Dr. Karabi Das',
                    'designation' => 'Assistant Professor',
                    'initials' => 'KD',
                    'image' => '/new-web/assets/school-img/faculty/KARABI DAS.jpg.jpeg',
                    'sl_no' => 4,
                    'b_ed' => 'Yes',
                    'm_ed' => 'Yes',
                    'ma_education' => null,
                    'masters_degree_in_school_subject' => 'Economics',
                    'b_p_ed' => 'N/A',
                    'm_p_ed' => 'N/A',
                    'subject_of_teaching' => 'Economics',
                    'phd_education_or_phd_subject' => 'Ph.D. in Economics',
                    'ugc_net_or_equivalent' => 'No',
                    'teaching_experience_years' => '21 Years',
                    'teaching_experience_recognised_school_or_bed_college' => '21 Years',
                    'date_of_initial_appointment_and_ncte_regulation' => null,
                    'joining_date_in_institution' => null,
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
                [
                    'name' => 'Ms. Mamta Rani Kansal',
                    'designation' => 'Assistant Professor',
                    'initials' => 'MK',
                    'image' => '/new-web/assets/school-img/faculty/MAMTA RANI KANSAL.jpeg',
                    'sl_no' => 5,
                    'b_ed' => 'Yes',
                    'm_ed' => 'No',
                    'ma_education' => 'No',
                    'masters_degree_in_school_subject' => 'M.A. English',
                    'b_p_ed' => 'N/A',
                    'm_p_ed' => 'N/A',
                    'subject_of_teaching' => 'English',
                    'phd_education_or_phd_subject' => 'No',
                    'ugc_net_or_equivalent' => 'Yes',
                    'teaching_experience_years' => '26 Years',
                    'teaching_experience_recognised_school_or_bed_college' => '12 Years',
                    'date_of_initial_appointment_and_ncte_regulation' => null,
                    'joining_date_in_institution' => null,
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
            ],
        ],
        [
            'title' => 'B.Com. B.Ed. (Secondary)',
            'sheet_name' => 'B.COM BED',
            'faculty' => [
                [
                    'name' => 'Prof. Sudip Chakraborty',
                    'designation' => 'Professor',
                    'initials' => 'SC',
                    'image' => '/mobile-assets/updated-faculty-img/Dr-Sudip-Chakraborty.png',
                    'sl_no' => 1,
                    'b_ed' => 'Yes',
                    'm_ed' => 'No',
                    'ma_education' => 'No',
                    'masters_degree_in_school_subject' => 'M.Com. Accountancy',
                    'b_p_ed' => 'N/A',
                    'm_p_ed' => 'N/A',
                    'subject_of_teaching' => 'Accountancy',
                    'phd_education_or_phd_subject' => 'Ph.D. in Micro Finance',
                    'ugc_net_or_equivalent' => 'No',
                    'teaching_experience_years' => '21 Years',
                    'teaching_experience_recognised_school_or_bed_college' => '21 Years',
                    'date_of_initial_appointment_and_ncte_regulation' => null,
                    'joining_date_in_institution' => null,
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
                [
                    'name' => 'Ms. Seema Barooah',
                    'designation' => 'Assistant Professor',
                    'initials' => 'SB',
                    'image' => '/new-web/assets/school-img/faculty/SEEMA BAROOAH.JPG.jpeg',
                    'sl_no' => 2,
                    'b_ed' => 'Yes',
                    'm_ed' => 'No',
                    'ma_education' => 'No',
                    'masters_degree_in_school_subject' => 'M.Com. Management',
                    'b_p_ed' => 'N/A',
                    'm_p_ed' => 'N/A',
                    'subject_of_teaching' => 'Business Studies',
                    'phd_education_or_phd_subject' => 'No',
                    'ugc_net_or_equivalent' => 'Yes',
                    'teaching_experience_years' => '25 Years',
                    'teaching_experience_recognised_school_or_bed_college' => '25 Years',
                    'date_of_initial_appointment_and_ncte_regulation' => null,
                    'joining_date_in_institution' => null,
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
                [
                    'name' => 'Ms. Saptaparna Choudhury',
                    'designation' => 'Assistant Professor',
                    'initials' => 'SC',
                    'image' => '/new-web/assets/school-img/faculty/SAPTAPARNA-CHOWDHURY.webp',
                    'sl_no' => null,
                    'b_ed' => 'Yes',
                    'm_ed' => 'No',
                    'ma_education' => 'No',
                    'masters_degree_in_school_subject' => 'M.A. Economics',
                    'b_p_ed' => 'N/A',
                    'm_p_ed' => 'N/A',
                    'subject_of_teaching' => 'Economics',
                    'phd_education_or_phd_subject' => 'No',
                    'ugc_net_or_equivalent' => 'Yes',
                    'teaching_experience_years' => '15 Years',
                    'teaching_experience_recognised_school_or_bed_college' => '15 Years',
                    'date_of_initial_appointment_and_ncte_regulation' => null,
                    'joining_date_in_institution' => null,
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
                [
                    'name' => 'Mr. Tarak Karmakar',
                    'designation' => 'Assistant Professor',
                    'initials' => 'TK',
                    'image' => '/new-web/assets/school-img/faculty/TARAK KARMAKAR.JPG.jpeg',
                    'sl_no' => null,
                    'b_ed' => 'Yes',
                    'm_ed' => 'No',
                    'ma_education' => 'No',
                    'masters_degree_in_school_subject' => 'M.Sc. Mathematics',
                    'b_p_ed' => 'N/A',
                    'm_p_ed' => 'N/A',
                    'subject_of_teaching' => 'Mathematics',
                    'phd_education_or_phd_subject' => 'No',
                    'ugc_net_or_equivalent' => 'Yes',
                    'teaching_experience_years' => '25 Years',
                    'teaching_experience_recognised_school_or_bed_college' => '22 Years',
                    'date_of_initial_appointment_and_ncte_regulation' => null,
                    'joining_date_in_institution' => null,
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
                [
                    'name' => 'Dr. Sailesh Mishra',
                    'designation' => 'Assistant Professor',
                    'initials' => 'SM',
                    'image' => '/new-web/assets/school-img/faculty/DR SHAILESH MISHRA (2).jpg.jpeg',
                    'sl_no' => null,
                    'b_ed' => 'Yes',
                    'm_ed' => 'No',
                    'ma_education' => 'No',
                    'masters_degree_in_school_subject' => 'M.A. Hindi',
                    'b_p_ed' => 'N/A',
                    'm_p_ed' => 'N/A',
                    'subject_of_teaching' => 'Hindi',
                    'phd_education_or_phd_subject' => 'Ph.D. in Hindi',
                    'ugc_net_or_equivalent' => 'No',
                    'teaching_experience_years' => '20 Years',
                    'teaching_experience_recognised_school_or_bed_college' => '20 Years',
                    'date_of_initial_appointment_and_ncte_regulation' => null,
                    'joining_date_in_institution' => null,
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
                // [
                //     'name' => 'Dr. Neha Kumari Ray',
                //     'designation' => 'Assistant Professor',
                //     'initials' => 'NR',
                //     'image' => '/new-web/assets/school-img/faculty/NEHA KUMARI SAHU.JPG.jpeg',
                //     'sl_no' => null,
                //     'b_ed' => 'Pursuing',
                //     'm_ed' => 'No',
                //     'ma_education' => 'No',
                //     'masters_degree_in_school_subject' => 'M.A. English',
                //     'b_p_ed' => 'N/A',
                //     'm_p_ed' => 'N/A',
                //     'subject_of_teaching' => 'Communicative Skills in English',
                //     'phd_education_or_phd_subject' => 'Ph.D. in English',
                //     'ugc_net_or_equivalent' => 'No',
                //     'teaching_experience_years' => '2 Years',
                //     'teaching_experience_recognised_school_or_bed_college' => '2 Years',
                //     'date_of_initial_appointment_and_ncte_regulation' => null,
                //     'joining_date_in_institution' => null,
                //     'scale_of_pay' => 'As per Sixth Pay Commission',
                // ],
                [
                    'name' => 'Ms. Geetanjali Goswami',
                    'designation' => 'Assistant Professor',
                    'initials' => 'GG',
                    'image' => '/new-web/assets/school-img/faculty/GEETANJALI GOSWAMI.jpg.jpeg',
                    'sl_no' => null,
                    'b_ed' => 'Yes',
                    'm_ed' => 'No',
                    'ma_education' => 'No',
                    'masters_degree_in_school_subject' => 'M.A. Hindi',
                    'b_p_ed' => 'N/A',
                    'm_p_ed' => 'N/A',
                    'subject_of_teaching' => 'MIL',
                    'phd_education_or_phd_subject' => 'No',
                    'ugc_net_or_equivalent' => 'Yes',
                    'teaching_experience_years' => '21 Years',
                    'teaching_experience_recognised_school_or_bed_college' => '21 Years',
                    'date_of_initial_appointment_and_ncte_regulation' => null,
                    'joining_date_in_institution' => null,
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
                [
                    'name' => 'Dr. Sumedha Mukherjee',
                    'designation' => 'Assistant Professor',
                    'initials' => 'SM',
                    'image' => '/new-web/assets/school-img/faculty/Sumedha Mukherjee.png',
                    'sl_no' => null,
                    'b_ed' => 'Yes',
                    'm_ed' => 'Yes',
                    'ma_education' => 'No',
                    'masters_degree_in_school_subject' => 'M.A. in English',
                    'b_p_ed' => 'N/A',
                    'm_p_ed' => 'N/A',
                    'subject_of_teaching' => 'Educational Studies',
                    'phd_education_or_phd_subject' => 'Yes',
                    'ugc_net_or_equivalent' => 'English',
                    'teaching_experience_years' => '1 Years & 6 months',
                    'teaching_experience_recognised_school_or_bed_college' => '1 Years & 6 months',
                    'date_of_initial_appointment_and_ncte_regulation' => null,
                    'joining_date_in_institution' => null,
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
                [
                    'name' => 'Ms. Ishani Basak',
                    'designation' => 'Assistant Professor',
                    'initials' => 'IB',
                    'image' => '/new-web/assets/school-img/faculty/Ishani Basak.png',
                    'sl_no' => null,
                    'b_ed' => 'Yes',
                    'm_ed' => 'Yes',
                    'ma_education' => 'No',
                    'masters_degree_in_school_subject' => 'M.A. in English',
                    'b_p_ed' => 'N/A',
                    'm_p_ed' => 'N/A',
                    'subject_of_teaching' => 'Educational Studies',
                    'phd_education_or_phd_subject' => 'Pursuing',
                    'ugc_net_or_equivalent' => 'Yes',
                    'teaching_experience_years' => '1 Years 7 months',
                    'teaching_experience_recognised_school_or_bed_college' => '1 Years 7 months',
                    'date_of_initial_appointment_and_ncte_regulation' => null,
                    'joining_date_in_institution' => null,
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
            ],
        ],
        [
            'title' => 'B.Sc. B.Ed. (Secondary)',
            'sheet_name' => 'Sheet1',
            'faculty' => [
                [
                    'name' => 'Dr. Suman Agarwal',
                    'designation' => 'Assistant Professor',
                    'initials' => 'SA',
                    'image' => '/mobile-assets/updated-faculty-img/Dr-Suman-Agarwal-RSB.png',
                    'sl_no' => 1,
                    'b_ed' => 'Yes',
                    'm_ed' => 'No',
                    'ma_education' => 'M.Com.',
                    'masters_degree_in_school_subject' => 'HR Mgt(H)',
                    'b_p_ed' => 'No',
                    'm_p_ed' => 'No',
                    'subject_of_teaching' => 'Maths',
                    'phd_education_or_phd_subject' => 'Yes',
                    'ugc_net_or_equivalent' => 'Yes',
                    'teaching_experience_years' => '10 Years',
                    'teaching_experience_recognised_school_or_bed_college' => '3 Years',
                    'date_of_initial_appointment_and_ncte_regulation' => null,
                    'joining_date_in_institution' => null,
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
                [
                    'name' => 'Dr. Abhishek Jana',
                    'designation' => 'Assistant Professor',
                    'initials' => 'AJ',
                    'image' => '/new-web/assets/school-img/faculty/Abhishek Jana.png',
                    'sl_no' => 2,
                    'b_ed' => 'Yes (Physical Science)',
                    'm_ed' => 'No',
                    'ma_education' => 'No',
                    'masters_degree_in_school_subject' => 'M.Sc. Chemistry',
                    'b_p_ed' => 'No',
                    'm_p_ed' => 'No',
                    'subject_of_teaching' => 'Chemistry',
                    'phd_education_or_phd_subject' => 'Ph.D. in Chemistry',
                    'ugc_net_or_equivalent' => 'YES in Chemical Science',
                    'teaching_experience_years' => '2 Years',
                    'teaching_experience_recognised_school_or_bed_college' => '0 Years',
                    'date_of_initial_appointment_and_ncte_regulation' => null,
                    'joining_date_in_institution' => null,
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
                [
                    'name' => 'Dr. Mridushmita Dutta',
                    'designation' => 'Assistant Professor',
                    'initials' => 'MD',
                    'image' => '/new-web/assets/school-img/faculty/MRIDUSMITA DATTA.jpeg',
                    'sl_no' => 3,
                    'b_ed' => 'Yes',
                    'm_ed' => 'No',
                    'ma_education' => 'No',
                    'masters_degree_in_school_subject' => 'Zoology/ Life Science',
                    'b_p_ed' => 'No',
                    'm_p_ed' => 'No',
                    'subject_of_teaching' => 'Economics',
                    'phd_education_or_phd_subject' => 'Ph.D. in Zoology',
                    'ugc_net_or_equivalent' => null,
                    'teaching_experience_years' => '21 Years',
                    'teaching_experience_recognised_school_or_bed_college' => '21 Years',
                    'date_of_initial_appointment_and_ncte_regulation' => null,
                    'joining_date_in_institution' => null,
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
                [
                    'name' => 'Dr. Kanai Sarkar',
                    'designation' => 'Assistant Professor',
                    'initials' => 'KS',
                    'image' => '/new-web/assets/school-img/faculty/kanai Sarkar.png',
                    'sl_no' => 4,
                    'b_ed' => 'Yes',
                    'm_ed' => 'Yes',
                    'ma_education' => 'Yes',
                    'masters_degree_in_school_subject' => 'Education',
                    'b_p_ed' => 'No',
                    'm_p_ed' => 'No',
                    'subject_of_teaching' => 'Education',
                    'phd_education_or_phd_subject' => 'Yes',
                    'ugc_net_or_equivalent' => 'Yes',
                    'teaching_experience_years' => '10 Months',
                    'teaching_experience_recognised_school_or_bed_college' => '10 Months',
                    'date_of_initial_appointment_and_ncte_regulation' => null,
                    'joining_date_in_institution' => null,
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
                [
                    'name' => 'Ms. Anjali Kumar',
                    'designation' => 'Assistant Professor',
                    'initials' => 'AK',
                    'image' => '/mobile-assets/updated-faculty-img/anjali2.jpg',
                    'sl_no' => 5,
                    'b_ed' => 'Yes',
                    'm_ed' => 'No',
                    'ma_education' => 'No',
                    'masters_degree_in_school_subject' => 'English',
                    'b_p_ed' => 'No',
                    'm_p_ed' => 'No',
                    'subject_of_teaching' => 'Communicative Skills in English',
                    'phd_education_or_phd_subject' => 'No',
                    'ugc_net_or_equivalent' => 'No',
                    'teaching_experience_years' => '15Yrs 10 Months',
                    'teaching_experience_recognised_school_or_bed_college' => '15Yrs 10 Months',
                    'date_of_initial_appointment_and_ncte_regulation' => null,
                    'joining_date_in_institution' => null,
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
                [
                    'name' => 'Mr. Atom SM',
                    'designation' => 'Assistant Professor',
                    'initials' => 'AS',
                    'image' => '/new-web/assets/school-img/faculty/ATOM SHAPHABA.png',
                    'sl_no' => 6,
                    'b_ed' => 'Yes',
                    'm_ed' => 'No',
                    'ma_education' => 'No',
                    'masters_degree_in_school_subject' => 'M.A. English',
                    'b_p_ed' => 'No',
                    'm_p_ed' => 'No',
                    'subject_of_teaching' => 'Communicative Skills in English',
                    'phd_education_or_phd_subject' => 'No',
                    'ugc_net_or_equivalent' => 'No',
                    'teaching_experience_years' => '15 years',
                    'teaching_experience_recognised_school_or_bed_college' => '8 years',
                    'date_of_initial_appointment_and_ncte_regulation' => null,
                    'joining_date_in_institution' => null,
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
                [
                    'name' => 'Dr. Banani Hazarika',
                    'designation' => 'Associate Professor',
                    'initials' => 'BH',
                    'image' => '/mobile-assets/updated-faculty-img/Banani-RSL.png',
                    'sl_no' => 7,
                    'b_ed' => 'Yes',
                    'm_ed' => 'No',
                    'ma_education' => 'No',
                    'masters_degree_in_school_subject' => 'Linguistics',
                    'b_p_ed' => 'No',
                    'm_p_ed' => 'No',
                    'subject_of_teaching' => 'English',
                    'phd_education_or_phd_subject' => 'Ph.D. in English',
                    'ugc_net_or_equivalent' => 'Yes in English (Linguistic)',
                    'teaching_experience_years' => '17 Years',
                    'teaching_experience_recognised_school_or_bed_college' => '5Yrs',
                    'date_of_initial_appointment_and_ncte_regulation' => null,
                    'joining_date_in_institution' => null,
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
                [
                    'name' => 'Ms. Reetu Bargayary',
                    'designation' => 'Assistant Professor',
                    'initials' => 'RB',
                    'image' => '/new-web/assets/school-img/faculty/Reetu Bargayary.png',
                    'sl_no' => 8,
                    'b_ed' => 'Yes',
                    'm_ed' => 'Yes (Educational Technology)',
                    'ma_education' => 'No',
                    'masters_degree_in_school_subject' => 'MSW(Human resource)',
                    'b_p_ed' => 'No',
                    'm_p_ed' => 'No',
                    'subject_of_teaching' => 'Educational Studies',
                    'phd_education_or_phd_subject' => 'No',
                    'ugc_net_or_equivalent' => 'Yes in Education',
                    'teaching_experience_years' => '5 Years',
                    'teaching_experience_recognised_school_or_bed_college' => '5 Years',
                    'date_of_initial_appointment_and_ncte_regulation' => null,
                    'joining_date_in_institution' => null,
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
                [
                    'name' => 'Upasana Chowdhury',
                    'designation' => 'Assistant Professor',
                    'initials' => 'UC',
                    'image' => '/new-web/assets/school-img/faculty/UPASANA CHOWDHURY.webp',
                    'sl_no' => 9,
                    'b_ed' => 'Yes',
                    'm_ed' => 'No',
                    'ma_education' => 'No',
                    'masters_degree_in_school_subject' => 'M.Sc. (Physics)',
                    'b_p_ed' => 'No',
                    'm_p_ed' => 'No',
                    'subject_of_teaching' => 'Physics',
                    'phd_education_or_phd_subject' => 'No',
                    'ugc_net_or_equivalent' => 'N/A',
                    'teaching_experience_years' => '5 Years',
                    'teaching_experience_recognised_school_or_bed_college' => '5 Years',
                    'date_of_initial_appointment_and_ncte_regulation' => null,
                    'joining_date_in_institution' => null,
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
                [
                    'name' => 'Jhumur Gupta',
                    'designation' => 'Assistant Professor',
                    'initials' => 'JG',
                    'image' => '/new-web/assets/school-img/faculty/JHUMUR GUPTA.JPG.jpeg',
                    'sl_no' => 10,
                    'b_ed' => 'Yes',
                    'm_ed' => 'No',
                    'ma_education' => 'No',
                    'masters_degree_in_school_subject' => 'M.Sc. (Botany)',
                    'b_p_ed' => 'No',
                    'm_p_ed' => 'No',
                    'subject_of_teaching' => 'Botany',
                    'phd_education_or_phd_subject' => 'No',
                    'ugc_net_or_equivalent' => 'N/A',
                    'teaching_experience_years' => '11 Years',
                    'teaching_experience_recognised_school_or_bed_college' => '11 Years',
                    'date_of_initial_appointment_and_ncte_regulation' => null,
                    'joining_date_in_institution' => null,
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
                [
                    'name' => 'Uday Shankar Dev',
                    'designation' => 'Assistant Professor',
                    'initials' => 'UD',
                    'image' => '/mobile-assets/department-all/dept-sanskrit/uday-sankar-dev.png',
                    'sl_no' => 11,
                    'b_ed' => 'Yes',
                    'm_ed' => 'No',
                    'ma_education' => 'No',
                    'masters_degree_in_school_subject' => 'M.A. (Hindi)',
                    'b_p_ed' => 'No',
                    'm_p_ed' => 'No',
                    'subject_of_teaching' => 'MIL - Hindi',
                    'phd_education_or_phd_subject' => 'No',
                    'ugc_net_or_equivalent' => 'No',
                    'teaching_experience_years' => '39 years',
                    'teaching_experience_recognised_school_or_bed_college' => '15 years',
                    'date_of_initial_appointment_and_ncte_regulation' => null,
                    'joining_date_in_institution' => null,
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
                [
                    'name' => 'Himadri Saikia Dev',
                    'designation' => 'Assistant Professor',
                    'initials' => 'HD',
                    'image' => '/new-web/assets/school-img/faculty/HIMADRI SAIKIA.jpeg',
                    'sl_no' => 12,
                    'b_ed' => 'Yes',
                    'm_ed' => 'No',
                    'ma_education' => 'No',
                    'masters_degree_in_school_subject' => 'M.A. English',
                    'b_p_ed' => 'No',
                    'm_p_ed' => 'No',
                    'subject_of_teaching' => 'Communicative Skills in English',
                    'phd_education_or_phd_subject' => 'No',
                    'ugc_net_or_equivalent' => 'No',
                    'teaching_experience_years' => '13 years',
                    'teaching_experience_recognised_school_or_bed_college' => '13 years',
                    'date_of_initial_appointment_and_ncte_regulation' => null,
                    'joining_date_in_institution' => null,
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
            ],
        ],
        [
            'title' => 'B.PED / M.PED',
            'sheet_name' => 'B.PED / M.PED',
            'faculty' => [
                [
                    'name' => 'Dr. Ravi Kumar',
                    'designation' => 'Principal',
                    'initials' => 'RK',
                    'image' => '/new-web/assets/school-img/faculty/img/Dr. Ravi Kumar.png',
                    'sl_no' => 1,
                    'b_ed' => 'No',
                    'm_ed' => 'No',
                    'ma_education' => 'No',
                    'masters_degree_in_school_subject' => 'Physical Education',
                    'b_p_ed' => 'Yes',
                    'm_p_ed' => 'Yes',
                    'subject_of_teaching' => 'Physical Education',
                    'phd_education_or_phd_subject' => 'Yes',
                    'ugc_net_or_equivalent' => 'No',
                    'teaching_experience_years' => '18yrs 9 months 14 days',
                    'teaching_experience_recognised_school_or_bed_college' => '0 Years',
                    'date_of_initial_appointment_and_ncte_regulation' => '12/09/2026',
                    'joining_date_in_institution' => '14/12/2026',
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
                [
                    'name' => 'Dr. Mahesh Chanda',
                    'designation' => 'Professor',
                    'initials' => 'MC',
                    'image' => '/new-web/assets/school-img/faculty/img/Dr. Mahesh Chanda.png',
                    'sl_no' => 2,
                    'b_ed' => 'No',
                    'm_ed' => 'No',
                    'ma_education' => 'No',
                    'masters_degree_in_school_subject' => null,
                    'b_p_ed' => 'Yes',
                    'm_p_ed' => 'Yes',
                    'subject_of_teaching' => 'Physical Education',
                    'phd_education_or_phd_subject' => 'Yes',
                    'ugc_net_or_equivalent' => 'No',
                    'teaching_experience_years' => '15 yrs 11 months',
                    'teaching_experience_recognised_school_or_bed_college' => null,
                    'date_of_initial_appointment_and_ncte_regulation' => '12/09/2026',
                    'joining_date_in_institution' => '14/12/2026',
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
                [
                    'name' => 'Dr. Subhashis Biswas',
                    'designation' => 'Associate Professor',
                    'initials' => 'SB',
                    'image' => '/new-web/assets/school-img/faculty/img/Dr. Subhashis Biswas.png',
                    'sl_no' => 3,
                    'b_ed' => 'No',
                    'm_ed' => 'No',
                    'ma_education' => 'No',
                    'masters_degree_in_school_subject' => 'No',
                    'b_p_ed' => 'Yes',
                    'm_p_ed' => 'Yes',
                    'subject_of_teaching' => 'Physical Education',
                    'phd_education_or_phd_subject' => 'Yes',
                    'ugc_net_or_equivalent' => 'Yes',
                    'teaching_experience_years' => '8yrs 9 months 21 days',
                    'teaching_experience_recognised_school_or_bed_college' => null,
                    'date_of_initial_appointment_and_ncte_regulation' => '12/09/2026',
                    'joining_date_in_institution' => '14/12/2026',
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
                [
                    'name' => 'Dr. Soraisham Sunil Kumar Singh',
                    'designation' => 'Associate Professor',
                    'initials' => 'SS',
                    'image' => '/new-web/assets/school-img/faculty/img/Dr. Soraisham Sunil Kumar Singh.png',
                    'sl_no' => 4,
                    'b_ed' => 'No',
                    'm_ed' => 'No',
                    'ma_education' => 'No',
                    'masters_degree_in_school_subject' => 'No',
                    'b_p_ed' => 'Yes',
                    'm_p_ed' => 'Yes',
                    'subject_of_teaching' => 'Physical Education',
                    'phd_education_or_phd_subject' => 'Yes',
                    'ugc_net_or_equivalent' => 'No',
                    'teaching_experience_years' => '5yrs 7month 6 days',
                    'teaching_experience_recognised_school_or_bed_college' => '8months, 21 Days',
                    'date_of_initial_appointment_and_ncte_regulation' => '12/10/2026',
                    'joining_date_in_institution' => '14/12/2026',
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
                [
                    'name' => 'Dr. Amit Dhar',
                    'designation' => 'Associate Professor',
                    'initials' => 'AD',
                    'image' => '/new-web/assets/school-img/faculty/img/Dr. Amit Dhar.png',
                    'sl_no' => 5,
                    'b_ed' => 'No',
                    'm_ed' => 'No',
                    'ma_education' => 'No',
                    'masters_degree_in_school_subject' => 'No',
                    'b_p_ed' => 'Yes',
                    'm_p_ed' => 'Yes',
                    'subject_of_teaching' => 'Physical Education',
                    'phd_education_or_phd_subject' => 'Yes, Physical Education',
                    'ugc_net_or_equivalent' => 'No',
                    'teaching_experience_years' => '6 Yrs',
                    'teaching_experience_recognised_school_or_bed_college' => null,
                    'date_of_initial_appointment_and_ncte_regulation' => '12/09/2026',
                    'joining_date_in_institution' => '14/12/2026',
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
                [
                    'name' => 'Dr. Chandrakant Dhiman',
                    'designation' => 'Assistant Professor',
                    'initials' => 'CD',
                    'image' => '/new-web/assets/school-img/faculty/img/Dr. Chandrakant Dhiman.png',
                    'sl_no' => 6,
                    'b_ed' => 'No',
                    'm_ed' => 'No',
                    'ma_education' => 'No',
                    'masters_degree_in_school_subject' => 'No',
                    'b_p_ed' => 'Yes',
                    'm_p_ed' => 'Yes',
                    'subject_of_teaching' => 'Physical Education',
                    'phd_education_or_phd_subject' => 'Yes',
                    'ugc_net_or_equivalent' => 'Yes',
                    'teaching_experience_years' => '1Yr',
                    'teaching_experience_recognised_school_or_bed_college' => null,
                    'date_of_initial_appointment_and_ncte_regulation' => '12/10/2026',
                    'joining_date_in_institution' => '15/12/2026',
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
                [
                    'name' => 'Mr. Hrishikesh Pathak',
                    'designation' => 'Assistant Professor',
                    'initials' => 'HP',
                    'image' => '/new-web/assets/school-img/faculty/img/Mr. Hrishikesh Pathak.png',
                    'sl_no' => 7,
                    'b_ed' => 'No',
                    'm_ed' => 'No',
                    'ma_education' => 'No',
                    'masters_degree_in_school_subject' => 'No',
                    'b_p_ed' => 'Yes',
                    'm_p_ed' => 'Yes',
                    'subject_of_teaching' => 'Physical Education',
                    'phd_education_or_phd_subject' => 'No',
                    'ugc_net_or_equivalent' => 'No',
                    'teaching_experience_years' => '9Yrs',
                    'teaching_experience_recognised_school_or_bed_college' => '2Yrs',
                    'date_of_initial_appointment_and_ncte_regulation' => '12/10/2026',
                    'joining_date_in_institution' => '15/12/2026',
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
                [
                    'name' => 'Dr. Abhijit Rajbongshi',
                    'designation' => 'Assistant Professor',
                    'initials' => 'AR',
                    'image' => '/new-web/assets/school-img/faculty/img/Dr. Abhijit Rajbongshi.png',
                    'sl_no' => 8,
                    'b_ed' => 'No',
                    'm_ed' => 'No',
                    'ma_education' => 'No',
                    'masters_degree_in_school_subject' => 'No',
                    'b_p_ed' => 'Yes',
                    'm_p_ed' => 'Yes',
                    'subject_of_teaching' => 'Physical Education',
                    'phd_education_or_phd_subject' => 'No',
                    'ugc_net_or_equivalent' => 'Yes',
                    'teaching_experience_years' => '3yrs',
                    'teaching_experience_recognised_school_or_bed_college' => '1Yrs',
                    'date_of_initial_appointment_and_ncte_regulation' => '12/10/2026',
                    'joining_date_in_institution' => '15/12/2026',
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
                [
                    'name' => 'Dr. Alok Kumar Chaurasiya',
                    'designation' => 'Associate Professor',
                    'initials' => 'AC',
                    'image' => '/new-web/assets/school-img/faculty/img/Ms. Dr. Alok Kumar Chaurasiya.png',
                    'sl_no' => 9,
                    'b_ed' => 'No',
                    'm_ed' => 'No',
                    'ma_education' => 'No',
                    'masters_degree_in_school_subject' => 'No',
                    'b_p_ed' => 'Yes',
                    'm_p_ed' => 'Yes',
                    'subject_of_teaching' => 'Physical Education',
                    'phd_education_or_phd_subject' => 'Yes',
                    'ugc_net_or_equivalent' => 'No',
                    'teaching_experience_years' => '8yrs 18Days',
                    'teaching_experience_recognised_school_or_bed_college' => '2years 3 months 13days',
                    'date_of_initial_appointment_and_ncte_regulation' => '12/10/2026',
                    'joining_date_in_institution' => '14/12/2026',
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
                [
                    'name' => 'Madhurjya Baruah',
                    'designation' => 'Assistant Professor',
                    'initials' => 'MB',
                    'image' => '/new-web/assets/school-img/faculty/img/Madhurjya Baruah.png',
                    'sl_no' => 10,
                    'b_ed' => 'No',
                    'm_ed' => 'No',
                    'ma_education' => 'No',
                    'masters_degree_in_school_subject' => 'No',
                    'b_p_ed' => 'Yes',
                    'm_p_ed' => 'Yes',
                    'subject_of_teaching' => 'Physical Education',
                    'phd_education_or_phd_subject' => 'Yes',
                    'ugc_net_or_equivalent' => 'Yes',
                    'teaching_experience_years' => '7Yrs',
                    'teaching_experience_recognised_school_or_bed_college' => '7Yrs',
                    'date_of_initial_appointment_and_ncte_regulation' => '12/10/2026',
                    'joining_date_in_institution' => '15/12/2026',
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
                [
                    'name' => 'Dr. Deepak Sharma',
                    'designation' => 'Assistant Professor',
                    'initials' => 'DS',
                    'image' => '/new-web/assets/school-img/faculty/img/Dr. Deepak Sharma.png',
                    'sl_no' => 11,
                    'b_ed' => 'No',
                    'm_ed' => 'No',
                    'ma_education' => 'No',
                    'masters_degree_in_school_subject' => 'No',
                    'b_p_ed' => 'Yes',
                    'm_p_ed' => 'Yes',
                    'subject_of_teaching' => 'Physical Education',
                    'phd_education_or_phd_subject' => 'Yes',
                    'ugc_net_or_equivalent' => 'Yes',
                    'teaching_experience_years' => '1yr 1 month',
                    'teaching_experience_recognised_school_or_bed_college' => null,
                    'date_of_initial_appointment_and_ncte_regulation' => '12/10/2026',
                    'joining_date_in_institution' => '15/12/2026',
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
                [
                    'name' => 'Mr. Khumukcham Shivananda Singh',
                    'designation' => 'Assistant Professor',
                    'initials' => 'KS',
                    'image' => '/new-web/assets/school-img/faculty/img/Mr.Khumukcham Shivananda Singh.png',
                    'sl_no' => 12,
                    'b_ed' => 'No',
                    'm_ed' => 'No',
                    'ma_education' => 'No',
                    'masters_degree_in_school_subject' => 'No',
                    'b_p_ed' => 'Yes',
                    'm_p_ed' => 'Yes',
                    'subject_of_teaching' => 'Physical Education',
                    'phd_education_or_phd_subject' => 'Yes',
                    'ugc_net_or_equivalent' => 'No',
                    'teaching_experience_years' => 'N/A',
                    'teaching_experience_recognised_school_or_bed_college' => 'N/A',
                    'date_of_initial_appointment_and_ncte_regulation' => '12/10/2026',
                    'joining_date_in_institution' => '15/12/2026',
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
                [
                    'name' => 'Dr. Angom Tiken Meitei',
                    'designation' => '',
                    'initials' => 'AM',
                    'image' => '/new-web/assets/school-img/faculty/img/Dr. Angom Tiken Meitei.png',
                    'sl_no' => 13,
                    'b_ed' => 'No',
                    'm_ed' => 'No',
                    'ma_education' => 'No',
                    'masters_degree_in_school_subject' => 'No',
                    'b_p_ed' => 'Yes',
                    'm_p_ed' => 'Yes',
                    'subject_of_teaching' => 'Physical Education',
                    'phd_education_or_phd_subject' => 'Yes',
                    'ugc_net_or_equivalent' => 'No',
                    'teaching_experience_years' => 'N/A',
                    'teaching_experience_recognised_school_or_bed_college' => 'N/A',
                    'date_of_initial_appointment_and_ncte_regulation' => '12/10/2026',
                    'joining_date_in_institution' => '15/12/2026',
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
                [
                    'name' => 'Dr. Korimayum Abdur Rahman',
                    'designation' => '',
                    'initials' => 'KR',
                    'image' => '/new-web/assets/school-img/faculty/img/Dr. Korimayum Abdur Rahman.png',
                    'sl_no' => 14,
                    'b_ed' => 'No',
                    'm_ed' => 'No',
                    'ma_education' => 'No',
                    'masters_degree_in_school_subject' => 'No',
                    'b_p_ed' => 'Yes',
                    'm_p_ed' => 'Yes',
                    'subject_of_teaching' => 'Physical Education',
                    'phd_education_or_phd_subject' => 'Yes',
                    'ugc_net_or_equivalent' => 'Yes',
                    'teaching_experience_years' => 'N/A',
                    'teaching_experience_recognised_school_or_bed_college' => 'N/A',
                    'date_of_initial_appointment_and_ncte_regulation' => '12/10/2026',
                    'joining_date_in_institution' => '15/12/2026',
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
                [
                    'name' => 'Dr. Huidrom Karnajit Singh',
                    'designation' => '',
                    'initials' => 'HS',
                    'image' => '/new-web/assets/school-img/faculty/img/Ms. Dr. Huidrom Karnajit Singh.png',
                    'sl_no' => 15,
                    'b_ed' => 'No',
                    'm_ed' => 'No',
                    'ma_education' => 'No',
                    'masters_degree_in_school_subject' => 'No',
                    'b_p_ed' => 'Yes',
                    'm_p_ed' => 'Yes',
                    'subject_of_teaching' => 'Physical Education',
                    'phd_education_or_phd_subject' => 'Yes',
                    'ugc_net_or_equivalent' => 'No',
                    'teaching_experience_years' => '3Yrs 2 Months',
                    'teaching_experience_recognised_school_or_bed_college' => null,
                    'date_of_initial_appointment_and_ncte_regulation' => '12/10/2026',
                    'joining_date_in_institution' => '15/12/2026',
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
                [
                    'name' => 'Hiranya Kumar Deka',
                    'designation' => 'Coach',
                    'initials' => 'HD',
                    'image' => '/new-web/assets/school-img/faculty/img/Hiranya Kumar Deka.png',
                    'sl_no' => 16,
                    'b_ed' => 'No',
                    'm_ed' => 'No',
                    'ma_education' => 'No',
                    'masters_degree_in_school_subject' => 'No',
                    'b_p_ed' => 'Yes',
                    'm_p_ed' => 'Yes',
                    'subject_of_teaching' => 'Physical Education',
                    'phd_education_or_phd_subject' => 'No',
                    'ugc_net_or_equivalent' => 'No',
                    'teaching_experience_years' => '8YRS',
                    'teaching_experience_recognised_school_or_bed_college' => '1YR',
                    'date_of_initial_appointment_and_ncte_regulation' => '12/10/2026',
                    'joining_date_in_institution' => '15/12/2026',
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
                [
                    'name' => 'Mr. Junmani Baruah',
                    'designation' => 'Coach',
                    'initials' => 'JB',
                    'image' => '/new-web/assets/school-img/faculty/img/Mr. Junmani Baruah.png',
                    'sl_no' => 17,
                    'b_ed' => 'No',
                    'm_ed' => 'No',
                    'ma_education' => 'No',
                    'masters_degree_in_school_subject' => 'No',
                    'b_p_ed' => 'NSNIS Certified coach',
                    'm_p_ed' => null,
                    'subject_of_teaching' => 'Physical Education',
                    'phd_education_or_phd_subject' => 'No',
                    'ugc_net_or_equivalent' => 'No',
                    'teaching_experience_years' => '4 yrs',
                    'teaching_experience_recognised_school_or_bed_college' => '4yrs',
                    'date_of_initial_appointment_and_ncte_regulation' => '12/11/2026',
                    'joining_date_in_institution' => '15/12/2026',
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
                [
                    'name' => 'Dr. Ravi Verma',
                    'designation' => 'Coach',
                    'initials' => 'RV',
                    'image' => '/new-web/assets/school-img/faculty/img/Dr. Ravi Verma.png',
                    'sl_no' => 18,
                    'b_ed' => 'No',
                    'm_ed' => 'No',
                    'ma_education' => 'No',
                    'masters_degree_in_school_subject' => 'No',
                    'b_p_ed' => 'Yes',
                    'm_p_ed' => 'Yes',
                    'subject_of_teaching' => 'Physical Education',
                    'phd_education_or_phd_subject' => 'No',
                    'ugc_net_or_equivalent' => 'No',
                    'teaching_experience_years' => '8yrs',
                    'teaching_experience_recognised_school_or_bed_college' => '8Yrs',
                    'date_of_initial_appointment_and_ncte_regulation' => '12/11/2026',
                    'joining_date_in_institution' => '15/12/2026',
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
                [
                    'name' => 'Mr. Ashok Talukdar',
                    'designation' => 'Coach',
                    'initials' => 'AT',
                    'image' => '/new-web/assets/school-img/faculty/img/Mr. Ashok Talukdar.png',
                    'sl_no' => 19,
                    'b_ed' => 'No',
                    'm_ed' => 'No',
                    'ma_education' => 'No',
                    'masters_degree_in_school_subject' => 'No',
                    'b_p_ed' => 'Yes',
                    'm_p_ed' => 'No',
                    'subject_of_teaching' => 'Physical Education',
                    'phd_education_or_phd_subject' => 'No',
                    'ugc_net_or_equivalent' => 'No',
                    'teaching_experience_years' => '22yrs',
                    'teaching_experience_recognised_school_or_bed_college' => '22yrs',
                    'date_of_initial_appointment_and_ncte_regulation' => '12/11/2026',
                    'joining_date_in_institution' => '15/12/2026',
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
                [
                    'name' => 'Pradonna Das',
                    'designation' => 'Assistant Professor',
                    'initials' => 'PD',
                    'image' => '/new-web/assets/school-img/faculty/img/Pradonna Das.png',
                    'sl_no' => 20,
                    'b_ed' => 'No',
                    'm_ed' => 'No',
                    'ma_education' => 'No',
                    'masters_degree_in_school_subject' => 'No',
                    'b_p_ed' => 'Yes',
                    'm_p_ed' => 'No',
                    'subject_of_teaching' => 'Physical Education',
                    'phd_education_or_phd_subject' => 'No',
                    'ugc_net_or_equivalent' => 'No',
                    'teaching_experience_years' => '2yrs',
                    'teaching_experience_recognised_school_or_bed_college' => '2yrs',
                    'date_of_initial_appointment_and_ncte_regulation' => '12/11/2026',
                    'joining_date_in_institution' => '15/12/2026',
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
                [
                    'name' => 'Pragyan Jyoti Gogoi',
                    'designation' => 'Coach',
                    'initials' => 'PG',
                    'image' => '/new-web/assets/school-img/faculty/img/Pragyan Jyoti Gogoi.png',
                    'sl_no' => 21,
                    'b_ed' => 'No',
                    'm_ed' => 'No',
                    'ma_education' => 'No',
                    'masters_degree_in_school_subject' => 'No',
                    'b_p_ed' => 'NSNIS Certified coach/ BAI Certified Coach',
                    'm_p_ed' => 'No',
                    'subject_of_teaching' => 'Physical Education',
                    'phd_education_or_phd_subject' => 'No',
                    'ugc_net_or_equivalent' => 'No',
                    'teaching_experience_years' => '1Yr 2 Months',
                    'teaching_experience_recognised_school_or_bed_college' => '1Yr 2 Months',
                    'date_of_initial_appointment_and_ncte_regulation' => '12/11/2026',
                    'joining_date_in_institution' => '15/12/2026',
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
                [
                    'name' => 'Dr. Purnima Chetry',
                    'designation' => 'Yoga',
                    'initials' => 'PC',
                    'image' => '/new-web/assets/school-img/faculty/img/Ms. Dr. Purnima Chetry.png',
                    'sl_no' => 22,
                    'b_ed' => 'No',
                    'm_ed' => 'No',
                    'ma_education' => 'Yes',
                    'masters_degree_in_school_subject' => 'Yoga',
                    'b_p_ed' => 'No',
                    'm_p_ed' => 'No',
                    'subject_of_teaching' => 'Yoga',
                    'phd_education_or_phd_subject' => 'Yes',
                    'ugc_net_or_equivalent' => 'Yes',
                    'teaching_experience_years' => '3Yrs 8 Months 4 Days',
                    'teaching_experience_recognised_school_or_bed_college' => '11Months 17Days',
                    'date_of_initial_appointment_and_ncte_regulation' => '12/11/2026',
                    'joining_date_in_institution' => '15/12/2026',
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
                [
                    'name' => 'Ms. Syeda Jadida Akhtar',
                    'designation' => 'Dietician',
                    'initials' => 'SA',
                    'image' => '/new-web/assets/school-img/faculty/img/Ms. Syeda Jadida Akhtar.png',
                    'sl_no' => 23,
                    'b_ed' => 'No',
                    'm_ed' => 'No',
                    'ma_education' => 'No',
                    'masters_degree_in_school_subject' => 'M.Sc. Food Science & Nutrition',
                    'b_p_ed' => 'No',
                    'm_p_ed' => 'No',
                    'subject_of_teaching' => 'M.Sc. Food Science & Nutrition',
                    'phd_education_or_phd_subject' => 'No',
                    'ugc_net_or_equivalent' => 'No',
                    'teaching_experience_years' => 'No',
                    'teaching_experience_recognised_school_or_bed_college' => 'No',
                    'date_of_initial_appointment_and_ncte_regulation' => '12/11/2026',
                    'joining_date_in_institution' => '15/12/2026',
                    'scale_of_pay' => 'As per Sixth Pay Commission',
                ],
            ],
        ],
    ];
@endphp

    <div style="background-image: url(/mobile-assets/department-all/bg.svg); background-size: cover;">

        <div class="mobile">
            @include('frontend/components/mobileheader')
            <h2 class="headd1 fw-bold text-center kd-title-ani kd-split-text"
                style="padding-top: 80px; position: relative; color: #27467A; font-weight: 900;">
                Royal School <br><span style="color: #FF9A1E; font-weight: 500;"> of Education (RSED)</span></h2>
        </div>

        <div class="website">
            @include('frontend/components/aheader')
            <h2 class="headd1 fw-bold text-center kd-title-ani kd-split-text pt-5" style="color: #27467A; font-weight: 900;">
                Royal School <span style="color: #FF9A1E; font-weight: 500;"> of Education (RSED)</span></h2>
        </div>

        <style>
            .board-m-cards-section {
                padding: 40px 20px 60px;
            }

            .board-m-grid {
                width: 100%;
                max-width: 1400px;
                margin: 0 auto;
            }

            .rsed-group-tabs {
                display: flex;
                flex-wrap: wrap;
                justify-content: center;
                gap: 10px;
                margin: 0 auto 38px;
                max-width: 1100px;
            }

            .rsed-group-tab {
                border: 1px solid rgba(39, 70, 122, 0.2);
                background: #ffffff;
                color: #27467A;
                font-size: 15px;
                font-weight: 600;
                padding: 9px 18px;
                border-radius: 999px;
                cursor: pointer;
                transition: all 0.25s ease;
            }

            .rsed-group-tab:hover,
            .rsed-group-tab.active {
                background: #27467A;
                color: #ffffff;
                border-color: #27467A;
                box-shadow: 0 6px 16px rgba(39, 70, 122, 0.2);
            }

            .rsed-group-block {
                margin-bottom: 54px;
            }

            .rsed-group-block:last-child {
                margin-bottom: 0;
            }

            .rsed-group-heading {
                text-align: center;
                margin: 0 auto 28px;
                max-width: 1400px;
            }

            .rsed-group-heading h3 {
                display: inline-block;
                margin: 0;
                font-size: clamp(22px, 2.4vw, 30px);
                font-weight: 700;
                color: #27467A;
                padding-bottom: 10px;
                border-bottom: 3px solid #FF9A1E;
            }

            .board-m-grid-4 {
                display: flex;
                flex-wrap: wrap;
                justify-content: center;
                gap: 30px;
            }

            .board-m-card-mini {
                width: 322px;
                flex: 0 0 322px;
                background: #ffffff;
                padding: 18px;
                border-radius: 14px;
                text-align: center;
                transition: all 0.3s ease;
                border: 1px solid rgba(39, 70, 122, 0.08);
                box-shadow: 0 6px 18px rgba(29, 53, 87, 0.06);
                height: auto;
                display: flex;
                flex-direction: column;
                box-sizing: border-box;
            }

            .board-m-card-mini:hover {
                transform: translateY(-5px);
                box-shadow: 0 12px 28px rgba(0, 0, 0, 0.1);
                border-color: rgba(39, 70, 122, 0.22);
                background: #ffffff;
            }

            .board-m-mini-img {
                border: 1px solid #e3e3e3;
                width: 100%;
                max-width: 260px;
                aspect-ratio: 1 / 1;
                margin: 0 auto 16px;
                border-radius: 12px;
                overflow: hidden;
                background: linear-gradient(135deg, #27467A 0%, #3b63a3 100%);
                display: flex;
                align-items: center;
                justify-content: center;
                transition: transform 0.3s ease;
            }

            .board-m-mini-img img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                object-position: top center;
                display: block;
            }

            .board-m-mini-initials {
                color: #ffffff;
                font-size: 52px;
                font-weight: 700;
                letter-spacing: 1px;
                user-select: none;
            }

            .board-m-card-mini:hover .board-m-mini-img {
                transform: scale(1.03);
            }

            .board-m-card-mini h4 {
                font-size: 21px;
                font-weight: 600;
                color: #1d3557;
                margin: 0 0 8px;
                line-height: 1.35;
            }

            .board-m-card-mini .board-m-role {
                font-size: 16px;
                color: #6b7a90;
                line-height: 1.5;
                margin: 0 0 14px;
                flex-grow: 1;
            }

            .rsed-view-btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 6px;
                margin: auto auto 0;
                padding: 8px 20px;
                border: 1.5px solid #FF9A1E;
                border-radius: 999px;
                background: transparent;
                color: #27467A;
                font-size: 14.5px;
                font-weight: 700;
                cursor: pointer;
                transition: all 0.25s ease;
            }

            .rsed-view-btn:hover {
                background: #FF9A1E;
                color: #ffffff;
                box-shadow: 0 6px 14px rgba(255, 154, 30, 0.3);
            }

            /* Faculty Details Popup Modal */
            .rsed-modal {
                border: 0;
                padding: 0;
                width: min(680px, calc(100% - 28px));
                max-height: 90vh;
                border-radius: 18px;
                background: #ffffff;
                box-shadow: 0 24px 60px rgba(13, 30, 60, 0.28);
                overflow: hidden;
                margin: auto;
            }

            .rsed-modal::backdrop {
                background: rgba(16, 32, 62, 0.62);
                backdrop-filter: blur(4px);
            }

            .rsed-modal-inner {
                display: flex;
                flex-direction: column;
                max-height: 90vh;
            }

            .rsed-modal-head {
                background: linear-gradient(135deg, #1d3557 0%, #27467A 100%);
                color: #ffffff;
                padding: 22px 24px;
                display: flex;
                align-items: center;
                gap: 18px;
                position: relative;
                border-bottom: 3px solid #FF9A1E;
            }

            .rsed-modal-avatar {
                width: 82px;
                height: 82px;
                border-radius: 14px;
                overflow: hidden;
                border: 2px solid rgba(255, 255, 255, 0.45);
                background: rgba(255, 255, 255, 0.14);
                display: flex;
                align-items: center;
                justify-content: center;
                flex-shrink: 0;
            }

            .rsed-modal-avatar img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                object-position: top center;
                display: block;
            }

            .rsed-modal-avatar span {
                font-size: 28px;
                font-weight: 700;
                color: #ffffff;
            }

            .rsed-modal-title-wrap {
                min-width: 0;
                padding-right: 34px;
            }

            .rsed-modal-title-wrap h3 {
                margin: 0 0 6px;
                font-size: 22px;
                font-weight: 700;
                color: #ffffff;
                line-height: 1.25;
            }

            .rsed-modal-sub {
                margin: 0;
                font-size: 14.5px;
                color: rgba(255, 255, 255, 0.88);
                line-height: 1.4;
            }

            .rsed-modal-prog {
                display: inline-block;
                margin-top: 8px;
                padding: 3px 11px;
                border-radius: 999px;
                background: rgba(255, 154, 30, 0.22);
                border: 1px solid rgba(255, 154, 30, 0.55);
                color: #ffd399;
                font-size: 12.5px;
                font-weight: 600;
            }

            .rsed-modal-close {
                position: absolute;
                top: 16px;
                right: 16px;
                width: 34px;
                height: 34px;
                border-radius: 50%;
                border: 1px solid rgba(255, 255, 255, 0.35);
                background: rgba(255, 255, 255, 0.12);
                color: #ffffff;
                font-size: 20px;
                line-height: 1;
                cursor: pointer;
                display: flex;
                align-items: center;
                justify-content: center;
                transition: background 0.2s ease;
            }

            .rsed-modal-close:hover {
                background: #FF9A1E;
                border-color: #FF9A1E;
            }

            .rsed-modal-body {
                padding: 22px 24px;
                overflow-y: auto;
            }

            .rsed-modal-grid {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px 16px;
            }

            .rsed-modal-field {
                background: #f5f8fc;
                border: 1px solid rgba(39, 70, 122, 0.1);
                border-radius: 10px;
                padding: 10px 13px;
            }

            .rsed-modal-label {
                display: block;
                font-size: 11.5px;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.4px;
                color: #5b6b82;
                margin-bottom: 4px;
            }

            .rsed-modal-val {
                display: block;
                font-size: 14.5px;
                font-weight: 600;
                color: #1d3557;
                line-height: 1.4;
                word-break: break-word;
            }

            .rsed-modal-empty {
                margin: 0;
                text-align: center;
                color: #6b7a90;
                font-size: 15px;
                padding: 12px 0;
            }

            @media (max-width: 600px) {
                .rsed-modal-head {
                    flex-direction: column;
                    text-align: center;
                    padding: 22px 18px 18px;
                }

                .rsed-modal-title-wrap {
                    padding-right: 0;
                }

                .rsed-modal-body {
                    padding: 16px 18px 20px;
                }

                .rsed-modal-grid {
                    grid-template-columns: 1fr;
                }
            }

            @media (min-width: 1200px) {
                .board-m-card-mini {
                    width: 322px;
                    flex: 0 0 322px;
                }
            }

            @media (max-width: 1199px) and (min-width: 992px) {
                .board-m-grid-4 {
                    gap: 25px;
                }

                .board-m-card-mini {
                    width: 30%;
                    flex: 0 0 30%;
                }
            }

            @media (max-width: 991px) and (min-width: 577px) {
                .board-m-grid-4 {
                    gap: 25px;
                }

                .board-m-card-mini {
                    width: 46%;
                    flex: 0 0 46%;
                }
            }

            @media (max-width: 576px) {
                .board-m-cards-section {
                    padding: 30px 15px 40px;
                }

                .board-m-grid-4 {
                    gap: 20px;
                }

                .board-m-card-mini {
                    width: 100%;
                    max-width: 400px;
                    flex: 0 0 100%;
                }

                .board-m-mini-img {
                    max-width: 240px;
                }

                .board-m-card-mini h4 {
                    font-size: 20px;
                }

                .board-m-card-mini .board-m-role {
                    font-size: 15px;
                }
            }

            @media (max-width: 400px) {
                .board-m-cards-section {
                    padding: 25px 12px 35px;
                }

                .board-m-card-mini {
                    padding: 15px;
                    max-width: 100%;
                }

                .board-m-mini-img {
                    max-width: 210px;
                }

                .board-m-card-mini h4 {
                    font-size: 19px;
                }

                .board-m-card-mini .board-m-role {
                    font-size: 14px;
                }
            }
        </style>

        <div class="section-f">
            <div class="board-m-cards-section">

                <div class="rsed-group-tabs" role="tablist" aria-label="Filter by programme">
                    <button type="button" class="rsed-group-tab active" data-group="all">All Programmes</button>
                    @foreach ($facultyGroups as $gIdx => $group)
                        <button type="button" class="rsed-group-tab" data-group="group-{{ $gIdx }}">{{ $group['title'] }}</button>
                    @endforeach
                </div>

                @foreach ($facultyGroups as $gIdx => $group)
                    <div class="rsed-group-block" data-group-id="group-{{ $gIdx }}">
                        <div class="rsed-group-heading">
                            <h3>{{ $group['title'] }}</h3>
                        </div>

                        <div class="board-m-grid board-m-grid-4">
                            @php
                                $detailKeys = [
                                    'subject_of_teaching',
                                    'b_ed',
                                    'm_ed',
                                    'ma_education',
                                    'masters_degree_in_school_subject',
                                    'b_p_ed',
                                    'm_p_ed',
                                    'phd_education_or_phd_subject',
                                    'ugc_net_or_equivalent',
                                    'teaching_experience_years',
                                    'teaching_experience_recognised_school_or_bed_college',
                                    'date_of_initial_appointment_and_ncte_regulation',
                                    'joining_date_in_institution',
                                    'scale_of_pay',
                                ];
                            @endphp
                            @foreach ($group['faculty'] as $sIdx => $staff)
                                @php
                                    $hasAdditionalDetails = false;
                                    foreach ($detailKeys as $dk) {
                                        $val = $staff[$dk] ?? null;
                                        if ($val !== null) {
                                            $trimmed = strtolower(trim((string) $val));
                                            if ($trimmed !== '' && !in_array($trimmed, ['no', 'n/a', 'na', '—', '-'], true)) {
                                                $hasAdditionalDetails = true;
                                                break;
                                            }
                                        }
                                    }
                                @endphp
                                <div class="board-m-card-mini">
                                    <div class="board-m-mini-img">
                                        @if (!empty($staff['image']))
                                            <img src="{{ $staff['image'] }}" alt="{{ $staff['name'] }}" loading="lazy" decoding="async">
                                        @else
                                            <span class="board-m-mini-initials" aria-hidden="true">{{ $staff['initials'] }}</span>
                                        @endif
                                    </div>
                                    <h4>{{ $staff['name'] }}</h4>
                                    @if (!empty($staff['designation']))
                                        <p class="board-m-role">{{ $staff['designation'] }}</p>
                                    @endif
                                    @if ($hasAdditionalDetails)
                                        <button type="button" class="rsed-view-btn"
                                            data-group-idx="{{ $gIdx }}"
                                            data-staff-idx="{{ $sIdx }}">
                                            View Details
                                        </button>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach

            </div>
        </div>

        <dialog id="rsedFacultyModal" class="rsed-modal" aria-labelledby="rsedModalName">
            <div class="rsed-modal-inner">
                <div class="rsed-modal-head">
                    <div class="rsed-modal-avatar" id="rsedModalAvatar"></div>
                    <div class="rsed-modal-title-wrap">
                        <h3 id="rsedModalName"></h3>
                        <p class="rsed-modal-sub" id="rsedModalDesig"></p>
                        <span class="rsed-modal-prog" id="rsedModalProg"></span>
                    </div>
                    <button type="button" class="rsed-modal-close" id="rsedModalClose" aria-label="Close details">&times;</button>
                </div>
                <div class="rsed-modal-body" id="rsedModalBody"></div>
            </div>
        </dialog>

    </div>

    <script id="rsedFacultyGroupsJson" type="application/json">@json($facultyGroups)</script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tabs = Array.from(document.querySelectorAll('.rsed-group-tab'));
            const blocks = Array.from(document.querySelectorAll('.rsed-group-block'));

            tabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    tabs.forEach(t => t.classList.remove('active'));
                    this.classList.add('active');
                    const target = this.dataset.group;
                    blocks.forEach(block => {
                        block.style.display = (target === 'all' || block.dataset.groupId === target) ? '' : 'none';
                    });
                });
            });

            const groups = JSON.parse(document.getElementById('rsedFacultyGroupsJson')?.textContent || '[]');
            const modal = document.getElementById('rsedFacultyModal');
            const modalAvatar = document.getElementById('rsedModalAvatar');
            const modalName = document.getElementById('rsedModalName');
            const modalDesig = document.getElementById('rsedModalDesig');
            const modalProg = document.getElementById('rsedModalProg');
            const modalBody = document.getElementById('rsedModalBody');
            const modalClose = document.getElementById('rsedModalClose');

            const detailFields = [
                ['subject_of_teaching', 'Subject of Teaching'],
                ['b_ed', 'B.Ed.'],
                ['m_ed', 'M.Ed.'],
                ['ma_education', 'M.A. Education'],
                ['masters_degree_in_school_subject', "Master's in School Subject"],
                ['b_p_ed', 'B.P.Ed.'],
                ['m_p_ed', 'M.P.Ed.'],
                ['phd_education_or_phd_subject', 'Ph.D. (Education / Subject)'],
                ['ugc_net_or_equivalent', 'UGC NET / Equivalent'],
                ['teaching_experience_years', 'Total Teaching Experience'],
                ['teaching_experience_recognised_school_or_bed_college', 'Recognised School / B.Ed. Exp.'],
                ['date_of_initial_appointment_and_ncte_regulation', 'Initial Appointment & NCTE Reg.'],
                ['joining_date_in_institution', 'Joining Date in Institution'],
                ['scale_of_pay', 'Scale of Pay'],
            ];

            function hasPresentValue(val) {
                if (val === null || val === undefined) return false;
                const s = String(val).trim();
                if (!s) return false;
                const low = s.toLowerCase();
                return low !== 'no' && low !== 'n/a' && low !== 'na' && low !== '—' && low !== '-';
            }

            function openModal(gIdx, sIdx) {
                const group = groups[gIdx];
                const staff = group?.faculty?.[sIdx];
                if (!staff || !modal) return;

                modalAvatar.innerHTML = '';
                if (staff.image) {
                    const img = document.createElement('img');
                    img.src = staff.image;
                    img.alt = staff.name || '';
                    modalAvatar.appendChild(img);
                } else {
                    const sp = document.createElement('span');
                    sp.textContent = staff.initials || '';
                    modalAvatar.appendChild(sp);
                }

                modalName.textContent = staff.name || '';
                modalDesig.textContent = staff.designation || '';
                modalDesig.style.display = staff.designation ? '' : 'none';
                modalProg.textContent = group.title || '';

                modalBody.innerHTML = '';
                const presentItems = detailFields.filter(([key]) => hasPresentValue(staff[key]));

                if (presentItems.length === 0) {
                    const p = document.createElement('p');
                    p.className = 'rsed-modal-empty';
                    p.textContent = 'No additional details available.';
                    modalBody.appendChild(p);
                } else {
                    const grid = document.createElement('div');
                    grid.className = 'rsed-modal-grid';
                    presentItems.forEach(([key, label]) => {
                        const cell = document.createElement('div');
                        cell.className = 'rsed-modal-field';
                        const lbl = document.createElement('span');
                        lbl.className = 'rsed-modal-label';
                        lbl.textContent = label;
                        const val = document.createElement('span');
                        val.className = 'rsed-modal-val';
                        val.textContent = String(staff[key]);
                        cell.appendChild(lbl);
                        cell.appendChild(val);
                        grid.appendChild(cell);
                    });
                    modalBody.appendChild(grid);
                }

                if (typeof modal.showModal === 'function') {
                    modal.showModal();
                } else {
                    modal.setAttribute('open', 'open');
                }
            }

            document.querySelectorAll('.rsed-view-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    openModal(Number(this.dataset.groupIdx), Number(this.dataset.staffIdx));
                });
            });

            modalClose?.addEventListener('click', () => modal.close());
            modal?.addEventListener('click', (e) => {
                if (e.target === modal) modal.close();
            });
        });
    </script>
@endsection
