@php
    // Topbar shortcut links (rendered in topbar & mobile menu)
    $topShortcuts = [
        ['label' => 'Programmes', 'href' => 'https://www.rgu.ac/admission-programs-fees-structure'],
        ['label' => 'Eligibility', 'href' => 'https://www.rgu.ac/programs'],
        ['label' => 'Fees', 'href' => 'https://www.rgu.ac/admission-programs-fees-structure'],
        ['label' => 'Scholarships', 'href' => '/scholarship&funding'],
        ['label' => 'How to Apply', 'href' => '/how-to-apply'],
        ['label' => 'ERP Login', 'href' => 'https://rgu.renocampus.com/hr/staff', 'target' => '_blank'],
        ['label' => 'Staff Login', 'href' => 'https://m365.cloud.microsoft/?auth=2', 'target' => '_blank'],
    ];

    // Main navbar links + MegaMenu / MobileMenu dropdown links
    $mainNav = [
        [
            'label' => 'Discover RGU',
            'href' => '/preface',
            'groups' => [
                [
                    'title' => 'About The University',
                    'links' => [
                        ['label' => 'Preface', 'href' => '/preface'],
                        ['label' => 'Vision and Mission', 'href' => '/vision-mission'],
                        ['label' => 'Royal Footprints', 'href' => '/footprints'],
                    ],
                ],
                [
                    'title' => 'Leadership & Governance',
                    'links' => [
                        ['label' => 'Leadership Team', 'href' => '/leadership'],
                        ['label' => 'Advisory Leadership', 'href' => '/advisory-leadership'],
                        ['label' => 'Deans’ Corner', 'href' => '/deans'],
                        ['label' => 'Chief Vigilance Officer', 'href' => '/chief-vigilance-officer'],
                        ['label' => 'Governing Body', 'href' => '/governing-body'],
                        ['label' => 'Board of Management', 'href' => '/board-of-management'],
                        ['label' => 'Academic Council', 'href' => '/academic-council'],
                    ],
                ],
                [
                    'title' => 'Statutory Committees',
                    'links' => [
                        ['label' => 'Internal Complaints Committee', 'href' => '/internal-complaints-committee'],
                        ['label' => 'University Research Committee', 'href' => '/university-research-committee'],
                        ['label' => 'Institutional Ethical Committee', 'href' => '/institutional-ethical-committee'],
                        ['label' => 'NSS Advisory Committee', 'href' => '/nss-advisory-committee'],
                        ['label' => 'Anti Ragging Committee', 'href' => '/anti-ragging'],
                        ['label' => 'Proctorial Board', 'href' => '/proctorial'],
                    ],
                ],
                [
                    'title' => 'Policies & Administration',
                    'links' => [
                        ['label' => 'Statutes, Ordinance and Policies', 'href' => '/statutes-ordinance-policies'],
                        ['label' => 'Organogram and Planning', 'href' => '/organogram-planning'],
                        ['label' => 'Public Self Disclosure', 'href' => '/self-disclosure'],
                    ],
                ],
                [
                    'title' => 'Excellence & Collaborations',
                    'links' => [
                        ['label' => 'Recognition and Accreditation', 'href' => '/recognition-accreditation'],
                        ['label' => 'Associations and Tie Ups', 'href' => '/association-tieup'],
                        ['label' => 'Dr. Bhupen Hazarika Centre for Creativity', 'href' => '/bhupen-hazarika-CFC'],
                        ['label' => 'Awards and Honors', 'href' => '/award'],
                        ['label' => 'Top Recruiters', 'href' => '/top-recruiters'],
                    ],
                ],
                [
                    'title' => 'Campus & Student Life',
                    'links' => [
                        ['label' => 'Facilities', 'href' => '/facilities'],
                        ['label' => 'Social Outreach', 'href' => '/social-outreach'],
                        ['label' => 'Diversity and Inclusion', 'href' => '/diversity-inclusion'],
                        ['label' => 'Diverse Choices', 'href' => '/diversechoices'],
                        ['label' => 'Strategic Location', 'href' => '/strategic-location'],
                        ['label' => 'Success Stories', 'href' => '/success'],
                    ],
                ],
            ],
        ],
        [
            'label' => 'Academics',
            'href' => 'https://www.rgu.ac/programs',
            'groups' => [
                [
                    'title' => 'Academics',
                    'links' => [
                        ['label' => 'Our Schools and Faculties', 'href' => '/schools-rgu'],
                        ['label' => 'Doctoral Programme', 'href' => 'https://www.rgu.ac/phd'],
                        ['label' => 'Multidisciplinary/ Interdisciplinary Courses', 'href' => '/multi-disciplinary'],
                        ['label' => 'Centre for Interdisciplinary Studies & Research (CISR)', 'href' => '/cisr'],
                    ],
                ],
                [
                    'title' => 'Student Support & Development',
                    'links' => [
                        ['label' => 'NET/SET/GATE Coaching', 'href' => '/net-set-gate-coaching'],
                        ['label' => 'Guest Lectures/ Workshops', 'href' => '/workshops-guest-lectures'],
                        ['label' => 'Teaching Practices', 'href' => '/teaching-practice'],
                        ['label' => 'Library', 'href' => '/library-Resources'],
                        ['label' => 'Royal Centre For Human Resource Development (RCHRD)', 'href' => '/human-resource-development-centre'],
                    ],
                ],
                [
                    'title' => 'General Information',
                    'links' => [
                        ['label' => 'Achievements', 'href' => '/achievements'],
                        ['label' => 'Academic Calendar', 'href' => '/academic-calendar'],
                    ],
                ],
            ],
        ],
        [
            'label' => 'Admissions',
            'href' => '/how-to-apply',
            'groups' => [
                [
                    'title' => 'Admissions 2027–28',
                    'links' => [
                        ['label' => 'Apply Now', 'href' => 'https://admissions.rgu.ac/'],
                        ['label' => 'Programmes', 'href' => 'https://www.rgu.ac/admission-programs-fees-structure'],
                        ['label' => 'Eligibility & Selection Criteria', 'href' => 'https://www.rgu.ac/programs'],
                        ['label' => 'Fees 2027–28', 'href' => 'https://www.rgu.ac/admission-programs-fees-structure'],
                        ['label' => 'Scholarships', 'href' => '/scholarship&funding'],
                        ['label' => 'How to Apply', 'href' => '/how-to-apply'],
                    ],
                ],
                [
                    'title' => 'Admission Overview',
                    'links' => [
                        ['label' => 'Admission FAQs', 'href' => '/faq'],
                        ['label' => 'General Elective', 'href' => '/general-elective'],
                        ['label' => 'Schemes for Differently-Abled', 'href' => '/schemes-differently-abled'],
                    ],
                ],
            ],
        ],
        [
            'label' => 'Research',
            'href' => '/research-preamble',
            'groups' => [
                [
                    'title' => 'Research office',
                    'links' => [
                        ['label' => 'Research Preamble', 'href' => '/research-preamble'],
                        ['label' => 'Research & Development', 'href' => '/research-devlopment'],
                        ['label' => 'Policies & Ethics', 'href' => '/research-policies&ethics'],
                        ['label' => 'R&D Team', 'href' => '/research-r&d-team'],
                        ['label' => 'Research by department', 'href' => '/research-department'],
                    ],
                ],
                [
                    'title' => 'Publications & patents',
                    'links' => [
                        ['label' => 'Publications', 'href' => '/research-publication'],
                        ['label' => 'Patents', 'href' => '/research-patents'],
                        ['label' => 'RGU Journal', 'href' => 'https://www.rgujournal.in/'],
                        ['label' => 'Shodh Chakra', 'href' => 'https://shodhchakra.inflibnet.ac.in/'],
                    ],
                ],
                [
                    'title' => 'Projects & instruments',
                    'links' => [
                        ['label' => 'Extramural projects', 'href' => '/research-extramural'],
                        ['label' => 'Seed grant projects', 'href' => '/research-seed-grants-projects'],
                        ['label' => 'Consultancy projects', 'href' => '/research-consultancy-projects'],
                        ['label' => 'Central instruments (CSIF)', 'href' => '/research-csif'],
                    ],
                ],
            ],
        ],
        [
            'label' => 'Global',
            'href' => '/international-admission-guidelines',
            'groups' => [
                [
                    'title' => 'International',
                    'links' => [
                        ['label' => 'International FAQs', 'href' => '/international-faq'],
                        ['label' => 'International Admission Guidelines', 'href' => '/international-admission-guidelines'],
                        ['label' => 'FRRO Process', 'href' => '/frro-process'],
                        ['label' => 'How to Apply?', 'href' => '/how-to-apply-international'],
                        ['label' => 'International Student Helpline', 'href' => '/international-student-helpline'],
                        ['label' => 'On Campus Job', 'href' => '/campus-job'],
                        ['label' => 'Pre-Arrival, Post-Arrival', 'href' => '/pre-arrival'],
                        ['label' => 'Scholarship for International Students', 'href' => '/scholarships-international'],
                        ['label' => 'Visa Information', 'href' => '/visa-information'],
                        ['label' => 'Why India?', 'href' => '/why-india'],
                    ],
                ],
            ],
        ],
        [
            'label' => 'Campus Life',
            'href' => '/facilities',
            'groups' => [
                [
                    'title' => 'Campus Facilities',
                    'links' => [
                        ['label' => 'Banking Service', 'href' => '/banking-services'],
                        ['label' => 'Departmental Store', 'href' => 'https://www.rgu.ac/department-store'],
                        ['label' => 'Hangout', 'href' => '/hangout'],
                        ['label' => 'Medical Facility', 'href' => 'https://www.rgu.ac/medical-facility'],
                        ['label' => 'Laundry', 'href' => 'https://www.rgu.ac/laundry'],
                        ['label' => 'Salon', 'href' => '/salon'],
                        ['label' => 'Stationary Store', 'href' => '/stationary-store'],
                        ['label' => 'Guest House', 'href' => 'https://www.rgu.ac/guest-house'],
                    ],
                ],
                [
                    'title' => 'Student Life & Engagement',
                    'links' => [
                        ['label' => 'Clubs', 'href' => '/clubs'],
                        ['label' => 'Student Affairs', 'href' => '/student-affairs'],
                        ['label' => 'Student Gallery', 'href' => '/student-gallery'],
                        ['label' => 'Happy And Happening Campus', 'href' => '/happy-happening'],
                        ['label' => 'Royal Fest', 'href' => '/royal-fests'],
                    ],
                ],
                [
                    'title' => 'Hostel & Accommodation',
                    'links' => [
                        ['label' => 'Infrastructure', 'href' => '/infrastructure'],
                        ['label' => 'Hostel Life', 'href' => '/hostel-life'],
                        ['label' => 'Hostel Policy', 'href' => 'https://www.rgu.ac/assets/img/pdf/Hostel%20Policy%20Rules%202024.pdf'],
                        ['label' => 'Games And Sports', 'href' => '/games&sports'],
                    ],
                ],
                [
                    'title' => 'NCC & NSS',
                    'links' => [
                        ['label' => 'National Cadet Corps (NCC)', 'href' => '/national-cadet-corps'],
                        ['label' => 'National Service Scheme (NSS)', 'href' => '/national-service-scheme'],
                    ],
                ],
            ],
        ],
        [
            'label' => 'Careers',
            'href' => '/placements-introduction',
            'groups' => [
                [
                    'title' => 'Placement',
                    'links' => [
                        ['label' => 'Introduction', 'href' => '/placements-introduction'],
                        ['label' => 'Activities Undertaken', 'href' => '/placements-activities'],
                        ['label' => 'Facilities Available', 'href' => '/placements-facilities'],
                        ['label' => 'Placement Process', 'href' => '/placements-process'],
                        ['label' => 'Job Fairs', 'href' => '/placements-job-fairs'],
                        ['label' => 'RCCR Events', 'href' => '/placements-events'],
                        ['label' => 'Recruiters', 'href' => '/top-recruiters'],
                        ['label' => 'Testimonial', 'href' => '/success'],
                        ['label' => 'Contacts', 'href' => '/placement-contacts'],
                    ],
                ],
            ],
        ],
        [
            'label' => 'Convocation',
            'href' => '/six-convocation',
            'groups' => [
                [
                    'title' => 'Convocation',
                    'links' => [
                        ['label' => '6th Convocation', 'href' => '/six-convocation'],
                        ['label' => '5th Convocation', 'href' => '/convocation-fifth'],
                        ['label' => '4th Convocation', 'href' => '/convocation-fourth'],
                        ['label' => '3rd Convocation', 'href' => '/convocation-third'],
                        ['label' => '2nd Convocation', 'href' => '/convocation-second'],
                        ['label' => '1st Convocation', 'href' => '/convocation-first'],
                        ['label' => 'Honoris Causa - Hall of Fame', 'href' => 'https://www.rgu.ac/honoris-causa'],
                    ],
                ],
            ],
        ],
    ];

    $resolveNavHref = fn (string $href): string => str_starts_with($href, '/') ? 'https://www.rgu.ac' . $href : $href;
@endphp
@push('page-data')
<script id="rgu-nav-data" type="application/json">@json(['shortcuts' => $topShortcuts, 'nav' => $mainNav])</script>
@endpush
  <!-- = Header -->
  <header class="HomeHeader_header">
    <div class="HomeHeader_topbar">
      <div class="HomeHeader_wrap">
        <nav aria-label="Shortcuts">@foreach ($topShortcuts as $item)<a href="{{ $resolveNavHref($item['href']) }}"@if (!empty($item['target'])) target="{{ $item['target'] }}" rel="noopener noreferrer"@endif>{{ $item['label'] }}</a>@endforeach
        </nav><button type="button" class="HomeHeader_search" aria-haspopup="dialog"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 4a7 7 0 1 0 0 14 7 7 0 0 0 0-14ZM20 20l-4-4"></path></svg>How can we help?</button>
      </div>
    </div>
    <div class="HomeHeader_bar">
      <div class="HomeHeader_wrap"><a href="https://www.rgu.ac/" class="HomeHeader_logo"><img src="/2026/assets/logo/navy.png" alt="The Assam Royal Global University, home"/></a>
        <nav class="HomeHeader_nav" aria-label="Main">@foreach ($mainNav as $menu)<a href="{{ $resolveNavHref($menu['href']) }}" aria-expanded="false">{{ $menu['label'] }}</a>@endforeach
        </nav><a href="https://admissions.rgu.ac/" class="PillLink_pill PillLink_orange  HomeHeader_apply HomeHeader_resting">Apply Now<span class="PillLink_disc"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12h16M14 6l6 6-6 6"></path></svg></span></a><button type="button" class="HomeHeader_menuButton" aria-label="Open menu" aria-haspopup="dialog"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M4 12h16M9 17h11"></path></svg></button>
      </div><span class="HomeHeader_progress" aria-hidden="true"></span>
    </div>
  </header>
  <div class="HomeHeader_admissions"><strong>ADMISSIONS OPEN <!-- -->2027–28</strong><a href="https://admissions.rgu.ac/" class="PillLink_pill PillLink_orange  ">Apply Now<span class="PillLink_disc"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12h16M14 6l6 6-6 6"></path></svg></span></a>
  </div>
  <dialog aria-label="Menu" class="Dialog_dialog MobileMenu_menu">
  </dialog>
