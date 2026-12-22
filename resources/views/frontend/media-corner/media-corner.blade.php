@extends('frontend.master')
@section('content')
    <section style="background-image: url(mobile-assets/all-faculty/bg.svg); background-size: cover;">
        <div class="mobile">
            @include('frontend/components/mobileheader')
            <img style="padding-top: 100px; position: relative;" src="mobile-assets/media-corner/media-corner-mob.png"
                alt="" />
        </div>

        <div class="website">
            <!--head image Section-->
            @include('frontend/components/aheader')
            <img src="mobile-assets/media-corner/media-corner-web.png" alt="" />
        </div>
        <div class="container">
            <div class="row text-center mb-3">
                <div class="col-lg-4 mt-4">
                    <a href="media-corner"> <button class="btn btn-block headd3 shadow"
                            style="background-color:#264273; color:white; height: 60px; width: 100%;">RGU News</button> </a>
                </div>
                <div class="col-lg-4 mt-4">
                    <a href="press-coverage"> <button class="btn btn-block headd3 shadow"
                            style="background-color:#6c757d; color:white; height: 60px; width: 100%;">Press
                            Coverage</button> </a>
                </div>
                <div class="col-12 col-md-4 mt-4">
                    <a href=""> <button class="btn btn-block headd3 shadow"
                            style="background-color:#6c757d; color:white; height: 60px; width: 100%;">Video</button> </a>
                </div>
            </div>

        </div>
        <hr>
        <div class="container" style="padding: 10px 15px;">

            {{-- Search & Date Filter --}}
            <div class="row mb-4">
                <div class="col-12 col-md-6 mb-2">
                    <input type="text" id="searchInput" placeholder="Search news..."
                        style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #ccc;">
                </div>
            </div>

            {{-- News Items --}}
            <div id="newsContainer" class="row">
                @php
                    $newsItems = [
                        [
                            'title' =>
                                'RGU hosts National Seminar on Integrated Teacher Education Programme',
                            'summary' => '',
                            'date' => 'Guwahati, December 22, 2026:',
                            'link' => '/rgu-hosts-national-seminar-on-integrated-teacher-education-programme',
                            'image' => '/new-web/assets/media-corner/media/dec/22/WhatsApp Image 2026-12-22 at 2.52.35 PM.jpeg',
                            'content' => 'With a vision to advance teacher education, The Assam Royal Global University (RGU) today hosted a one-day seminar that brought together distinguished educationists and academic leaders to deliberate on the Integrated Teacher Education Programme (ITEP), strategic curriculum frameworks and innovative practices in higher education.',
                        ],
                        [
                            'title' =>
                                'Prof. Kandarpa Das Joins Royal Global University as Vice-Chancellor',
                            'summary' => '',
                            'date' => 'Guwahati, December 14, 2026:',
                            'link' =>'/prof-kandarpa-das-joins-royal-global-university-as-vice-chancellor',
                            'image' => '/new-web/assets/leadership/kandrapa.jpeg',
                            'content' => 'Royal Global University has felicitated celebrated archer Deepika Kumari, a four-time Olympian and two-time World Championships silver medallist, Arjuna Awardee (2012) and Padma Shri Awardee (2016), as she embarks on an exciting new academic journey with the Bachelor of Commerce (B Com) programme at RGU.',
                        ],
                        [
                            'title' =>
                                'RGU felicitates its Achiever Students',
                            'summary' => '',
                            'date' => 'Guwahati, December 9, 2026:',
                            'link' =>'/rgu-felicitates-its-achiever-students',
                            'image' => '/new-web/assets/media-corner/media/dec/1.jpg',
                            'content' => 'Royal Global University has felicitated celebrated archer Deepika Kumari, a four-time Olympian and two-time World Championships silver medallist, Arjuna Awardee (2012) and Padma Shri Awardee (2016), as she embarks on an exciting new academic journey with the Bachelor of Commerce (B Com) programme at RGU.',
                        ],
                        [
                            'title' =>
                                'Fourth edition of Sabdakalpa features New Zealand poet Dr Christine Chen',
                            'summary' => '',
                            'date' => 'Guwahati, December 2, 2026:',
                            'link' =>'/fourth-edition-of-sabdakalpa-features-new-zealand-poet-dr-christine-chen',
                            'image' => '/mobile-assets/media-corner/2026/nov/dec/1.jpeg',
                            'content' => 'The Assam Royal Global University, under the aegis of the Office of the Author in Residence, recently organised the fourth edition of Sabdakalpa, its monthly literary meet, on November 23, featuring an invited lecture by noted New Zealand based poet, translator, editor, and publisher Dr Christine Chen.',
                        ],
                        [
                            'title' =>
                                '‘Heraise’: Royal Global University’s first theatre production spotlights Assam’s vanishing art form of Ojapali',
                            'summary' => 'Sangeet Natak Akademi Awardee Bhaskar Jyoti Ojah makes his dramatic stage debut',
                            'date' => 'Guwahati, November 28, 2026:',
                            'link' =>'/heraise-royal-global-universitys-first-theatre-production-spotlights-assams-vanishing-art-form-of-ojapali',
                            'image' => '/mobile-assets/media-corner/2026/nov/28/2.jpeg',
                            'content' => 'The Assam Royal Global University (RGU) made its debut in theatre with Heraise (Lost), its first-ever theatrical production, presented by the Dr. Bhupen Hazarika Centre for Creativity (DBHCC) ...',
                        ],
                        [
                            'title' =>
                                'Royal Global University Celebrates Cake Mixing Ceremony',
                            'summary' => 'Chef Atul Lahkar graces the celebration; students & teachers showcase creativity',
                            'date' => 'Guwahati, November 26, 2026:',
                            'link' =>
                                '/royal-global-university-celebrates-cake-mixing-ceremony',
                            'image' => '/new-web/assets/media-corner/media/nov/4.jpeg',
                            'content' => 'The Royal School of Hotel Management (RSHM) of The Assam Royal Global University (RGU) celebrated the festive spirit of Christmas with its annual Cake Mixing Ceremony 2026 on Thursday at the university campus.',
                        ],
                        [
                            'title' =>
                                'Royal Global University Hosts East Zone Women’s Inter-University Badminton Tournament 2026-27',
                            'summary' => '46 universities from 12 states to compete in the four-day tournament',
                            'date' => 'Guwahati, November 25, 2026:',
                            'link' =>
                                '/royal-global-university-hosts-east-zone-womens-inter-university-badminton-tournament-2026-27',
                            'image' => '/mobile-assets/media-corner/2026/nov/26/1.jpeg',
                            'content' => 'The East Zone Inter-University Badminton (Women) Tournament 2026–27 was
                inaugurated today at RGU....',
                        ],
                        [
                            'title' =>
                                'From 33 Countries to One Campus: RGU Emerges as a Global Education Hub in NE India',
                            'summary' => 'International Students’ Day 2026 Celebrated at Royal Global University',
                            'date' => 'Guwahati, November 19, 2026:',
                            'link' =>
                                '/from-33-countries-to-one-campus-rgu-emerges-as-a-global-education-hub-in-ne-india',
                            'image' => '/mobile-assets/media-corner/2026/nov/19/1.jpeg',
                            'content' => 'With 517 students representing 33 countries, The Assam Royal Global University (RGU) is fast emerging as an international education hub in Northeast India...',
                        ],
                        [
                            'title' =>
                                'Historians and Scholars Gather at Royal Global University for 45th NEIHA Session',
                            'summary' => '',
                            'date' => 'Guwahati, November 18, 2026:',
                            'link' =>
                                '/historians-and-scholars-gather-at-royal-global-university-for-45th-neiha-session',
                            'image' => '/new-web/assets/media-corner/nov/p3/4.jpeg',
                            'content' => 'The 45th Session of the North East India History Association (NEIHA) commenced today at The Assam Royal
                Global University (RGU), bringing together eminent historians, academicians, researchers and scholars from
                across the Northeast, other parts of India and abroad for three days of intellectual deliberations on
                diverse aspects of history.',
                        ],
                        [
                            'title' =>
                                'Keeping Zubeen Garg’s Spirit Alive: Royal Global University symposium explores the future of ZG Consciousness',
                            'summary' => '',
                            'date' => 'Guwahati, November 17, 2026:',
                            'link' =>
                                '/keeping-zubeen-gargs-spirit-alive-royal-global-university-symposium-explores-the-future-of-zg-consciousness',
                            'image' => '/new-web/assets/media-corner/nov/p2/2.jpeg',
                            'content' =>
                                'The two-day symposium titled ‘ZG Consciousness’ concluded today at The Assam Royal Global University (RGU). Organised by the Dr Bhupen Hazarika Centre for Creativity and the Department of Geography and Geoinformatics of RGU...',
                        ],
                        [
                            'title' => 'ZG Consciousness Symposium begins at Royal Global University',
                            'summary' =>
                                'Time Stands Still when we Listen to Zubeen’s Voice: Dr Partha Sarathi Mahanta, IPS',
                            'date' => 'Guwahati, November 16, 2026:',
                            'link' => '/zg-consciousness-symposium-begins-at-royal-global-university',
                            'image' => '/new-web/assets/media-corner/nov/p1/1.jpeg',
                            'content' =>
                                'A two-day symposium titled ‘ZG Consciousness’ began today at The Assam Royal Global University (RGU), providing an academic and cultural platform to reflect on the enduring legacy, socio-cultural impact and philosophical vision of Zubeen Garg.',
                        ],
                        [
                            'title' =>
                                'Consensio 2026 concludes at Royal Global University with over 1,600 participants across 30+ events',
                            'summary' => '',
                            'date' => 'Guwahati, November 14, 2026:',
                            'link' =>
                                '/consensio-2026-concludes-at-royal-global-university-with-over-1600-participants-across-30-events',
                            'image' => '/new-web/assets/media-corner/nov/con/2.JPG',
                            'content' =>
                                'Consensio 2026, the annual flagship techno-management and cultural festival of The Assam Royal Global University (RGU), concluded today after two days of vibrant competitions, performances and creative celebrations. Held on November 13 and 14 under the theme ‘SuperBloom’, the festival witnessed participation from over 1,600 students competing in more than 30 events across diverse disciplines.',
                        ],
                        [
                            'title' =>
                                'Asian Games gold medallist Ankita Bhakat and Olympian Jayanta Talukdar felicitated at RGU',
                            'summary' => '',
                            'date' => 'Guwahati, November 11, 2026:',
                            'link' =>
                                '/asian-games-gold-medallist-ankita-bhakat-and-olympian-jayanta-talukdar-felicitated-at-royal-global-university',
                            'image' => '/mobile-assets/media-corner/2026/nov/12/3.jpeg',
                            'content' =>
                                'The Assam Royal Global University (RGU) on Tuesday felicitated its student and ace archer Ankita Bhakat for her historic gold medal triumph at the Asian Games 2026, celebrating her outstanding contribution to Indian sports. The university also felicitated Olympian and World Cup gold medallist Jayanta Talukdar, an MBA ...',
                        ],
                        [
                            'title' => '45th Session of NEIHA begins on 18 November at Royal Global University',
                            'summary' => '',
                            'date' => 'Guwahati, November 10, 2026:',
                            'link' => '/45th-session-of-neiha-begins-on-18-november-at-royal-global-university',
                            'image' => '/mobile-assets/rgu-blog/blog2.jpeg',
                            'content' =>
                                'The Assam Royal Global University is organising the forty-fifth session of the North East India History Association (NEIHA) this year on 18th, 19th and 20th of November 2026. It will be a three-day international event featuring intellectual discourses in the field of history.',
                        ],
                        [
                            'title' =>
                                'Bhupen Hazarika projected the overlooked pains of the exploited: Prof Alak Kumar Buragohain',
                            'summary' =>
                                'RGU launches indigenous software ‘SonicDiff’ to advance research and preservation of Assam’s musical heritage',
                            'date' => 'Guwahati, November 5, 2026:',
                            'link' =>
                                '/rgu-launches-indigenous-software-sonicdiff-to-advance-research-and-preservation-of-assams-musical-heritage',
                            'image' => '/mobile-assets/ads/nov/1.jpeg',
                            'content' => 'The Second Dr Bhupen Hazarika Oration Series, organised by the Dr Bhupen Hazarika Centre for Creativity at
                The Assam Royal Global University...',
                        ],
                        [
                            'title' =>
                                '“This Is the Time for India”: Sajjan Jindal Tells Royal Global University Graduates to Embrace Opportunities with Hard Work and Honesty',
                            'summary' => '',
                            'date' => 'Guwahati, October 31, 2026:',
                            'link' =>
                                '/this-is-the-time-for-india-sajjan-jindal-tells-royal-global-university-graduates-to-embrace-opportunities-with-hard-work-and-honesty',
                            'image' => '/new-web/assets/media-corner/nov/3.jpeg',
                            'content' =>
                                'Calling the present moment a defining period in India’s growth story, Sri Sajjan Jindal, Chairman and Managing Director of the JSW Group, urged graduating students of The Assam Royal Global University (RGU) to seize the opportunities ahead with dedication, hard work and honesty.',
                        ],
                        [
                            'title' =>
                                'Sixth Convocation of Royal Global University Concludes, 1609 Graduates Awarded Degrees',
                            'summary' =>
                                'The Sixth Convocation of The Assam Royal Global University (RGU) was held today in the presence of a galaxy of eminent dignitaries.',
                            'date' => 'Guwahati, October 30, 2026:',
                            'link' =>
                                '/sixth-convocation-of-royal-global-university-concludes-1609-graduates-awarded-degrees',
                            'image' => '/mobile-assets/media-corner/2026/nov/2.jpeg',
                            'content' =>
                                'The Royal School of Fashion Design and Technology (RSFT) of The Assam Royal Global University (RGU) celebrated the creativity and talent of its graduating designers through ‘Synthesis 2026 – A Graduation Design Showcase’, held at the Royal Garden on the university campus on Friday.',
                        ],
                        [
                            'title' => 'Synthesis 2026: Royal Global University’s Fashion Designers Take Centre Stage',
                            'summary' => 'Renowned designer Anju Modi addresses students, presents Awards',
                            'date' => 'Guwahati, October 10, 2026:',
                            'link' => '/synthesis-2026-royal-global-university-s-fashion-designers-take-centre-stage',
                            'image' => '/mobile-assets/media-corner/2026/oct/2/1.jpeg',
                            'content' =>
                                'The Royal School of Fashion Design and Technology (RSFT) of The Assam Royal Global University (RGU) celebrated the creativity and talent of its graduating designers through ‘Synthesis 2026 – A Graduation Design Showcase’, held at the Royal Garden on the university campus on Friday.',
                        ],
                        [
                            'title' =>
                                '3 RGU Teachers amongst World’s Top 2% Scientists & 13 among the Top 1,000 Global Scholars',
                            'summary' => '',
                            'date' => 'Guwahati, October 8, 2026:',
                            'link' =>
                                '/3-rgu-teachers-amongst-worlds-top-2-scientists-13-among-the-top-1000-global-scholars',
                            'image' => '/mobile-assets/media-corner/2026/oct/1/frame.png',
                            'content' =>
                                'Three faculty members of The Assam Royal Global University (RGU) have been named among the World’s Top 2% Scientists for 2026 in the global ranking published by published by Elsevier and Stanford University databases, on October 7.',
                        ],
                        [
                            'title' => '6th Convocation of Royal Global University on 30th October',
                            'summary' =>
                                'RGU to Confer Honoris Causa Degrees on Five Eminent Personalities at its 6th Convocation',
                            'date' => 'Guwahati, October 3, 2026:',
                            'link' => '/6th-convocation-of-royal-global-university-on-30th-october',
                            'image' => '/mobile-assets/rgu-blog/blog2.jpeg',
                            'content' => 'The Assam Royal Global University (RGU) will hold
                its 6th Convocation on Friday, October 30, 2026, marking another significant milestone in the academic
                journey of the University. The Convocation will be presided over by Sri Lakshman Prasad Acharya, Hon’ble
                Governor of Assam and the Visitor of RGU.',
                        ],
                        [
                            'title' =>
                                'RGU, Indian Coast Guard Join Hands to Expand Educational Opportunities for Defence Families',
                            'summary' => '',
                            'date' => 'Guwahati, October 1, 2026:',
                            'link' =>
                                '/rgu-indian-coast-guard-join-hands-to-expand-educational-opportunities-for-defence-families',
                            'image' => '/mobile-assets/mou-12.jpeg',
                            'content' =>
                                'The Assam Royal Global University (RGU) has signed a Memorandum of Understanding (MoU) with the Indian Coast Guard, Headquarters, New Delhi, to provide educational support to the dependents and wards of defence personnel.',
                        ],
                        [
                            'title' =>
                                '‘Royal Herald’ gives aspiring journalists a platform to find their voice: Dr P J Baruah',
                            'summary' => 'RSCOM journal’s second edition released; Royal Cine Society proposed at RGU',
                            'date' => 'Guwahati, September 30, 2026:',
                            'link' =>
                                '/royal-herald-gives-aspiring-journalists-a-platform-to-find-their-voice-dr-p-j-baruah',
                            'image' => '/mobile-assets/media-corner/2026/sep/9/1.jpeg',
                            'content' =>
                                'The second edition of Royal Herald, the journal of the Royal School of Communication (RSCOM), The Assam Royal Global University (RGU), was released at a function held at the university campus here today...',
                        ],
                        [
                            'title' => 'River Talks: Sabdakalpa 3rd Edition held at Royal Global University',
                            'summary' => '',
                            'date' => 'Guwahati, September 29, 2026:',
                            'link' => '/river-talks-sabdakalpa-3rd-edition-held-at-royal-global-university',
                            'image' => '/mobile-assets/media-corner/2026/sep/8/3.jpeg',
                            'content' =>
                                'The Assam Royal Global University held the 3rd edition of River Talks: Sabdakalpa on 25th September in the university premises...',
                        ],

                        [
                            'title' => 'Royal Global University Signs MoU with Assam Rifles',
                            'summary' => 'Introduces Special Scholarship Schemes for Wards of Defence Personnel',
                            'date' => 'Guwahati, September 25, 2026:',
                            'link' => '/royal-global-university-signs-mou-with-assam-rifles',
                            'image' => '/mobile-assets/media-corner/2026/sep/7/2.jpeg',
                            'content' =>
                                'Strengthening its commitment to nation-building through education and supporting the families of defence personnel, The Assam Royal Global University (RGU) signed a Memorandum of Understanding (MoU)...',
                        ],
                        [
                            'title' => 'High-Level India–Thailand Dialogue held at Royal Global University',
                            'summary' =>
                                'Dialogue focuses on education, health, youth and enterprise; RGU emerges as academic platform for strengthening India–Thailand linkages',
                            'date' => 'Guwahati, September 23, 2026:',
                            'link' => '/high-level-india-thailand-dialogue-held-at-royal-global-university',
                            'image' => '/mobile-assets/media-corner/2026/sep/6/3.jpeg',
                            'content' =>
                                'Asian Confluence, a Shillong-based think tank, in collaboration with the Department of Political Science and Public Administration of The Assam Royal Global University (RGU)...',
                        ],
                        [
                            'title' => 'Royal Global University Observes ‘Green Day’',
                            'summary' => 'Plantation Drive and Bicycle Distribution Mark Chancellor’s 63rd Birthday',
                            'date' => 'Guwahati, September 22, 2026:',
                            'link' => '/royal-global-university-observes-green-day',
                            'image' => '/mobile-assets/media-corner/2026/sep/5/1.jpeg',
                            'content' =>
                                'The 63rd Birthday of Dr. Ashok Kumar Pansari, Chancellor of The Assam Royal Global University (RGU), was observed today as a day of service, compassion and environmental responsibility, with activities focused on giving back to society and nature rather than conventional celebrations.',
                        ],
                        [
                            'title' =>
                                'RGU Celebrates Srimanta Sankardev Janmotsav with Sattriya, Mati Akhora and Bhaona',
                            'summary' => '',
                            'date' => 'Guwahati, September 21, 2026:',
                            'link' =>
                                '/rgu-celebrates-srimanta-sankardev-janmotsav-with-sattriya-mati-akhora-and-bhaona',
                            'image' => '/mobile-assets/media-corner/2026/sep/4/1.jpeg',
                            'content' =>
                                'The Centre for Indian Knowledge Systems of The Assam Royal Global University (RGU), organised a vibrant cultural programme to mark the Janmotsav of Mahapurush Srimanta Sankardev, celebrating Assam’s rich and enduring traditions of Sattriya, Mati Akhora and Bhaona.',
                        ],
                        [
                            'title' =>
                                'Zubeen Diwas Observed at Royal Global University; DBHCC to Conduct Research on Four Aspects of Zubeen Garg',
                            'summary' => 'Nahor sapling planted on RGU
                campus by Garima Saikia Garg',
                            'date' => 'Guwahati, September 18, 2026:',
                            'link' =>
                                '/zubeen-diwas-observed-at-royal-global-university-dbhcc-to-conduct-research-on-four-aspects-of-zubeen-garg',
                            'image' => '/mobile-assets/media-corner/2026/sep/zubeen/2.jpeg',
                            'content' => 'he Assam Royal Global University (RGU) observed
                Zubeen Diwas today to honour the enduring presence, music and legacy of legendary artiste Zubeen Garg. The
                programme commenced with a deeply symbolic gesture as Garima Saikia Garg, wife of Zubeen Garg, planted a
                Nahor sapling on the university campus.',
                        ],
                        [
                            'title' => '‘Ignite the Observer Within’: Author Kartikeya Vajpai Tells RGU Students',
                            'summary' => '',
                            'date' => 'Guwahati, September 11, 2026:',
                            'link' => '/ignite-the-observer-within-author-kartikeya-vajpai-tells-rgu-students',
                            'image' => '/mobile-assets/media-corner/2026/sep/2/1.jpeg',
                            'content' =>
                                'Author, advocate, philosopher, and modern spiritual seeker Kartikeya Vajpai interacted with students and faculty members of The Assam Royal Global University (RGU) at a ‘Meet-the-Author’ programme organised by the Office of Student Affairs on Friday.',
                        ],
                        [
                            'title' =>
                                '‘Ideas Must Be Countered with Ideas to Build a Naxal-Free India’: Aradhita Singh',
                            'summary' => '',
                            'date' => 'Guwahati, September 9, 2026:',
                            'link' => '/ideas-must-be-countered-with-ideas-to-build-a-naxal-free-india-aradhita-singh',
                            'image' => '/mobile-assets/media-corner/2026/sep/1/13.jpeg',
                            'content' => 'Ideas often travel faster than arms, and
                countering Naxalism therefore requires addressing not only its militant dimensions but also the ideology and
                narratives that sustain it, said Aradhita Singh, Research Fellow at India Foundation, New Delhi, at an
                interactive session held at The Assam Royal Global University (RGU) today.',
                        ],
                        [
                            'title' => 'RGU Concludes Year-Long Birth Centenary Celebrations of Dr. Bhupen Hazarika',
                            'summary' => '',
                            'date' => 'Guwahati, September 3, 2026:',
                            'link' => '/rgu-concludes-year-long-birth-centenary-celebrations-of-dr-bhupen-hazarika',
                            'image' => '/mobile-assets/media-corner/2026/aug/sep/1/Book Cover.jpeg',
                            'content' =>
                                'The Assam Royal Global University (RGU) brought the year-long celebrations marking the birth centenary of legendary cultural icon Dr. Bhupen Hazarika to a befitting close today with reflection, conversation, poetry and music, celebrating the life, works and enduring legacy of the Bard of the Brahmaputra.',
                        ],
                        [
                            'title' =>
                                'RGU Hosts International Scholar-in-Residence Dr. Licia Proserpio for Academic Sessions on Social Science Research',
                            'summary' => '',
                            'date' => 'Guwahati, August 28, 2026:',
                            'link' =>
                                '/rgu-hosts-international-scholar-in-residence-dr-licia-proserpio-for-academic-sessions-on-social-science-research',
                            'image' => '/mobile-assets/media-corner/2026/aug/32/n2.jpeg',
                            'content' =>
                                'The Assam Royal Global University (RGU) is hosting a series of academic training sessions under its Scholar-in-Residence initiative, featuring Dr. Licia Proserpio, Social Anthropologist and Assistant Professor at the University of Bologna, Italy, who has joined the University as a Visiting Faculty from August 25 to September 2, 2026.',
                        ],
                        [
                            'title' =>
                                'Royal Global University Signs MoU with Star Cement to Develop Carbon Footprint Reduction Framework for Schools',
                            'summary' => '',
                            'date' => 'Guwahati, August 26, 2026:',
                            'link' =>
                                '/royal-global-university-signs-mou-with-star-cement-to-develop-carbon-footprint-reduction-framework-for-schools',
                            'image' => '/mobile-assets/media-corner/2026/aug/26-aug/2.jpeg',
                            'content' => 'The Assam Royal Global University (RGU) has signed a
                Memorandum of Understanding (MoU) with the Star Cement Charitable Trust, the voluntary humanitarian trust of
                Star Cement Limited, marking an important industry–academia collaboration aimed at developing a structured
                framework and action plan for reducing the carbon footprint of schools.',
                        ],
                        [
                            'title' => '5-day-long FDP on Entrepreneurship & Start-up held at Royal Global University',
                            'summary' => '',
                            'date' => 'Guwahati, August 22, 2026:',
                            'link' => '/5-day-long-fdp-on-entrepreneurship-start-up-held-at-royal-global-university',
                            'image' => '/mobile-assets/media-corner/2026/aug/25/121.jpeg',
                            'content' => 'The Entrepreneurship Cell of The Assam Royal Global
                University (RGU) has successfully organised a five-day Faculty Development Programme (FDP) from 17th-21st
                Aug, 2026 on “Entrepreneurship, Innovation and Start-up Development” bringing together faculty members,
                academic leaders and aspiring innovators to strengthen their understanding of entrepreneurship and the
                evolving start-up ecosystem.',
                        ],
                        [
                            'title' =>
                                'RGU only private university from NE to get Centre start-up grant for biomedical research for 2026-27',
                            'summary' => '',
                            'date' => 'Guwahati, August 20, 2026:',
                            'link' =>
                                '/rgu-only-private-university-from-ne-to-get-centres-start-up-grant-for-biomedical-research-for-2026-27',
                            'image' => '/mobile-assets/media-corner/2026/aug/20/4.png',
                            'content' =>
                                'The Assam Royal Global University (RGU) has received a three-year Start-Up Grant for Induction into Biomedical and Health Research under the Human Resource Development (HRD) Scheme of the Department of Health Research, Government of India, for 2026-27, officials said.',
                        ],
                        [
                            'title' => 'IGNCA & Royal Global University Organise Exhibition on Partition Horrors',
                            'summary' => '',
                            'date' => 'Guwahati, August 19, 2026:',
                            'link' => '/ignca-royal-global-university-organise-exhibition-on-partition-horrors',
                            'image' => '/mobile-assets/media-corner/2026/aug/20/3.jpeg',
                            'content' =>
                                'An exhibition titled “Memory, Loss & Resilience: 14 August 1947”, has been organised by the Indira Gandhi National Centre for the Arts (IGNCA), Regional Centre, Guwahati, in collaboration with the Royal School of Languages, The Assam Royal Global University (RGU). The exhibition is currently underway at the GHI Block of the University, and will continue till 20 August 2026.',
                        ],
                        [
                            'title' => 'RGU Celebrates 80th Independence Day with Patriotic and Cultural Grandeur',
                            'summary' => '',
                            'date' => 'Guwahati, August 15, 2026:',
                            'link' => '/rgu-celebrates-80th-independence-day-with-patriotic-and-cultural-grandeur',
                            'image' => '/mobile-assets/media-corner/2026/aug/15/2.jpeg',
                            'content' =>
                                'The Assam Royal Global University (RGU) celebrated the 80th Independence Day of India with patriotic fervour and cultural splendour, as the entire campus came alive in the vibrant colours of the Tricolour. The celebrations featured inspiring speeches, soulful music, traditional dance and a colourful cultural presentation, reflecting the spirit of unity in diversity that defines the nation.',
                        ],
                        [
                            'title' => '757 Students Awarded Scholarships by Royal Global University for AY 2026-27',
                            'summary' => '',
                            'date' => 'Guwahati, August 14, 2026:',
                            'link' => '/757-students-awarded-scholarships-by-royal-global-university-for-ay-2026-27',
                            'image' => '/mobile-assets/media-corner/2026/aug/new-file/3.jpeg',
                            'content' =>
                                'Reinforcing its commitment to promoting higher education and encouraging meritorious students from the Northeast, The Assam Royal Global University (RGU) today organised the Felicitation Ceremony for Scholarship Awardees, honouring more than 700 newly admitted students across various programmes for the Academic Year 2026–27.',
                        ],
                        [
                            'title' => 'RGU Organises ‘Walk to the Library’ to Promote a Culture of Reading',
                            'summary' => '',
                            'date' => 'Guwahati, August 12, 2026:',
                            'link' => '/rgu-organises-walk-to-the-library-to-promote-a-culture-of-reading',
                            'image' => '/mobile-assets/media-corner/2026/aug/1file/1.jpeg',
                            'content' =>
                                'On the occasion of Librarian’s Day, The Assam Royal University (RGU) organised a special programme titled “Walk to the Library” on Wednesday, August 12, with the objective of inspiring and enthusing the university fraternity to embrace reading as an integral part of academic and personal life.',
                        ],
                        [
                            'title' => 'RGU Celebrates International Day of the World’s Indigenous Peoples’',
                            'summary' =>
                                'Traditional knowledge shows how to live in greater harmony with nature: Minister Biswajit Daimary at Royal Global University',
                            'date' => 'Guwahati, August 11, 2026:',
                            'link' => '/rgu-celebrates-international-day-of-the-worlds-indigenous-peoples',
                            'image' => '/mobile-assets/media-corner/2026/aug/2.jpeg',
                            'content' =>
                                'The International Day of the World’s Indigenous Peoples was celebrated by The Assam Royal Global University (RGU) on Tuesday with a vibrant cultural and scholarly programme...',
                        ],
                        [
                            'title' =>
                                'Singer & Media Professional Mayukh Hazarika Joins Royal Global University as Professor of Practice’',
                            'summary' => '',
                            'date' => 'Guwahati, August 10, 2026:',
                            'link' =>
                                '/singer-media-professional-mayukh-hazarika-joins-royal-global-university-as-professor-of-practice',
                            'image' => '/mobile-assets/media-corner/Mayukh.jpeg',
                            'content' =>
                                'The Assam Royal Global University (RGU) has appointed veteran media professional and acclaimed Assamese musician Shri Mayukh Hazarika as Professor of Practice at the Royal School of Communication and Media. Shri Hazarika brings nearly three decades of distinguished experience in national media, television, creative communications and event management...',
                        ],
                        [
                            'title' => 'Royal Global University Launches Annual Lookbook ‘Threads of Tomorrow–2026’',
                            'summary' => '',
                            'date' => 'Guwahati, August 4, 2026:',
                            'link' => '/royal-global-university-launches-annual-lookbook-threads-of-tomorrow-2026',
                            'image' => '/mobile-assets/media-corner/2026/aug/f3.jpeg',
                            'content' =>
                                'The Royal School of Fashion Design and Technology (RSFT) at The Assam Royal Global University (RGU) on Tuesday launched the second edition of its annual lookbook, Threads of Tomorrow–2026, showcasing the creative work of its graduating batch. The University also inaugurated a new fashion studio, The Design Atelier, during the programme...',
                        ],
                        [
                            'title' => 'Robo Dog draws Nation-wide Attention with ‘Assam Needs You’ for Flood Victims',
                            'summary' => '',
                            'date' => 'Guwahati, August 3, 2026:',
                            'link' => '/robo-dog-draws-nation-wide-attention-with-assam-needs-you-for-flood-victims',
                            'image' => '/mobile-assets/media-corner/2026/aug-1.jpeg',
                            'content' =>
                                'Spectators at the ACA Stadium, Barsapara, witnessed a meaningful moment during yesterday’s Imperial Blue Packaged Drinking Water Assam Premier League match between Guwahati Royals and Jorhat Stallions...',
                        ],
                        [
                            'title' => 'Royal Global University Welcomes New Students with Deeksharambh 2026',
                            'summary' => 'RGU Commences 19-Day Student Induction Programme, Deeksharambh 2026',
                            'date' => 'Guwahati, July 29, 2026:',
                            'link' => '/royal-global-university-welcomes-new-students-with-deeksharambh-2026',
                            'image' => '/mobile-assets/media-corner/2026/july/d/2.JPG',
                            'content' =>
                                'The Assam Royal Global University (RGU) today commenced Deeksharambh 2026, its annual Student Induction Programme for newly admitted undergraduate students...',
                        ],
                        [
                            'title' =>
                                'RGU Prof. Appointed Chair Prof. of Srimanta Sankardev Chair at Panjab University',
                            'summary' => '',
                            'date' => 'Guwahati, July 21, 2026:',
                            'link' => '/rgu-prof-appointed-chair-prof-of-srimanta-sankardev-chair-at-panjab-university',
                            'image' => '/mobile-assets/media-corner/2026/10/Dr. Pradip Jyoti Mahanta.jpeg',
                            'content' =>
                                'Dr. Pradip Jyoti Mahanta, distinguished academic and senior Professor of English at The Assam Royal Global University (RGU), has been appointed Chair Professor of the prestigious Srimanta Sankardev Chair at Panjab University, Chandigarh...',
                        ],
                        [
                            'title' =>
                                'Internationally Acclaimed Prof. Thinley from Bhutan joins Royal Global University',
                            'summary' =>
                                'Mindfulness Skill to be Introduced among RGU Students for Greater Focus: Prof Thinley',
                            'date' => 'Guwahati, July 14, 2026:',
                            'link' =>
                                '/internationally-acclaimed-prof-thinley-from-bhutan-joins-royal-global-university',
                            'image' => '/mobile-assets/media-corner/2026/july/2.png',
                            'content' =>
                                'The Assam Royal Global University (RGU) has welcomed internationally renowned academician, education leader, researcher, and advocate of holistic education, Dr. Dorji Thinley as Professor in the Department of English...',
                        ],
                        [
                            'title' =>
                                'RGU Felicitates VC and Faculty Members for Recognition Among World’s Top 5% Scientists',
                            'summary' => '',
                            'date' => 'Guwahati, July 10, 2026:',
                            'link' =>
                                '/rgu-felicitates-vc-and-faculty-members-for-recognition-among-worlds-top-5-scientists',
                            'image' => '/mobile-assets/media-corner/2026/scientice.png',
                            'content' =>
                                'The Assam Royal Global University (RGU) has felicitated its Vice Chancellor and three more faculty members for their remarkable achievement of being recognised among the Top 5% Scientists globally by SciRank Global Registry...',
                        ],
                        [
                            'title' =>
                                'Royal Global University Signs MoU with Assam Police to Expand Educational Opportunities for Police Families',
                            'summary' => '',
                            'date' => 'Guwahati, July 3, 2026:',
                            'link' => '/rgu-signs-moU-with-assam-police',
                            'image' => '/mobile-assets/media-corner/2026/assam.png',
                            'content' =>
                                'In a significant initiative aimed at supporting the families of police personnel through quality higher education, The Assam Royal Global University (RGU) has signed a Memorandum of Understanding (MoU) with the Assam Police...',
                        ],
                        [
                            'title' => 'Guwahati Royals unveiled at Assam Premier League launch',
                            'summary' => '',
                            'date' => 'Guwahati, June 21, 2026:',
                            'link' => '/guwahati-royals-unveiled-at-assam-premier-league-launch',
                            'image' => '/mobile-assets/media-corner/2026/jun/news10-1.jpeg',
                            'content' =>
                                'Guwahati Royals, a Royal Group initiative, was officially unveiled today as one of the eight participating franchises of the inaugural Assam Premier League during a launch ceremony organised by the Assam Cricket Association at the ACA Stadium in Barsapara.',
                        ],
                        [
                            'title' =>
                                'Royal Global University Honoured as “Most Eminent University of North East India” at Education Eminence Awards 2026',
                            'summary' => '',
                            'date' => 'Guwahati, June 21, 2026:',
                            'link' =>
                                '/royal-global-university-honoured-as-most-eminent-university-of-north-east-india-at-education-eminence-awards-2026',
                            'image' => '/mobile-assets/media-corner/2026/jun/news-9.jpeg',
                            'content' =>
                                'In a significant recognition of its outstanding contribution to higher education, The Assam Royal Global University (RGU) has been conferred the prestigious “Most Eminent University of North East India”...',
                        ],
                        [
                            'title' =>
                                'RGU celebrates the spirit of Jyoti Prasad Agarwala and Bishnu Prasad Rava by launching commemorative volumes',
                            'summary' =>
                                'The voices of Assam’s cultural trinity gave society self-consciousness and dignity: Prof. Bijoy H. Boruah at RGU',
                            'date' => 'Guwahati, June 18, 2026:',
                            'link' =>
                                '/rgu-celebrates-the-spirit-of-jyoti-prasad-agarwala-and-bishnu-prasad-rava-by-launching-commemorative-volumes',
                            'image' => '/mobile-assets/media-corner/2026/jun/181.jpeg',
                            'content' => 'The Dr. Bhupen Hazarika Centre for Creativity of The Assam Royal Global University (RGU) today organized a
                special literary and cultural programme at Jyoti Mancha to mark the publication and launch of two
                commemorative volumes...',
                        ],
                        [
                            'title' => 'Nagaland Police Signs MoU with Royal Global University',
                            'summary' => '',
                            'date' => 'Guwahati, June 16, 2026:',
                            'link' => '/nagaland-police-signs-mou-with-royal-global-university',
                            'image' => '/mobile-assets/ads/5-16/16-1.jpeg',
                            'content' =>
                                'The Assam Royal Global University (RGU) signed a Memorandum of Understanding (MoU) with the Nagaland Police today in a significant step towards expanding educational opportunities for the families of police personnel. The agreement was formalised at the Office of the Director General of Police in Kohima in the presence of senior officials from Nagaland Police and RGU.',
                        ],
                        [
                            'title' =>
                                'Sangeet Natak Akademi awardee Bhaskar Jyoti Ojah felicitated by Royal Global University',
                            'summary' => '',
                            'date' => 'Guwahati, June 12, 2026:',
                            'link' =>
                                '/sangeet-natak-akademi-awardee-bhaskar-jyoti-ojah-felicitated-by-royal-global-university',
                            'image' => '/mobile-assets/media-corner/2026/1211.jpeg',
                            'content' =>
                                'Dr. Bhupen Hazarika Centre for Creativity of The Assam Royal Global University (RGU) has felicitated noted Sattriya music composer and percussionist Bhaskar Jyoti Ojah at the University campus today on receiving the prestigious Sangeet Natak Akademi Award 2025 for his outstanding contribution to Music Composition in Sattriya Dance.',
                        ],
                        [
                            'title' =>
                                'NEC Secretary Inaugurates Agricultural Sciences Laboratories at Royal Global University',
                            'summary' =>
                                'Agricultural Laboratories at RGU to Boost Development of NE Region: NEC Secretary',
                            'date' => 'Guwahati, June 10, 2026:',
                            'link' =>
                                '/nec-secretary-inaugurates-agricultural-sciences-laboratories-at-royal-global-university',
                            'image' => '/mobile-assets/media-corner/2026/jun/2.jpeg',
                            'content' =>
                                'In a significant boost to agricultural education and research in the region, Sri S. K. Bhalla, Secretary, North Eastern Council (NEC), Government of India, Ministry of Development of North Eastern Region (DoNER)...',
                        ],
                        [
                            'title' => 'Royal Global University Inks Pact with Sashastra Seema Bal in New Delhi',
                            'summary' => '',
                            'date' => 'Guwahati, June 8, 2026:',
                            'link' => '/royal-global-university-inks-pact-with-sashastra-seema-bal-in-new-delhi',
                            'image' => '/mobile-assets/ads/5-16/MoU.jpeg',
                            'content' =>
                                'In a significant step towards strengthening its commitment to nation-building through education, The Assam Royal Global University (RGU) today signed a landmark Memorandum of Understanding (MoU) with the Sashastra Seema Bal (SSB) at the Director General Headquarters, East Block-V, R.K. Puram, New Delhi.',
                        ],
                        [
                            'title' => 'Royal Global University observes World Environment Day',
                            'summary' => 'Become mini ambassadors of environmental development: Brig N C Khuman at RGU',
                            'date' => 'Guwahati, June 5, 2026:',
                            'link' => '/royal-global-university-observes-world-environment-day',
                            'image' => '/mobile-assets/media-corner/2026/jun/1/1.jpeg',
                            'content' =>
                                'The Assam Royal Global University (RGU) observed World Environment Day with great enthusiasm and commitment through a series of awareness and community engagement activities.',
                        ],
                        [
                            'title' =>
                                'RGU Pharmacy Students Shine at Pharma Anveshan 2026, to Represent Assam at National Level',
                            'summary' => '',
                            'date' => 'Guwahati, June 4, 2026:',
                            'link' =>
                                '/rgu-pharmacy-students-shine-at-pharma-anveshan-2026-to-represent-assam-at-national-level',
                            'image' => '/mobile-assets/media-corner/2026/jun/pra-1.jpeg',
                            'content' =>
                                'Two M. Pharm (Pharmacognosy Branch) students of the Royal School of Pharmacy, The Assam Royal Global University (RGU), brought laurels to the university by securing the State-Level 2nd Winner position at Pharma Anveshan 2026, Northeast Zone, held at Assam Down Town University recently. The achiever students are Ananya Saha and Tado Puning.',
                        ],
                        [
                            'title' => 'Royal Global University Proceeds with FYUGP',
                            'summary' => '',
                            'date' => 'Guwahati, May 30, 2026:',
                            'link' => '/royal-global-university-proceeds-with-fyugp',
                            'image' => '/mobile-assets/rgu-blog/blog2.jpeg',
                            'content' =>
                                'The Assam Royal Global University (RGU), the premiere higher education institution in the North-east India is all set for full implementation of the NEP 2020 with students joining the final year programme under the Four-Year Undergraduate Programme (FYUGP).',
                        ],
                        [
                            'title' =>
                                'Royal Global University & Tea Board of India jointly celebrates International Tea Day',
                            'summary' => '',
                            'date' => 'Guwahati, May 25, 2026:',
                            'link' =>
                                '/royal-global-university-tea-board-of-india-jointly-celebrates-international-tea-day',
                            'image' => '/mobile-assets/media-corner/2026/26/2.jpeg',
                            'content' =>
                                'The Assam Royal Global University, in collaboration with the Tea Board of India, has recently celebrated International Tea Day 2026 with great enthusiasm and participation from students, faculty members, and distinguished guests. The celebration was conducted in accordance with this year’s International Tea Day theme...',
                        ],
                        [
                            'title' =>
                                'RGU hosts 12th Edition of Kala Samvad in collaboration with Sangeet Natak Akademi',
                            'summary' => '',
                            'date' => 'Guwahati, May 22, 2026:',
                            'link' =>
                                '/rgu-hosts-12th-edition-of-kala-samvad-in-collaboration-with-sangeet-natak-akademi',
                            'image' => '/mobile-assets/media-corner/2026/22/2.jpeg',
                            'content' =>
                                'The Sangeet Natak Akademi, Ministry of Culture, Govt of India New Delhi in association with The Department of English, Royal School of Languages has organied the 12th edition of Kala Samvad, a distinguished lecture-cum-discussion series here today at Jyoti Mancha at the university campus.',
                        ],
                        [
                            'title' => 'Placement Felicitation held at Royal Global University',
                            'summary' => '',
                            'date' => 'Guwahati, May 20, 2026:',
                            'link' => '/placement-felicitation-held-at-royal-global-university',
                            'image' => '/mobile-assets/media-corner/2026/Placed%20students%20felicitated.jpeg',
                            'content' =>
                                'A Placement Felicitation Program was organised by The Assam Royal Global University (RGU) at its campus yesterday to celebrate the remarkable achievements of students who have successfully secured placements and career opportunities across various reputed organizations.',
                        ],
                        [
                            'title' =>
                                'Royal Global University Launches ‘River Talks—Sabda Kalpa’: A Monthly Literary Series',
                            'summary' =>
                                'Inaugural Edition Celebrates “Poetry of the Soul” with Four Distinguished Poets',
                            'date' => 'Guwahati, May 17, 2026:',
                            'link' =>
                                '/royal-global-university-launches-river-talks-sabda-kalpa-a-monthly-literary-series',
                            'image' => '/mobile-assets/media-corner/2026/18/2.jpeg',
                            'content' =>
                                'The Assam Royal Global University (RGU) has inaugurated ‘River Talks—Sabda Kalpa’, a new monthly literary event dedicated to fostering a vibrant culture of literature, language, and the arts.',
                        ],
                        [
                            'title' => 'Meghalaya Sports Minister Shylla inaugurates Zenith & Pickleball Court at RGU',
                            'summary' => '',
                            'date' => 'Guwahati, May 14, 2026:',
                            'link' => '/meghalaya-sports-minister-shylla-inaugurates-zenith-pickleball-court-at-rgu',
                            'image' => '/mobile-assets/media-corner/2026/14/2.jpeg',
                            'content' =>
                                'Shri Wailadmiki Shylla, Minister of Sports & Youth Affairs, Government of Meghalaya, visited The Assam Royal Global University (RGU) today and took part in a series of programmes aimed at promoting student engagement, sports culture, and environmental awareness on the university campus.',
                        ],
                        [
                            'title' => 'Indian Museum Kolkata Launches 7-day Exhibition at Royal Global University',
                            'summary' => '',
                            'date' => 'Guwahati, May 13, 2026:',
                            'link' => '/indian-museum-kolkata-launches-7-day-exhibition-at-royal-global-university',
                            'image' => '/mobile-assets/media-corner/2026/12/3.jpg',
                            'content' =>
                                'Bharat – Contours of Continuity —a 7-day-long special museum exhibition has been inaugurated today at the Assam Royal Global University (RGU) celebrating the International Museum Day 2026 and commemorating 150 years of Vande Mataram. This significant programme has been hosted by RGU...',
                        ],
                        [
                            'title' =>
                                'RGU joins hands with Indian Museum Kolkata to hold 7-day-long Exhibition& Workshops',
                            'summary' => '',
                            'date' => 'Guwahati, May 11, 2026:',
                            'link' =>
                                '/rgu-joins-hands-with-indian-museum-kolkata-to-hold-7-day-long-exhibition-workshops',
                            'image' => '/mobile-assets/RGU%20joins.jpeg',
                            'content' =>
                                'The Assam Royal Global University is set to host a landmark cultural and academic initiative in collaboration with the Indian Museum, Kolkata, under the Ministry of Culture, Government of India. The programme is being organised in celebration of International Museum Day 2026 and the commemoration of 150 Years of Vande Mataram.',
                        ],
                        [
                            'title' => 'Health Screening Camp conducted at Chakardo Ayushman Arogya Mandir',
                            'summary' => '',
                            'date' => 'Guwahati, May 8, 2026:',
                            'link' => '/health-screening-camp-conducted-at-chakardo-ayushman-arogya-mandir',
                            'image' => '/mobile-assets/media-corner/2026/11/2.jpeg',
                            'content' =>
                                'A Comprehensive Health Screening Camp has been successfully organized today at Chakardo Ayushman Arogya Mandir near Deepor Beel in Pamohi here by the Royal School of Medical and Allied Sciences (RSMAS) and NSS Unit of The Assam Royal Global University (RGU) in collaboration with the Office of the Joint Director of Health Services, Kamrup (Amingaon) and Ayurvedic Medical Organisation, Assam.',
                        ],
                        [
                            'title' =>
                                'RGU Student wins Silver at State Arm Wrestling Championship, Qualifies for Nationals',
                            'summary' => '',
                            'date' => 'Guwahati, May 6, 2026:',
                            'link' =>
                                '/rgu-student-wins-silver-at-state-arm-wrestling-championship-qualifies-for-nationals',
                            'image' => '/mobile-assets/media-corner/2026/may/new/Abhay%20Chaudhary.jpg',
                            'content' =>
                                'Abhay Chaudhary, a B.Tech. Computer Science & Engineering (CSE) 2nd semester student, at The Assam Royal Global University (RGU) has brought laurels to the university through his outstanding performance in arm wrestling.',
                        ],
                        [
                            'title' => 'Training on Forest Ecosystem Services held at RGU',
                            'summary' => '',
                            'date' => 'Guwahati, May 5, 2026:',
                            'link' => '/capacity-building-session-on-internship-engagement-and-career-development',
                            'image' => '/mobile-assets/media-corner/2026/may/5-may.jpg',
                            'content' =>
                                'The Department of Forestry at The Assam Royal Global University has recently organized a Training Program on Quantification of Forest Ecosystem Services (FES), integrating field-based learning with hands-on exposure for students.',
                        ],
                        [
                            'title' => 'Royal Global University Faculty Honoured with Best Scientist Award',
                            'summary' => '',
                            'date' => 'Guwahati, May 4, 2026:',
                            'link' => '/royal-global-university-faculty-honoured-with-best-scientist-award',
                            'image' => '/mobile-assets/media-corner/2026/may/1.jpeg',
                            'content' =>
                                'Jebin Sultana, Assistant Professor and Coordinator in the Department of Food Science and Nutrition (Nutrition & Dietetics) at The Assam Royal Global University (RGU), has been conferred the prestigious Best Scientist Award in Food and Nutrition – 2026 at the 13th International Conference on Frontiers in Science and Technology for Sustainable Agricultural and Environmental Development (FSTSAED-2026).',
                        ],
                        [
                            'title' => 'May Day celebrated at RGU with Cultural Fervour and Gratitude to Support Staff',
                            'summary' => '',
                            'date' => 'Guwahati, May 1, 2026:',
                            'link' => '/may-day-celebrated-at-rgu-with-cultural-fervour-and-gratitude-to-support-staff',
                            'image' => '/mobile-assets/media-corner/2026/may-1/3.jpeg',
                            'content' =>
                                'The Assam Royal Global University (RGU) celebrated International Workers’ Day with great enthusiasm, respect, and cultural vibrancy at the university campus today. The celebration was organised to honour the invaluable contribution, dedication, and tireless service of the support staff members of Royal Global University and Royal Global School, whose relentless efforts ensure the smooth...',
                        ],
                        [
                            'title' =>
                                'Create International Brotherhood Through Dance: Padma Bhushan Nrityacharya Jatin Goswami at RGU',
                            'summary' => '',
                            'date' => 'Guwahati, April 30, 2026:',
                            'link' =>
                                '/create-international-brotherhood-through-dance-padma-bhushan-nrityacharya-jatin-goswami-at-rgu',
                            'image' => '/mobile-assets/media-corner/2026/aprl/4.jpeg',
                            'content' =>
                                'The Assam Royal Global University (RGU) celebrated World Dance Day 2026 with “Nritya Arpanam”, a graceful tribute to the spirit of rhythm, expression, and cultural heritage. The vibrant cultural programme was held yesterday at Jyoti Manch, bringing together students, artists, academicians, and dance enthusiasts...',
                        ],
                        [
                            'title' => 'Sahitya Akademi & RGU Organise Symposium on Charita Puthi Tradition of Assam',
                            'summary' => 'Assam’s Unique Biographical Tradition Celebrated at RGU Symposium',
                            'date' => 'Guwahati, April 29, 2026:',
                            'link' => '/sahitya-akademi-and-rgu-organise-symposium-on-charita-puthi-tradition-of-assam',
                            'image' => '/mobile-assets/media-corner/2026/apr/1.jpeg',
                            'content' =>
                                'A significant symposium on the rich tradition of Charita literature in Assam was held today at The Assam Royal Global University (RGU), bringing together eminent scholars, academicians, and students for a day of insightful discussions. ',
                        ],
                        [
                            'title' => 'RGU observes National Public Relations Day',
                            'summary' => '',
                            'date' => 'Guwahati, April 22, 2026:',
                            'link' => '/rgu-observes-national-public-relations-day',
                            'image' => '/mobile-assets/media-corner/2026/22-4.jpeg',
                            'content' => 'The Royal School of Communication and Media, in
                collaboration with the PRSI Guwahati Chapter, observed the National Public Relations Day on 21st April 2026
                at the premises of the Assam Royal Global University. The topic of panel discussion was “Public Relations:
                The Emerging Fifth Pillar of Democracy”, which had expert panellists from diverse field.',
                        ],
                        [
                            'title' => 'MoU with RGU will benefit Wards of Meghalaya Police: DGP Meghalaya',
                            'summary' => 'Landmark MoU signed between Meghalaya Police & Royal Global University',
                            'date' => 'Guwahati, April 18, 2026:',
                            'link' => '/mou-with-rgu-will-benefit-wards-of-meghalaya-police-dgp-meghalaya',
                            'image' => '/mobile-assets/media-corner/2026/mou/m-1.jpeg',
                            'content' =>
                                'Reinforcing its commitment to nation-building through education, The Assam Royal Global University (RGU) has signed a landmark Memorandum of Understanding (MoU) with the Meghalaya Police.',
                        ],
                        [
                            'title' =>
                                'Royal Global University Signs Landmark MoU with Indian Navy to Support Wards of Defence Personnel',
                            'summary' => '',
                            'date' => 'Guwahati, April 16, 2026:',
                            'link' =>
                                '/royal-global-university-signs-landmark-mou-with-indian-navy-to-support-wards-of-defence-personnel',
                            'image' => '/mobile-assets/media-corner/2026/mou/MOU-2.jpeg',
                            'content' =>
                                'In a significant stride towards reinforcing its commitment to nation-building through education, The Assam Royal Global University (RGU) has signed a landmark Memorandum of Understanding (MoU) with the Indian Navy on Monday at the office of the Navy Welfare and Wellness Association (NWWA), Chanakyapuri, New Delhi.',
                        ],
                        [
                            'title' => 'ICMR Awards ₹90 Lakhs in Research Grants to RGU Faculty for Medical Studies',
                            'summary' => '',
                            'date' => 'Guwahati, April 10, 2026:',
                            'link' => '/icmr-awards-90-lakhs-in-research-grants-to-rgu-faculty-for-medical-studies',
                            'image' => '/mobile-assets/media-corner/2026/10/ICMR.png',
                            'content' =>
                                'In a significant boost to advanced medical and translational research, the Indian Council of Medical Research (ICMR), New Delhi has awarded four prestigious research project grants worth ₹90 lakhs to faculty members of The Assam Royal Global University (RGU).',
                        ],
                        [
                            'title' =>
                                'Northeast must become India’s next pharma hub: PCI President speaks at Royal Global University',
                            'summary' => '',
                            'date' => 'Guwahati, April 6, 2026:',
                            'link' =>
                                '/northeast-must-become-indias-next-pharma-hub-pci-president-speaks-at-royal-global-university',
                            'image' => '/mobile-assets/media-corner/2026/media604.jpeg',
                            'content' => 'In a significant initiative aimed at inspiring future
                pharmacy professionals, the Pharmacy Council of India (PCI) today organised an awareness programme titled
                “Inspire & Interact” with pharmacy students from across the Northeast at The Assam Royal Global University
                (RGU)
and featured an enlightening address by Dr. Montukumar M. Patel, President, Pharmacy Council of India
                (PCI).',
                        ],
                        [
                            'title' =>
                                'Royal Global University partners with TCS to start industry-integrated programmes',
                            'summary' => '',
                            'date' => 'Guwahati, April 4, 2026:',
                            'link' =>
                                '/royal-global-university-partners-with-tcs-to-start-industry-integrated-programmes',
                            'image' => '/mobile-assets/rgu-blog/blog2.jpeg',
                            'content' =>
                                'In a significant step towards strengthening industry–academia collaboration in Northeast India, The Assam Royal Global University (RGU) has signed a Memorandum of Understanding (MoU) with Tata Consultancy Services (TCS) to launch an industry-integrated undergraduate programme in Computer Science Engineering...',
                        ],
                        [
                            'title' => 'Art Grantee award to RGU alumnus at Hyundai Art for Hope 2026 in New Delhi',
                            'summary' => '',
                            'date' => 'Guwahati, March 31, 2026:',
                            'link' => '/art-grantee-award-to-rgu-alumnus-at-hyundai-art-for-hope-2026-in-new-delhi',
                            'image' => '/mobile-assets/media-corner/2026/1.jpeg',
                            'content' => 'Prabhat Jyoti Gowala, an alumnus of The Assam Royal
                Global University (RGU) has earned recognition as an Art Grantee at the prestigious “Art for Hope 2026”
                exhibition, organized by Hyundai Motor India Foundation at Travancore Palace in New Delhi.',
                        ],
                        [
                            'title' => 'RGU organizes workshop on Putala Nach – The Puppetry of Assam',
                            'summary' => '',
                            'date' => 'Guwahati, March 30, 2026:',
                            'link' => '/rgu-organizes-workshop-on-putala-nach-the-puppetry-of-assam',
                            'image' => '/mobile-assets/media-corner/news83/1.jpeg',
                            'content' => 'On the occasion of World Theatre Day, a two-day
                workshop on Putala Nách – The Puppetry of Assam was organised by the Centre for Indian Knowledge Systems in
                association with the Royal School of Fine Arts and IQAC.',
                        ],
                        [
                            'title' => 'Royal Global University to Introduce UG and PG Programmes in Assamese',
                            'summary' => '',
                            'date' => 'Guwahati, March 23, 2026:',
                            'link' => '/royal-global-university-to-introduce-ug-and-pg-programmes-in-assamese',
                            'image' => 'mobile-assets/rgu-blog/blog2.jpeg',
                            'content' =>
                                'In a significant step towards promoting higher learning, research, and scholarly engagement in Assamese language and literature, The Assam Royal Global University (RGU) has decided to introduce modern Undergraduate and Postgraduate programmes in Assamese from the upcoming academic session. The programmes will be designed in accordance with the National Education Policy (NEP)...',
                        ],
                        [
                            'title' => 'Discourse on Concept of Time at RGU Marks Hindu Lunar New Year',
                            'summary' => '',
                            'date' => 'Guwahati, March 19, 2026:',
                            'link' => '/discourse-on-concept-of-time-at-rgu-marks-hindu-lunar-new-year',
                            'image' => 'mobile-assets/media-corner/news83/19326.jpeg',
                            'content' =>
                                'The Assam Royal Global University (RGU) celebrated the beginning of the Hindu Lunar New Year today with a thought-provoking discourse on “The Concept of Time,” beautifully highlighting the harmony between science and culture while emphasising India’s rich astronomical heritage.',
                        ],
                        [
                            'title' =>
                                'Royal Global University Connects Talent with Industry at Mega Placement Day 2026',
                            'summary' => '',
                            'date' => 'Guwahati, March 17, 2026:',
                            'link' =>
                                '/royal-global-university-connects-talent-with-industry-at-mega-placement-day-2026',
                            'image' => 'mobile-assets/media-corner/news83/183262.jpeg',
                            'content' => 'A mega placement drive has been successfully
                organised at the campus of the Assam Royal Global University (RGU) today that witnessed the participation of
                64 leading companies and more than 132 industry professionals from diverse sectors.',
                        ],

                        [
                            'title' => '156 Students of RGU Awarded Scholarship for Academic Excellence',
                            'summary' => 'Planning is the pillar of your career: IGP Singh to RGU Scholarship Awardees',
                            'date' => 'Guwahati, March 16, 2026:',
                            'link' => '/156-students-of-rgu-awarded-scholarship-for-academic-excellence',
                            'image' => 'mobile-assets/media-corner/news83/173262.jpeg',
                            'content' =>
                                'Reinforcing its commitment to nurturing academic excellence and recognising meritorious students, The Assam Royal Global University (RGU) organised a Monthly Scholarship Award Ceremony ...',
                        ],

                        [
                            'title' => 'Padma Bhushan & creator of Mohan Veena mesmerises audience at RGU SMVA',
                            'summary' => '4-day-long SPIC MACAY Virasat Anubhav Series concludes at RGU',
                            'date' => 'Guwahati, March 14, 2026:',
                            'link' => '/padma-bhushan-and-creator-of-mohan-veena-mesmerises-audience-at-rgu-smva',
                            'image' => 'mobile-assets/media-corner/news82/163262.jpeg',
                            'content' =>
                                'The Assam Royal Global University (RGU) successfully hosted the SPIC MACAY Virasat Anubhav (SMVA) Series 2026, a four-day cultural immersion programme from March 10 to 13...',
                        ],

                        [
                            'title' => 'Guwahati emerging as a key centre linking cities across Southeast Asia: Secretary, Act East Policy Affairs
                Department',
                            'summary' => 'RGU holds Youth Interaction on Act East Policy and Assam’s Emerging Role',
                            'date' => 'Guwahati, March 10, 2026:',
                            'link' =>
                                '/guwahati-emerging-as-a-key-centre-linking-cities-across-southeast-asia-secretary-act-east-policy-affairs-department',
                            'image' => 'mobile-assets/media-corner/news82/113261.jpeg',
                            'content' => 'The Assam Royal Global University (RGU) has held a
                Quiz and a Debate Competition on “Youth Interaction on Act East Policy and Assam’s Emerging Role” here
                today...',
                        ],
                        [
                            'title' => 'Rhythm of the Looms: RGU hosts mega Fashion, Handloom & Textiles Conclave celebrating women artisans and
                designers of NE',
                            'summary' => '',
                            'date' => 'Guwahati, March 6, 2026:',
                            'link' =>
                                '/rhythm-of-the-looms-rgu-hosts-mega-fashion-handloom-textiles-conclave-celebrating-women-artisans-and-designers-of-ne',
                            'image' => 'mobile-assets/media-corner/news82/93261.jpeg',
                            'content' =>
                                'The Royal School of Fashion Design & Technology of The Assam Royal Global University (RGU) has organised “Rhythm of the Looms” –a Fashion Design, Handloom & Textiles Conclave here today celebrating the remarkable contributions of women across Northeast India. The Conclave was graced by Hara Kanta Baro...',
                        ],
                        [
                            'title' =>
                                'Nature Index 2025 Ranking: Royal Global University placed among the top 100 institutions in India',
                            'summary' =>
                                'RGU only private university from the seven-sister states of NE to achieve this Rank for 2025',
                            'date' => 'Guwahati, February 27, 2026:',
                            'link' =>
                                '/nature-index-2025-ranking-royal-global-university-placed-among-the-top-100-institutions-in-india',
                            'image' => 'mobile-assets/media-corner/news82/2326.jpeg',
                            'content' => 'The Department of Physics at The Assam Royal
                Global University (RGU) has been ranked at an unprecedented 53rd position in Physical Sciences by the
                prestigious Nature Index-2025...',
                        ],
                        [
                            'title' =>
                                'RGU gave me confidence: APSC Topper Nihar Deka tells students during interaction',
                            'summary' =>
                                'APSC topper Nihar Deka addresses aspiring students at his alma mater Royal Global University',
                            'date' => 'Guwahati, February 26, 2026:',
                            'link' =>
                                '/rgu-gave-me-confidence-apsc-topper-nihar-deka-tells-students-during-interaction',
                            'image' => 'mobile-assets/media-corner/news80/1001.jpeg',
                            'content' =>
                                'Have the courage to pursue your goals even after failure. RGU gave me the confidence, the sense of discipline and consistency to believe on...',
                        ],
                        [
                            'title' =>
                                'BHUPEN HAZARIKA: Twenty Songs and Seven Portraits - released at Royal Global University',
                            'summary' => 'RGU Honours Dr Bhupen Hazarika with Book Release and Documentary Screening',
                            'date' => 'Guwahati, February 25, 2026:',
                            'link' =>
                                '/bhupen-hazarika-twenty-songs-and-seven-portraits-released-at-royal-global-university',
                            'image' => 'mobile-assets/media-corner/news82/102.jpeg',
                            'content' => 'Celebrating the life, legacy, and timeless
                creativity of the Bard of the Brahmaputra, Dr Bhupen Hazarika Centre for Creativity at The Assam Royal
                Global University (RGU)...',
                        ],
                        [
                            'title' =>
                                'Former ISRO Chief AS Kiran Kumar addresses Public Talk at Royal Global University',
                            'summary' => 'Gagannauts to visit Space by 2030, Land on Moon by 2040: Ex-ISRO Chairman Dr. Kiran Kumar speaks on “Vision
                for Indian Space Saga” at RGU',
                            'date' => 'Guwahati, February 24, 2026:',
                            'link' =>
                                '/former-isro-chief-as-kiran-kumar-addresses-public-talk-at-royal-global-university',
                            'image' => 'mobile-assets/media-corner/101.jpeg',
                            'content' =>
                                'The Department of Physics, The Assam Royal Global University (RGU), today organized an inspiring Public Talk...',
                        ],
                        [
                            'title' => 'Creative Talk Series launched at RGU: Prof Choudhury addresses college students on the Wonders of the
                Quantum World',
                            'summary' => '',
                            'date' => 'Guwahati, February 20, 2026:',
                            'link' =>
                                '/creative-talk-series-launched-at-rgu-prof-choudhury-addresses-college-students-on-the-wonders-of-the-quantum-world',
                            'image' => 'mobile-assets/media-corner/amarjyoti.jpeg',
                            'content' =>
                                'The Department of Physics at The Assam Royal Global University (RGU) has taken a significant initiative to launch a Creative Talk Series featuring Prof. Amarjyoti Choudhury, Chair, Dr Bhupen Hazarika Centre for Creativity, as the distinguished orator. Today, the first talk of the series has been delivered on “The Wonders of the Quantum World”',
                        ],
                        [
                            'title' => 'RGU alumnus secures Rank 1 in APSC CCE 2024, thanks alma mater',
                            'summary' => '',
                            'date' => 'Guwahati, February 18, 2026:',
                            'link' => '/rgu-alumnus-secures-rank-1-in-apsc-cce-2024-thanks-alma-mater',
                            'image' => 'mobile-assets/media-corner/news82/nihar.jpeg',
                            'content' =>
                                'Nihar Ranjan Deka, who secured Rank 1 in the Assam Public Service Commission Combined Competitive Examination (APSC CCE) 2024, has expressed heartfelt gratitude to his alma mater, The Assam Royal Global University (RGU), for shaping his academic journey and overall personality.',
                        ],
                        [
                            'title' =>
                                'Royal Global University joins hands with Indian Army to empower wards of heroes',
                            'summary' =>
                                'Honouring sacrifice through education: RGU signs MoU with Indian Army at New Delhi',
                            'date' => 'Guwahati, February 14, 2026:',
                            'link' =>
                                '/royal-global-university-joins-hands-with-indian-army-to-empower-wards-of-heroes',
                            'image' => 'mobile-assets/media-corner/news82/16.jpeg',
                            'content' =>
                                'In a significant step towards strengthening its commitment to nation-building through education, The Assam Royal Global University RGU) has signed a Memorandum of Understanding (MoU) with the Indian Army...',
                        ],
                        [
                            'title' =>
                                'RGU Launches UNI News Agency Service: First Time in the North East done by a University',
                            'summary' => '',
                            'date' => 'Guwahati, February 11, 2026:',
                            'link' =>
                                '/rgu-launches-uni-news-agency-service-first-time-in-the-north-east-done-by-a-university',
                            'image' => 'mobile-assets/media-corner/news82/111.jpeg',
                            'content' =>
                                'It’s a first of its kind news agency service undertaken by a university from the Northeastern part of India. The Royal School of Communication and Media, The Assam Royal Global University (RGU) today launched the UNI News Agency Service—the first such agency service of its kind in any university of the North East.',
                        ],
                        [
                            'title' => 'Chancellor’s Appreciation & Felicitation Ceremony Celebrates Excellence at RGU',
                            'summary' => '',
                            'date' => 'Guwahati, February 4, 2026:',
                            'link' => 'chancellors-appreciation-felicitation-ceremony-celebrates-excellence-at-rgu',
                            'image' => 'mobile-assets/media-corner/news82/pro/1.jpeg',
                            'content' =>
                                'The Assam Royal Global University (RGU) organised the “Chancellor’s Appreciation & Felicitation Ceremony” yesterday, celebrating outstanding achievements of students and faculty members who have brought laurels to the University through excellence in academics, research, innovation, sports and national service.',
                        ],
                        [
                            'title' =>
                                'Delhi University team wins 38th BCI National All India Inter-University Moot Court Competition hosted by RGU',
                            'summary' => 'BCI Chairman M K Mishra lauds Royal Global University for hosting BCI All India
                Moot Court Competition 2026',
                            'date' => 'Guwahati, January 31, 2026:',
                            'link' =>
                                'delhi-university-team-wins-38th-bci-national-all-india-inter-university-moot-court-competition-hosted-by-rgu',
                            'image' => 'mobile-assets/media-corner/news82/feb/1.jpeg',
                            'content' =>
                                'One of the most prestigious moot court competitions in the country—the 38th Bar Council of India (BCI)...',
                        ],
                        [
                            'title' =>
                                '38th BCI National All India Inter University Moot Court Competition begins at RGU',
                            'summary' => '',
                            'date' => 'Guwahati, January 30, 2026:',
                            'link' =>
                                '38th-bci-national-all-india-inter-university-moot-court-competition-begins-at-rgu',
                            'image' => 'mobile-assets/media-corner/news82/new/1.jpeg',
                            'content' =>
                                'The 38th Bar Council of India National All India Moot Court Competition begins today at The Assam Royal Global University (RGU) with much enthusiasm as 64 teams from across the country are here to compete for this most prestigious legal event. The two-day-long competition is being organised under the aegis of the Bar Council of India and the Bar Council of India Trust-Pearl First.',
                        ],
                        [
                            'title' => '40 Northeast Janjati Communities Congregate at RGU for Janjati Sammelan',
                            'summary' => '',
                            'date' => 'Guwahati, January 30, 2026:',
                            'link' => '40-northeast-janjati-communities-congregate-at-rgu-for-janjati-sammelan',
                            'image' => 'mobile-assets/media-corner/news82/ap.jpeg',
                            'content' => 'The rich cultural mosaic of Northeast India came
                alive at The Assam Royal Global University (RGU) today as over 400 participants representing more than 40
                Janjati communities from all eight northeastern states gathered for the “Janjati Sammelan.” The Janjati
                Sammelan has been organised on the occasion of the Foundation Day of the Vivekananda Kendra Institute of
                Culture (VKIC), Guwahati.',
                        ],
                        [
                            'title' =>
                                'Biodiversity of the North East carries future for Bioeconomy: Dr. Srinivas, Director INSERM, Paris speaks at Royal Global University',
                            'summary' =>
                                'RGU holds International Conference on Transforming Northeast India from Biodiversity Hotspot to Biomanufacturing Hotspot',
                            'date' => 'Guwahati, January 29, 2026:',
                            'link' =>
                                'biodiversity-of-the-north-east-carries-future-for-bioeconomy-dr-srinivas-director-inserm-paris-speaks-at-royal-global-university',
                            'image' => 'mobile-assets/media-corner/news82/bio1.jpeg',
                            'content' =>
                                'The immense biodiversity of Northeast India holds strong potential to drive the region’s bioeconomy through the growth of biomanufacturing...',
                        ],
                        [
                            'title' =>
                                'RGU to host 38th BCI National All India Inter-University Moot Court Competition',
                            'summary' =>
                                'The prestigious BCI event is being held for the first time in Northeast India',
                            'date' => 'Guwahati, January 27, 2026:',
                            'link' => 'rgu-to-host-38th-bci-national-all-india-inter-university-moot-court-competition',
                            'image' => 'mobile-assets/media-corner/news82/rgu.jpeg',
                            'content' =>
                                'One of the most prestigious and competitive moot court events in the country, the 38th Bar Council of India (BCI) National All India Inter-University Moot Court Competition 2026 is being held for the first time in the North East India and this will be hosted by RGU from 29th to 31st January 2026...',
                        ],
                        [
                            'title' => '77th Republic Day celebrated by Royal Global University',
                            'summary' =>
                                'Universities must promote and protect Constitutional values: RGU VC on Republic Day',
                            'date' => 'Guwahati, January 26, 2026:',
                            'link' => '77th-republic-day-celebrated-by-royal-global-university',
                            'image' => 'mobile-assets/media-corner/news82/rep.jpeg',
                            'content' =>
                                'As the nation commemorates its 77th Republic Day, signifying the day India’s Constitution was enacted, The Assam Royal Global University (RGU) joined in the celebration today, witnessing active participation from students, faculty, and administrative staff.',
                        ],
                        [
                            'title' => 'Silpi Diwas Celebrated by Dr Bhupen Hazarika Centre for Creativity at RGU',
                            'summary' => '',
                            'date' => 'Guwahati, January 20, 2026:',
                            'link' => 'silpi-diwas-celebrated-by-dr-bhupen-hazarika-centre-for-creativity-at-rgu',
                            'image' => 'mobile-assets/media-corner/news82/1.jpeg',
                            'content' => 'The Dr Bhupen Hazarika Centre for Creativity at
                The Assam Royal Global University (RGU) today celebrated Silpi Diwas with great enthusiasm through a special
                programme titled “Tore More Alokore Jatra”, commemorating the legacy of Rupkonwar Jyotiprasad Agarwala. The
                event was held at the Jyoti Mancha auditorium on the occasion of Agarwala’s death anniversary on January 17.',
                        ],
                        [
                            'title' => 'Pre Magh Bihu and Uruka Celebrated at Royal Global University',
                            'summary' => '',
                            'date' => 'Guwahati, January 12, 2026:',
                            'link' => 'pre-magh-bihu-and-uruka-celebrated-at-royal-global-university',
                            'image' => 'mobile-assets/media-corner/news81/1.jpeg',
                            'content' =>
                                'Royal Global University (RGU) celebrated Pre Magh Bihu and Uruka with great enthusiasm and traditional fervour at its campus today, reflecting the warmth, unity and cultural richness of Assam’s harvest festival.',
                        ],
                        [
                            'title' =>
                                'North East Zone Inter-University Football (Men) Tournament 2025–26 Concludes at RGU',
                            'summary' => '',
                            'date' => 'Guwahati, January 12, 2026:',
                            'link' =>
                                'north-east-zone-inter-university-football-men-tournament-2025-26-concludes-at-rgu',
                            'image' => 'mobile-assets/media-corner/news80/121.jpeg',
                            'content' => 'The North East Zone Inter-University Football
                (Men)
Tournament 2025–26, organised by The Assam Royal Global University (RGU) under the aegis of the
                Association of Indian Universities (AIU), concluded successfully after a week of high-intensity matches
                marked by grit, teamwork, and an unwavering passion for the game.',
                        ],
                        [
                            'title' =>
                                'RGU Faculty Lieutenant Dr Sudha becomes 1st from NE to clinch Gold at OTA Gwalior',
                            'summary' => '',
                            'date' => 'Guwahati, January 10, 2026:',
                            'link' =>
                                'rgu-faculty-lieutenant-dr-sudha-becomes-1st-from-ne-to-clinch-gold-at-ota-gwalior',
                            'image' => 'mobile-assets/media-corner/news80/911.jpeg',
                            'content' =>
                                'Lt. Dr. KM Sudha, Assistant Professor in the Department of History and Associate NCC Officer (ANO) of NCC, Royal Global University under the 30 Assam Battalion NCC, has become the first person from the northeastern region to secure a Gold Madel at the prestigious event held at Officer Training Academy (OTA), Gwalior on 19th December 2025. The annual NCC event is being held for the past several decades..',
                        ],
                        [
                            'title' => 'National Conference on Frontiers in Modern Physics begins at RGU',
                            'summary' => '',
                            'date' => 'Guwahati, January 8, 2026:',
                            'link' => 'national-conference-on-frontiers-in-modern-physics-begins-at-rgu',
                            'image' => 'mobile-assets/media-corner/news80/81.jpeg',
                            'content' =>
                                'The Department of Physics, The Assam Royal Global University (RGU), Guwahati, inaugurated the National Conference on Frontiers in Modern Physics, Astrophysics and Cosmology (NCMPAC-2026) today. The three-day national conference, scheduled from 8th to 10th January 2026, is sponsored by the Anusandhan National Research Foundation (ANRF), Government of India.',
                        ],
                        [
                            'title' => 'ICSSR-Sponsored National Conference SAMUNNATI 2026 held at RGU',
                            'summary' => '',
                            'date' => 'Guwahati, January 7, 2026:',
                            'link' => 'icssr-sponsored-national-conference-samunnati-2026-held-at-rgu',
                            'image' => 'mobile-assets/media-corner/news80/91.jpeg',
                            'content' =>
                                'The Royal School of Commerce, The Assam Royal Global University (RGU), successfully organised an ICSSR Sponsored National Conference titled SAMUNNATI 2026 – “Accelerating SDG Impact Through Collaboration and Innovation in the Vision of Viksit Bharat @2047” on Wednesday. The conference was sponsored by the Indian Council of Social Science Research (ICSSR), New Delhi...',
                        ],
                        [
                            'title' =>
                                'AIU NE Zone Inter-University Football Tournament Kicked Off at Royal Global University',
                            'summary' => '',
                            'date' => 'Guwahati, January 5, 2026:',
                            'link' =>
                                'aiu-ne-zone-inter-university-football-tournament-kicked-off-at-royal-global-university',
                            'image' => 'mobile-assets/media-corner/news80/1.jpeg',
                            'content' =>
                                'The AIU Northeast Zone Inter-University Football (Men) Tournament 2025–2026 has been inaugurated today at The Assam Royal Global University (RGU), marking the beginning of one of the most prestigious inter-university sporting events in the region.',
                        ],
                        [
                            'title' => '38th BCI Inter-University Moot Court Competition from 29th Jan at RGU',
                            'summary' => '',
                            'date' => 'Guwahati, January 3, 2026:',
                            'link' =>
                                'royal-global-university-to-host-aiu-ne-zone-inter-university-football-tournament-2025-26',
                            'image' => 'mobile-assets/ads/court.jpeg',
                            'content' =>
                                'The Assam Royal Global University (RGU) will host the 38th Bar Council of India National Inter-University Moot Court Competition, 2026, one of the most prestigious moot court events in the country.',
                        ],
                        [
                            'title' =>
                                'Royal Global University to host AIU NE Zone Inter-University Football Tournament 2025–26',
                            'summary' => '',
                            'date' => 'Guwahati, December 23, 2025:',
                            'link' =>
                                'royal-global-university-to-host-aiu-ne-zone-inter-university-football-tournament-2025-26',
                            'image' => '/mobile-assets/media-corner/news78/242.jpeg',
                            'content' =>
                                'The Assam Royal Global University (RGU) is set to host the Northeast Zone Inter University Football (Men) Tournament 2025–2026 organised under the aegis of the Association of Indian Universities (AIU). The tournament will be held from January 5 to January 11, 2026, at the RGU campus.',
                        ],
                        [
                            'title' => 'Life-Size Statue of Zubeen Garg Unveiled at Royal Global University',
                            'summary' => '',
                            'date' => 'Guwahati, December 17, 2025:',
                            'link' => 'life-size-statue-of-zubeen-garg-unveiled-at-royal-global-university',
                            'image' => '/mobile-assets/media-corner/news78/11.jpeg',
                            'content' =>
                                'In a moving tribute to Assam’s beloved cultural icon Zubeen Garg, a life-size statue of the legendary musician has been unveiled today at the campus of The Assam Royal Global University (RGU).',
                        ],
                        [
                            'title' => 'Prof. Mihir Kanti Chaudhuri Memorial Oration held at RGU',
                            'summary' => '',
                            'date' => 'Guwahati, December 16, 2025:',
                            'link' => 'prof-mihir-kanti-chaudhuri-memorial-oration-held-at-rgu',
                            'image' => '/mobile-assets/media-corner/news78/1.jpeg',
                            'content' =>
                                'The first Prof. Mihir Kanti Chaudhuri Memorial Oration was held at The Assam Royal Global University (RGU) today in remembrance of the eminent scientist and academician who guided RGU as its Chief Advisor and passed away on December 13, 2024.',
                        ],
                        [
                            'title' =>
                                'EHNF 2025: Global sustainability leaders, corporates and youth converge at Royal Global University',
                            'summary' => '',
                            'date' => 'Guwahati, December 10, 2025:',
                            'link' =>
                                'ehnf-2025-global-sustainability-leaders-corporates-and-youth-converge-at-royal-global-university',
                            'image' => '/mobile-assets/media-corner/news76/3.jpeg',
                            'content' =>
                                'Diplomats, entrepreneurs, researchers, students, investors and policymakers from India and abroad gathered at The Assam Royal Global University (RGU) today for the opening of the 13th Eastern Himalayan Naturenomics™ Forum (EHNF) 2025, with a collective call to place the Eastern Himalaya at the centre...',
                        ],
                        [
                            'title' => 'National Conference on Frontiers in Modern Physics',
                            'summary' => '',
                            'date' => 'Guwahati, December 3, 2025:',
                            'link' => 'national-conference-on-frontiers-in-modern-physics',
                            'image' => '/mobile-assets/rgu-blog/blog2.jpeg',
                            'content' => 'The Department of Physics at The Assam Royal
                Global University (RGU) is organizing a National Conference on Frontiers in Modern Physics, Astrophysics and
                Cosmology from 8th to 10th January 2026.',
                        ],
                        [
                            'title' =>
                                'Prof. Dhrubajyoti Borah Appointed Advisor to the Chancellor and Author-in-Residence at RGU',
                            'summary' => '',
                            'date' => 'Guwahati, November 28, 2025:',
                            'link' =>
                                'prof-dhrubajyoti-borah-appointed-advisor-to-the-chancellor-and-author-in-residence-at-rgu',
                            'image' => '/mobile-assets/media-corner/news75/1d1.jpg',
                            'content' =>
                                'Distinguished medical professional, educator, administrator, and celebrated intellectual Prof. Dhrubajyoti Borah, former Vice Chancellor of Srimanta Sankaradeva University of Health Sciences, joined The Assam Royal Global University (RGU) today as Advisor to the Chancellor and Author-in-Residence.',
                        ],
                        [
                            'title' => 'Lachit Divas observed by Mahabahu Club under the aegis of IKS Cell at RGU',
                            'summary' => '',
                            'date' => 'Guwahati, November 27, 2025:',
                            'link' => 'lachit-divas-observed-by-mahabahu-club-under-the-aegis-of-iks-cell-at-rgu',
                            'image' => '/mobile-assets/media-corner/news75/1.jpeg',
                            'content' =>
                                'The Mahabahu Club in collaboration with the Indian Knowledge Systems (IKS) Cell, The Assam Royal Global University successfully organized an enriching Lachit Divas Commemoration Programme to honour the indomitable courage and leadership of Bir Lachit Borphukan, the legendary Ahom commander who led Assam to victory in the historic Battle of Saraighat.',
                        ],
                        [
                            'title' => 'Cyber Security Awareness Workshop held at RGU',
                            'summary' => '',
                            'date' => 'Guwahati, November 26, 2025:',
                            'link' => 'cyber-security-awareness-workshop-held-at-rgu',
                            'image' => '/mobile-assets/media-corner/news74/3.jpeg',
                            'content' =>
                                'A Cyber Security Awareness Workshop was recently held at The Assam Royal Global University which was conducted by Dr. Robin Kumar Singh, IPS, Director of the Directorate of Forensic Science, Assam. ”',
                        ],
                        [
                            'title' =>
                                'Chief Justice Ashutosh Kumar unveils Dr Ambedkar’s bust at Royal Global University',
                            'summary' =>
                                'Draw Inspiration from Dr. Ambedkar’s Vision: Chief Justice Ashutosh Kumar to Students at RGU',
                            'date' => 'Guwahati, November 24, 2025:',
                            'link' =>
                                'chief-justice-ashutosh-kumar-unveils-dr-ambedkar-bust-at-royal-global-university',
                            'image' => '/mobile-assets/media-corner/news65/1.jpeg',
                            'content' =>
                                'In a momentous ceremony held today at The Assam Royal Global University (RGU), Hon’ble Justice Mr. Ashutosh Kumar, Chief Justice of the Gauhati High Court...”',
                        ],
                        [
                            'title' => 'Central Tibetan Administration President Delivers Tibet Awareness Talk at RGU',
                            'summary' =>
                                'Tibet Movement Needs China Back at the Negotiating Table: Sikyong Penpa Tsering',
                            'date' => 'Guwahati, November 21, 2025:',
                            'link' => 'central-tibetan-administration-president-delivers-tibet-awareness-talk-at-rgu',
                            'image' => '/mobile-assets/media-corner/news64/241.jpeg',
                            'content' =>
                                'A special session on “Tibet Awareness” featuring Sikyong Penpa Tsering, President of the Central Tibetan Administration (CTA), was held today at The Assam Royal Global University (RGU) under the theme “Security and Environment.”',
                        ],
                        [
                            'title' => 'MBSI Senior Scientist Award 2025 Goes to Prof Amlan Das of RGU',
                            'summary' => '',
                            'date' => 'Guwahati, November 20, 2025:',
                            'link' => 'mbsi-senior-scientist-award-2025-goes-to-prof-amlan-das-of-rgu',
                            'image' => '/mobile-assets/media-corner/news64/201.jpeg',
                            'content' =>
                                'Prof. Amlan Das, a leading microbiologist and Professor from the Department of Microbiology, The Assam Royal Global University, has been honoured with the MBSI Senior Scientist Award – 2025 by the Microbiologists Society, India (MBSI). ',
                        ],
                        [
                            'title' => 'RGU Launches Book, Scholarship & Memoriam on Heartthrob’s Birth Anniversary',
                            'summary' => '“Zubeen: Twenty Songs and Seven Portraits” launched at RGU',
                            'date' => 'Guwahati, November 18, 2025:',
                            'link' => 'rgu-launches-book-scholarship-memoriam-on-heartthrob’s-birth-anniversary',
                            'image' => '/mobile-assets/media-corner/news64/2.jpeg',
                            'content' =>
                                'The Assam Royal Global University (RGU) today paid a soulful tribute to Assam’s beloved cultural icon, Zubeen Garg by launching a commemorative book titled “Zubeen: Twenty Songs and Seven Portraits”, a scholarship, and a memoriam in honour of the legendary artist.',
                        ],
                        [
                            'title' =>
                                'Sangeet Natak Akademi and Royal Global University jointly commemorate Sudhakantha & his Contributions',
                            'summary' => '',
                            'date' => 'Guwahati, November 16, 2025:',
                            'link' =>
                                'sangeet-natak-akademi-and-royal-global-university-jointly-commemorate-sudhakantha-his-contributions',
                            'image' => '/mobile-assets/media-corner/news62/691.jpg',
                            'content' =>
                                'The Department of English, The Assam Royal Global University (RGU), in collaboration with Sangeet Natak Akademi, New Delhi, organised “Reminiscing Sudhakantha: A Colloquium on His Life and Variegated Contributions” to commemorate the birth centenary of Dr Bhupen Hazarika.',
                        ],
                        [
                            'title' =>
                                'Country Needs Independent Judiciary Insulated from External Pressures: SC Judge Ujjal Bhuyan',
                            'summary' =>
                                'Supreme Court Judge Addresses RGU Law Students on Opportunities for the Next Generation',
                            'date' => 'Guwahati, November 15, 2025:',
                            'link' =>
                                'country-needs-independent-judiciary-insulated-from-external-pressures-sc-judge-ujjal-bhuyan',
                            'image' => '/mobile-assets/media-corner/news62/2.jpeg',
                            'content' =>
                                'The Assam Royal Global University (RGU) today hosted an inspiring and insightful interactive session featuring Hon’ble Mr. Justice Ujjal Bhuyan, Judge, Supreme Court...',
                        ],
                        [
                            'title' =>
                                'RGU Faculty Attempts National Record with Solo Baking Marathon of 2,041 Assorted Cookies',
                            'summary' => '',
                            'date' => 'Guwahati, November 13, 2025:',
                            'link' =>
                                'rgu-faculty-attempts-national-record-with-solo-baking-marathon-of-2041-assorted-cookies',
                            'image' => 'mobile-assets/media-corner/news61/2.jpeg',
                            'content' =>
                                'In a remarkable display of skill and determination, The Assam Royal Global University (RGU) has witnessed an extraordinary solo attempt to set a national record — the baking of 2,041 assorted millet-based cookies on a single day by one individual.',
                        ],
                        [
                            'title' =>
                                'Royal Anna Seva completes five years of service, new phase inaugurated by Chief Secretary Dr. Ravi Kota',
                            'summary' => '',
                            'date' => 'Guwahati, November 12, 2025:',
                            'link' =>
                                'royal-anna-seva-completes-five-years-of-service-new-phase-inaugurated-by-chief-secretary-dr-ravi-kota',
                            'image' => 'mobile-assets/media-corner/news60/2.jpeg',
                            'content' =>
                                'The Assam Royal Global University (RGU) today celebrated the completion of five impactful years of its flagship community service initiative --Royal Anna Seva — a noble outreach programme envisioned by Dr. A.K. Pansari, Chancellor of RGU, under the aegis of the Gyan Sagar Foundation.',
                        ],
                        [
                            'title' =>
                                'Create a Forest in Every District in Memory of Zubeen Garg: Forest Man of India Payeng tells at RGU Botany Fest',
                            'summary' => '',
                            'date' => 'Guwahati, November 10, 2025:',
                            'link' =>
                                'create-a-forest-in-every-district-in-memory-of-zubeen-garg-forest-man-of-india-payeng-tells-at-rgu-botany-fest',
                            'image' => '/mobile-assets/media-corner/news59/41.jpg',
                            'content' =>
                                'The Forest Man of India, Padma Shri awardee Shri Jadav Payeng, has made a heartfelt appeal to create a forest in every district of Assam in memory of the late legendary artist Zubeen Garg, who was known for his love and compassion for nature, animals, and humanity.',
                        ],
                        [
                            'title' => '1st International Conference on Smart Systems & Social Management held at RGU',
                            'summary' =>
                                'RGU holds international conference in Collaboration with Springer Nature & GRF',
                            'date' => 'Guwahati, November 8, 2025:',
                            'link' =>
                                'curtain-raiser-workshops-of-assam-physiocon-2025-held-at-royal-global-university',
                            'image' => '/mobile-assets/media-corner/news59/32.jpeg',
                            'content' =>
                                'A three-day long international conference on “Smart Systems and Social Management” was held successfully at RGU ...',
                        ],
                        [
                            'title' =>
                                'Curtain-raiser Workshops of Assam Physiocon 2025 held at Royal Global University',
                            'summary' =>
                                'Physiotherapist from AIIMS New Delhi presents evidence-based methodologies at RGU',
                            'date' => 'Guwahati, November 7, 2025:',
                            'link' =>
                                'curtain-raiser-workshops-of-assam-physiocon-2025-held-at-royal-global-university',
                            'image' => '/mobile-assets/media-corner/news59/22.jpeg',
                            'content' =>
                                'The Department of Physiotherapy, Royal School of Medical and Allied Sciences (RSMAS), under The Assam Royal Global University (RGU), successfully hosted ...',
                        ],
                        [
                            'title' => 'RGU Remembers Xudhakantha with a Musical Tribute and Oration Series',
                            'summary' => '',
                            'date' => 'Guwahati, November 5, 2025:',
                            'link' => 'rgu-remembers-xudhakantha-with-a-musical-tribute-and-oration-series',
                            'image' => '/mobile-assets/media-corner/news59/1.JPG',
                            'content' =>
                                'The Assam Royal Global University (RGU) observed the 14th death anniversary of Xudhakantha Dr. Bhupen Hazarika with soulful tributes, cultural performances, and the inauguration of the 2nd Oration Series under the Dr. Bhupen Hazarika Centre for Creativity.',
                        ],
                        [
                            'title' => 'Fifth Convocation of Royal Global University Concludes',
                            'summary' =>
                                '1967 Degrees Awarded, D.Sc. conferred on Dr. Naresh Trehan, D.Litt. on Yeshe Dorjee Thongchi & Sanjiv Goenka, LL.D. on Mahesh Agarwal',
                            'date' => 'Guwahati, October 31, 2025:',
                            'link' => 'fifth-convocation-of-royal-global-university-concludes',
                            'image' => '/mobile-assets/media-corner/news58/3.jpeg',
                            'content' =>
                                'The Fifth Convocation of The Assam Royal Global University (RGU) has been held successfully here today in the presence of a galaxy of eminent dignitaries. Altogether 1,967 graduates were awarded degrees, out of which 32 scholars were awarded Ph.D. degrees...',
                        ],
                        [
                            'title' => 'Fourth India-Bhutan Youth Summit 2025 concludes at Royal Global University',
                            'summary' =>
                                'Integrate science with religion, philosophy & sociology: VC Royal Global University',
                            'date' => 'Guwahati, October 29, 2025:',
                            'link' => 'fourth-india-bhutan-youth-summit-2025-concludes-at-royal-global-university',
                            'image' => '/mobile-assets/media-corner/news57/1.jpg',
                            'content' =>
                                'Strengthening the bonds of friendship and collaboration between India and Bhutan, the 4th India-Bhutan Youth Summit 2025 concluded successfully at The Assam Royal Global University (RGU) here on Sunday. ',
                        ],
                        [
                            'title' => 'Royal Global University to Host 5th Convocation Ceremony on October 31',
                            'summary' => '',
                            'date' => 'Guwahati, October 28, 2025:',
                            'link' => 'royal-global-university-to-host-5th-convocation-ceremony-on-october-31',
                            'image' => '/mobile-assets/media-corner/news56/12.jpeg',
                            'content' =>
                                'The Assam Royal Global University (RGU) is set to celebrate a major milestone in its journey of academic excellence as it hosts its 5th Convocation Ceremony on 31st October 2025. The prestigious event will be presided over by Sri Lakshman Prasad Acharya, Hon’ble Governor of Assam and the Visitor of RGU...',
                        ],
                        [
                            'title' => 'ISRO Awards Grant to RGU Faculty to Design High-Sensitivity Optical Sensors',
                            'summary' => 'Paving way to Future Interplanetary and Deep-Space Missions',
                            'date' => 'Guwahati, October 25, 2025:',
                            'link' => 'isro-awards-grant-to-rgu-faculty-to-design-high-sensitivity-optical-sensors',
                            'image' => '/mobile-assets/media-corner/news56/3.jpeg',
                            'content' =>
                                'Dr. Nitu Borgohain, Assistant Professor in the Department of Physics, Royal School of Applied and Pure Sciences, The Assam Royal Global University (RGU), has been awarded a prestigious ISRO research grant of ₹18.24 lakhs through RAC-S@GU...',
                        ],
                        [
                            'title' =>
                                'Application of AI will Finally Determine the Future of Life: Dr. Harsha Bhattacharjee',
                            'summary' => '4-Day National Optometry Workshop Concludes at Royal Global University',
                            'date' => 'Guwahati, October 17, 2025:',
                            'link' =>
                                'application-of-ai-will-finally-determine-the-future-of-life-dr-harsha-bhattacharjee',
                            'image' => '/mobile-assets/media-corner/news55/1.jpeg',
                            'content' => 'The Department of Optometry under the Royal School of Allied Health Sciences at The Assam Royal Global University (RGU) successfully concluded a four-day National Workshop on “Advancing Optometry Specialties: Bridging Academia, Clinics, and Industry”...
',
                        ],
                        [
                            'title' =>
                                'The Invisible Threat: RGU Scientists Decode how Microplastics may Trigger Cancer',
                            'summary' => '',
                            'date' => 'Guwahati, October 15, 2025:',
                            'link' => 'the-invisible-threat-rgu-scientists-decode-how-microplastics-may-trigger-cancer',
                            'image' => '/mobile-assets/media-corner/news54/collage.png',
                            'content' =>
                                'Two scientists from The Assam Royal Global University (RGU) are in a team of 10 scientists from India and the USA who have found how microplastics may act as a cause of cancer.',
                        ],
                        [
                            'title' =>
                                'Dr. A. K. Pansari Conferred with EW Extraordinary Achievement in Education Leadership Award',
                            'summary' => '',
                            'date' => 'Guwahati, October 14, 2025:',
                            'link' =>
                                'dr-a-k-pansari-conferred-with-ew-extraordinary-achievement-in-education-leadership-award',
                            'image' => 'mobile-assets/media-corner/news54/3.jpg',
                            'content' =>
                                'In a remarkable recognition of his sustained contributions to education, social welfare, and cultural harmony in Northeast India, Dr. A. K. Pansari, Chancellor of The Assam Royal Global University (RGU) and Chairman of Royal Global School, Guwahati, has been conferred the EducationWorld Extraordinary Achievement in Education Leadership Award 2025–26. ',
                        ],
                        [
                            'title' =>
                                'Royal Global University Observes “Green Day” with a Mission of Service and Sustainability',
                            'summary' => 'Plantation and Wheelchair Distribution Mark Chancellor’s Birthday at RGU',
                            'date' => 'Guwahati, October 10, 2025:',
                            'link' =>
                                'royal-global-university-observes-green-day-with-a-mission-of-service-and-sustainability',
                            'image' => 'mobile-assets/media-corner/news54/1.jpg',
                            'content' =>
                                'Setting a unique example of service, compassion, and environmental responsibility, the 62nd birthday of Dr. Ashok Kumar Pansari, Chancellor of The Assam Royal Global University (RGU) has been celebrated today in a way that reflects deep social commitment...',
                        ],
                        [
                            'title' =>
                                'Innovators and Changemakers Inspire at TEDx Royal Global University Musical Tribute to Zubeen Garg by Pianist Nise Meruno',
                            'summary' => '',
                            'date' => 'Guwahati, September 8, 2025:',
                            'link' =>
                                'innovators-and-changemakers-inspire-at-tedx-royal-global-university-musical-tribute-to-zubeen-garg-by-pianist-nise-meruno',
                            'image' => 'mobile-assets/media-corner/tredx.JPG',
                            'content' =>
                                'The Assam Royal Global University (RGU) hosted a remarkable edition of TEDxRoyalGlobalUniversity last evening, where creativity, authenticity, and transformative thought converged under the evocative theme “Original by Nature.”',
                        ],
                        [
                            'title' =>
                                'ATAL-AICTE Sponsored Faculty Development Programme on “Seismic Vulnerability Assessment” held at Royal Global University',
                            'summary' => '',
                            'date' => 'Guwahati, September 8, 2025:',
                            'link' =>
                                'atal-aicte-sponsored-faculty-development-programme-on-seismic-vulnerability-assessment-held-at-royal-global-university',
                            'image' => 'mobile-assets/rgu-blog/blog2.jpeg',
                            'content' =>
                                'A six-day-long Faculty Development Programme (FDP) on “Seismic Vulnerability Assessment” was successfully conducted by the Department of Civil Engineering, Royal School of Engineering and Technology (RSET), The Assam Royal Global University (RGU), from 22nd to 27th September 2025 in online mode.',
                        ],
                        [
                            'title' =>
                                'RGU only Private University in NE having 3 of the World’s Top 2% Scientists Ranked by Stanford University',
                            'summary' => '',
                            'date' => 'Guwahati, September 25, 2025:',
                            'link' =>
                                'rgu-only-private-university-in-ne-having-3-of-the-world’s-top-2-percent-scientists-ranked-by-stanford-university',
                            'image' => 'mobile-assets/media-corner/news51/three.jpg',
                            'content' =>
                                'The region’s scientific community is celebrating a remarkable achievement as three faculty members of The Assam Royal Global University (RGU) have been named among the World’s Top 2% Scientists for 2025 by Stanford University, USA. The prestigious list was published recently on 19th September 2025.',
                        ],
                        [
                            'title' =>
                                'RGU to Honour Cultural Legend Zubeen Garg with Statue, Scholarships, and Book on his Works',
                            'summary' => '',
                            'date' => 'Guwahati, September 24, 2025:',
                            'link' =>
                                'rgu-to-honour-cultural-legend-zubeen-garg-with-statue-scholarships-and-book-on-his-works',
                            'image' => 'mobile-assets/updated-faculty-img/zub.webp',
                            'content' =>
                                'To immortalize the memory of cultural legend Zubeen Garg, The Assam Royal Global University (RGU) has announced a series of initiatives, including the installation of a life-size statue of the maestro, the institution of scholarships for studies on his life and works, and the publication of a book featuring English translations of his selected songs.',
                        ],
                        [
                            'title' =>
                                'Bhutan Delegation Attends 9-Day Training on Academic & Administrative Governance at Royal Global University',
                            'summary' => 'Benchmarking Key to Enhancing Higher Education Quality: Prof. Buragohain',
                            'date' => 'Guwahati, September 20, 2025:',
                            'link' =>
                                'bhutan-delegation-attends-9-day-training-on-academic-administrative-governance-at-royal-global-university',
                            'image' => 'mobile-assets/media-corner/news49/1.jpg',
                            'content' =>
                                'Benchmarking is vital for enhancing the quality and global comparability of higher education, as it fosters mobility, employability, and lifelong learning.',
                        ],
                        [
                            'title' => 'RGU NCC Cadets Shine at YAMS CATC-85 Camp',
                            'summary' => '',
                            'date' => 'Guwahati, September 18, 2025:',
                            'link' => 'rgu-ncc-cadets-shine-at-yams-catc-85-camp',
                            'image' => 'mobile-assets/media-corner/news48/1.jpg',
                            'content' =>
                                'NCC cadets of The Assam Royal Global University (RGU) have recently brought laurels to the institution by winning multiple awards at the YAMS CATC-85 camp held at the Central Training Institute, Panikhaiti. The camp, organized by the 30 Assam Battalion NCC, witnessed the participation of around 700 cadets from across the North Eastern Region (NER), with all NCC battalions of Assam taking part.',
                        ],
                        [
                            'title' => 'RGU holds AICTE-VAANI National Conference in Assamese Language',
                            'summary' => '',
                            'date' => 'Guwahati, September 16, 2025:',
                            'link' => 'rgu-holds-aicte-vaani-national-conference-in-assamese-language',
                            'image' => 'mobile-assets/media-corner/news47/2.jpg',
                            'content' =>
                                'The Assam Royal Global University (RGU) successfully hosted a two-day national conference under the AICTE-VAANI scheme from 15th to 16th September 2025, with the theme “Resilient Futures: Indian Knowledge Systems for Energy, Sustainability, and Climate Action.” Significantly, the entire conference was conducted in the Assamese language.',
                        ],
                        [
                            'title' =>
                                'Raise Children as Help Givers, Not Help Seekers: Prof. Alaka Sarma at RGU’s Leadership Conclave 2025',
                            'summary' =>
                                'Industry and academia leaders from the country deliberate at RGU on Ethics and the Evolving Workplace',
                            'date' => 'Guwahati, September 11, 2025:',
                            'link' =>
                                'raise-children-as-help-givers-not-help-seekers-prof-alaka-sarma-at-rgu’s-leadership-conclave-2025',
                            'image' => 'mobile-assets/media-corner/news46/1.jpg',
                            'content' =>
                                'Leaders from academia, industry, and startups across India converged at The Assam Royal Global University (RGU) here today for the two-day Leadership Conclave 2025...',
                        ],
                        [
                            'title' => 'Industry Stalwarts Ravi Kant & Rajesh Srivastava address session at RGU',
                            'summary' => '',
                            'date' => 'Guwahati, September 9, 2025:',
                            'link' => 'industry-stalwarts-ravi-kant-rajesh-srivastava-address-session-at-rgu',
                            'image' => 'mobile-assets/media-corner/news45/2.jpg',
                            'content' => 'The Assam Royal Global University (RGU) today hosted an impactful Management Development Program titled “Leading from
                                                                                                                                                                                                                                                                                                                                                                                                the Back to Achieve the Impossible”, featuring distinguished industry leaders Mr. Ravi Kant, Former CEO & Vice Chairman
                                                                                                                                                                                                                                                                                                                                                                                                of Tata Motors, and Mr. Rajesh Srivastava, Former President of JK Helene Curtis, Raymond Group.',
                        ],
                        [
                            'title' =>
                                'Prof. Amarjyoti Choudhury Calls to Reignite Public Enthusiasm for Bhupen Hazarika for Another Century',
                            'summary' =>
                                'Cultural Affairs Minister Inaugurates Sudhakantha Museum & Centenary Oration Series at Royal Global University',
                            'date' => 'Guwahati, September 8, 2025:',
                            'link' =>
                                'prof-amarjyoti-choudhury-calls-to-reignite-public-enthusiasm-for-bhupen-hazarika-for-another-century',
                            'image' => 'mobile-assets/media-corner/news44/2.JPG',
                            'content' =>
                                'Shri Bimal Bora, Minister of Cultural Affairs, Assam today inaugurated the “Sudhakantha Museum” at The Assam Royal Global University (RGU)...',
                        ],
                        [
                            'title' =>
                                'Regenerate Public Enthusiasm for Bhupen Hazarika for Another Century: Prof Amarjyoti Choudhury',
                            'summary' =>
                                'Cultural Affairs Minister to Inaugurate Sudhakantha Museum at Royal Global University',
                            'date' => 'Guwahati, September 6, 2025:',
                            'link' =>
                                'regenerate-public-enthusiasm-for-bhupen-hazarika-for-another-century-prof-amarjyoti-choudhury',
                            'image' => 'mobile-assets/media-corner/news43/1.jpg',
                            'content' =>
                                'To honour and celebrate the timeless legacy of the bard of Brahmaputra Dr Bhupen Hazarika and inspire the younger generation with his ideals on the august...',
                        ],
                        [
                            'title' =>
                                'India’s Legendary Physiotherapist Prof. Ali Irani takes Session at Royal Global University',
                            'summary' => '',
                            'date' => 'Guwahati, September 5, 2025:',
                            'link' =>
                                'india’s-legendary-physiotherapist-prof-ali-irani-takes-session-at-royal-global-university',
                            'image' => 'mobile-assets/media-corner/news41/1.jpg',
                            'content' =>
                                'The Assam Royal Global University today celebrated World Physiotherapy Day with an enlightening and eye-opening session by Prof. (Dr.) Ali Irani, Former Physiotherapist of the Indian Cricket Team and Head of the Department of Physiotherapy at Nanavati Max Super Speciality Hospital, Mumbai.',
                        ],
                        [
                            'title' =>
                                'Former Tata Motors CEO to talk on “Leading from the Back to Achieve the Impossible” at RGU',
                            'summary' => '',
                            'date' => 'Guwahati, September 4, 2025:',
                            'link' =>
                                'former-tata-motors-ceo-to-talk-on-leading-from-the-back-to-achieve-the-impossible-at-rgu',
                            'image' => 'mobile-assets/media-corner/news40/1.jpg',
                            'content' =>
                                'Royal Global University (RGU) is set to host Shri Ravi Kant, Former CEO & Vice Chairman of Tata Motors, on September 8, 2025, for an engaging interaction with students and faculty on Visionary Leadership.”',
                        ],
                        [
                            'title' =>
                                'National Leadership Conclave 2025 from 11th September at Royal Global University',
                            'summary' => 'RGU organises Leadership Conclave 2025 on Ethics and the Evolving Workforce',
                            'date' => 'Guwahati, September 2, 2025:',
                            'link' =>
                                'national-leadership-conclave-2025-from-11th-september-at-royal-global-university',
                            'image' => 'mobile-assets/media-corner/news39/Leadership%20Conclave%202025.jpg',
                            'content' =>
                                'The Assam Royal Global University (RGU) is set to organize the Leadership Conclave 2025 on September 11 and 12, under the theme “Ethics and the Evolving Workforce.”',
                        ],
                        [
                            'title' => 'AICTE-VAANI Grant Sanctioned to RGU for Indian Knowledge Systems Conference',
                            'summary' =>
                                'IKS Conference to be conducted in Assamese language by RGU from 15th September',
                            'date' => 'Guwahati, September 1, 2025:',
                            'link' => 'aicte-vaani-grant-sanctioned-to-rgu-for-indian-knowledge-systems-conference',
                            'image' => 'mobile-assets/rgu-blog/blog2.jpeg',
                            'content' =>
                                'The Assam Royal Global University (RGU) has been awarded the prestigious AICTE-VAANI (Vibrant Advocacy for Advancement and Nurturing of Indian Languages) Grant by the All India Council for Technical Education (AICTE) to organize a two-day...',
                        ],
                        [
                            'title' =>
                                'Supreme Court Judge unveils one of India’s largest Gavels at Royal Global University',
                            'summary' =>
                                'India needs a Comprehensive Cybercrime Law: SC Judge at Royal Global University',
                            'date' => 'Guwahati, August 30, 2025:',
                            'link' =>
                                'supreme-court-judge-unveils-one-of-india’s-largest-gavels-at-royal-global-university',
                            'image' => 'mobile-assets/media-corner/news38/head.jpg',
                            'content' =>
                                'In a historic event, one of the largest gavels in India has been unveiled today at The Assam Royal Global University (RGU) by Hon’ble Justice Mr. Sandeep Mehta, Judge of the Supreme Court of India...',
                        ],
                        [
                            'title' => 'Chinese Diplomats visit Royal Global University for Educational Collaboration',
                            'summary' => 'Ice between India-China relations melting: Chinese Diplomats',
                            'date' => 'Guwahati, August 29, 2025:',
                            'link' => 'chinese-diplomats-visit-royal-global-university-for-educational-collaboration',
                            'image' => 'mobile-assets/media-corner/news37/3.JPG',
                            'content' =>
                                'Continuing its mission to encourage students to pursue higher education and curb brain drain from Northeast India, The Assam Royal Global University (RGU) today organised the Scholarship Award Letter Distribution Ceremony for more than 500 newly admitted...',
                        ],
                        [
                            'title' => '500 Newly Admitted Students Awarded Scholarships by Royal Global University',
                            'summary' => '',
                            'date' => 'Guwahati, August 20, 2025:',
                            'link' => '500-newly-admitted-students-awarded-scholarships-by-royal-global-university',
                            'image' => 'mobile-assets/media-corner/news36/1.JPG',
                            'content' =>
                                'A delegation of Diplomats from the Embassy of the People’s Republic of China in India visited The Assam Royal Global University (RGU) yesterday as part of the ongoing Diplomats on Campus programme, which was launched in 2022 to foster global engagement and cross-cultural understanding.',
                        ],
                        [
                            'title' => 'Royal Global University Celebrates 79th Independence-Day',
                            'summary' =>
                                'Technological Sovereignty of India must be celebrated along with the Political Sovereignty: RGU Vice Chancellor',
                            'date' => 'Guwahati, August 16, 2025:',
                            'link' => 'royal-global-university-celebrates-79th-independence-day',
                            'image' => 'mobile-assets/media-corner/news35/1.jpg',
                            'content' =>
                                'Entire campus of The Assam Royal Global University (RGU) bloomed with the tri-colour and the spirit of all grew high with patriotic speeches, music and dance celebrating the 79th Independence Day of the country in a grand and exemplary manner.',
                        ],
                        [
                            'title' =>
                                'Apply Critical Thinking and Creativity for a Successful Living: IITG Director Prof. Jalihal to students of RGU',
                            'summary' =>
                                'IIT Guwahati Director Prof. D. Jalihal Address Students at Royal Global University',
                            'date' => 'Guwahati, August 14, 2025:',
                            'link' =>
                                'apply-critical-thinking-and-creativity-for-a-successful-living-iitg-director-prof-jalihal-to-students-of-rgu',
                            'image' => 'mobile-assets/media-corner/news34/1.JPG',
                            'content' =>
                                '“If we are confident to face the real world and understand each other as fellow human beings, then our education has been purposeful. We need Communication, Collaboration, Critical Thinking, and Creativity to make a successful living.”',
                        ],
                        [
                            'title' =>
                                'SYNTHESIS-2025: Innovative Creations Showcased by RGU Fashion Design & Technology Graduates',
                            'summary' => '',
                            'date' => 'Guwahati, August 12, 2025:',
                            'link' =>
                                'synthesis-2025-innovative-creations-showcased-by-rgu-fashion-design-and-technology-graduates',
                            'image' => 'mobile-assets/media-corner/news33/1.jpg',
                            'content' =>
                                'The Royal School of Fashion Design and Technology at the Assam Royal Global University (RGU) today presented SYNTHESIS-2025, a celebration of creativity, innovation, and the inspiring design journey of its graduating students from the batch of 2021–2025.',
                        ],
                        [
                            'title' => 'Royal Global University to Confer Honorary D.Sc. Degree upon Dr. Trehan',
                            'summary' => '',
                            'date' => 'Guwahati, August 09, 2025:',
                            'link' => 'royal-global-university-to-confer-honorary-dsc-degree-upon-dr-trehan',
                            'image' => 'mobile-assets/media-corner/news32/1.jpg',
                            'content' =>
                                'The Assam Royal Global University (RGU) will confer the Honorary Doctor of Science Degree (D.Sc.) Honoris Causa upon Dr. Naresh Trehan, a world-renowned cardiovascular and cardiothoracic surgeon and Chairman & Managing Director of Medanta – The Medicity, in recognition of his extraordinary contributions to medicine and healthcare...',
                        ],
                        [
                            'title' =>
                                'RGU Students Gain Learning Exposure at INTI International University, Malaysia RGU Student Immersion Programme',
                            'summary' => '',
                            'date' => 'Guwahati, August 08, 2025:',
                            'link' => 'rgu-students-gain-learning-exposure-at-inti-international-university',
                            'image' => 'mobile-assets/media-corner/news31/1.jpg',
                            'content' =>
                                'A group of enthusiastic students from the Commerce Department of The Assam Royal Global University (RGU) recently participated in an enriching Student Immersion Programme at INTI International University, Malaysia, held from 28th July to 3rd August 2025...',
                        ],
                        [
                            'title' => 'RGU Student Awarded Funding Grant by CERN, Geneva',
                            'summary' => '',
                            'date' => 'Guwahati, August 06, 2025:',
                            'link' => 'rgu-student-awarded-funding-grant-by-cern-geneva',
                            'image' => 'mobile-assets/media-corner/news30/Zahid Mamud.jpg',
                            'content' => 'Zahid Mamud, an MSc Physics student at The Assam Royal Global University (RGU), has been awarded a prestigious funding
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                grant by CERN—the European Organization for Nuclear Research, one of the world’s leading centres for scientific
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                research..',
                        ],
                        [
                            'title' => ' Renowned Actor Ravi Sharma Interacts with Freshers at Royal Global University',
                            'summary' => '',
                            'date' => 'Guwahati, August 05, 2025:',
                            'link' => 'renowned-actor-ravi-sharma-interacts-with-freshers-at-royal-global-university',
                            'image' => 'mobile-assets/media-corner/news29/2.jpg',
                            'content' =>
                                'As part of Deeksharambh 2025—the 21-day long Student Induction Programme at Royal Global University (RGU), celebrated Assamese film actor Ravi Sharma delivered an inspiring and candid session for the newly inducted students today ...',
                        ],
                        [
                            'title' => ' Royal Global University’s 21-day Deeksharambh Induction Programme Inaugurated',
                            'summary' =>
                                'Fuel your Motivation with Curiosity and Purpose: Minister Bora addresses students at RGU Deeksharambh-2025',
                            'date' => 'Guwahati, July 30, 2025:',
                            'link' => 'royal-global-universitys-21-day-deeksharambh-induction-programme-inaugurated',
                            'image' => 'mobile-assets/media-corner/news28/1.jpg',
                            'content' =>
                                'The Assam Royal Global University (RGU) today inaugurated ‘Deeksharambh’, a comprehensive 21-day Student Induction Programme ...',
                        ],
                        [
                            'title' =>
                                'Develop Assam’s Typography: Rupee Symbol Designer Dr. Dharmalingam urges students',
                            'summary' =>
                                'Indian Rupee Symbol Creator Interacts with Design and Architecture Students at Royal Global University',
                            'date' => 'Guwahati, July 28, 2025:',
                            'link' =>
                                'indian-rupee-symbol-creator-interacts-with-design-and-architecture-students-at-royal-global-university',
                            'image' => 'mobile-assets/media-corner/news27/1.jpg',
                            'content' =>
                                'Renowned academician and designer of the Indian Rupee symbol— Dr. Udaya Kumar Dharmalingam, Professor, Department of Design, IIT Guwahati ...',
                        ],
                        [
                            'title' => 'Union Education Minister Dharmendra Pradhan to Grace RGU’s 5th Convocation',
                            'summary' => '',
                            'date' => 'Guwahati, July 25, 2025:',
                            'link' => 'union-education-minister-dharmendra-pradhan-to-grace-rgus-5th-convocation',
                            'image' => 'mobile-assets/media-corner/news26/1.jpg',
                            'content' => 'In a significant development for The Assam Royal Global University (RGU), Dr. A. K. Pansari, Chancellor of RGU, met Shri
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        Dharmendra Pradhan, Hon’ble Union Minister of Education, Government of India, in New Delhi yesterday.',
                        ],
                        [
                            'title' =>
                                'RGU Signs MoU with Indira Gandhi National Centre for the Arts (IGNCA), an Autonomous Trust of Ministry of Culture, Govt.of India',
                            'summary' => '',
                            'date' => 'Guwahati, July 24, 2025:',
                            'link' =>
                                'rgu-signs-mou-with-indira-gandhi-national-centre-for-the-arts-ignca-an-autonomous-trust-of-ministry-of-culture-govt-of-india',
                            'image' => 'mobile-assets/media-corner/news25/2.jpg',
                            'content' =>
                                'The objective of this MoU is to undertake activities focusing on the study of the various communities, tribal and ethnic groups, folklore, indigenous knowledge systems besides academic programs on culture with a holistic approach towards art - forms and lifestyles of Assam and neighboring states and disseminate the same in other parts of the country.',
                        ],
                        [
                            'title' => 'ICMR Awards 3 Start-up Grants worth over ₹1 Crore to RGU Faculty',
                            'summary' => '',
                            'date' => 'Guwahati, July 18, 2025:',
                            'link' => 'icmr-awards-3-start-up-grants-worth-over-1-crore-to-rgu-faculty',
                            'image' => 'mobile-assets/rgu-blog/blog2.jpeg',
                            'content' =>
                                'The Assam Royal Global University (RGU) has achieved a remarkable milestone as three of its faculty members from the Royal School of Biosciences and the Royal School of Life Sciences have been awarded research grants under the prestigious ICMR Start-up Grant Scheme 2024–25. The awardee faculty members include Dr. Chongtham Sovachandra Singh, Dr. Anuj Kumar Borah and Dr. Pundarikaksha Das along with their co-investigators.',
                        ],
                        [
                            'title' => ' A Living Call to Memory: The Bhupen Hazarika Museum Beckons',
                            'summary' => '',
                            'date' => 'Guwahati, July 16, 2025:',
                            'link' => 'a-living-call-to-memory-the-bhupen-hazarika-museum-beckons',
                            'image' => 'mobile-assets/media-corner/news23/1.avif',
                            'content' => 'As Assam and the world mark the birth centenary of Sudhakantha Dr. Bhupen Hazarika, the Dr. Bhupen Hazarika Centre for
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            Creativity at the Assam Royal Global University (RGU) is crafting a tribute not of marble and silence, but of memory,
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            melody, and meaning. Speaking about the initiative, Shamim Goney, Deputy Registrar (Administration) at RGU, said, “Our museum will not be a static display of artefacts.',
                        ],
                        [
                            'title' => ' RGU Outreach: Awareness on Conservation of Salamander Habitat',
                            'summary' => '',
                            'date' => 'Guwahati, July 10, 2025:',
                            'link' => 'rgu-outreach-awareness-on-conservation-of-salamander-habitats',
                            'image' => 'mobile-assets/media-corner/news22/3.jpg',
                            'content' =>
                                'An awareness program on the protection and conservation of salamander habitats was successfully conducted by Dr. Upashna Chettri, Assistant Professor, Department of Botany, The Assam Royal Global University, under the IndiaBioscience Outreach Grant 2024–2025. The program was organized in collaboration with the Government of West Bengal on 4th July 2025 at K.N. Memorial School, Sittong, under Kurseong subdivision in Darjeeling district as part of the...',
                        ],
                        [
                            'title' =>
                                'RGU offers Scholarship Opportunities for Wards of Police personnel of 8 NE states',
                            'summary' => '',
                            'date' => 'Guwahati, July 8, 2025:',
                            'link' =>
                                'rgu-offers-scholarship-opportunities-for-wards-of-police-personnel-of-8-ne-states',
                            'image' => 'mobile-assets/rgu-blog/blog2.jpeg',
                            'content' => 'To promote quality access to higher education and honour the service and sacrifices of the personnel of the force, the
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            Assam Royal Global University (RGU) has launched two distinct categories of academic scholarships for the benefit of
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            eligible dependents and wards of Police personnel belonging to all the eight Northeastern states.',
                        ],
                        [
                            'title' =>
                                'Zimbabwe Education Delegation Explores Collaboration with Royal Global University',
                            'summary' => '',
                            'date' => 'Guwahati, July 7, 2025:',
                            'link' =>
                                'zimbabwe-education-delegation-explores-collaboration-with-royal-global-university',
                            'image' => 'mobile-assets/media-corner/news20/3.jpg',
                            'content' =>
                                'A high-level delegation from Zimbabwe’s Education Department has recently visited The Assam Royal Global University (RGU), Guwahati, as part of an exploratory mission to foster international academic collaboration and understand India’s higher education ecosystem.',
                        ],
                        [
                            'title' => '‘Sugandhi Pokhilar Kobi’ Hiren Bhattacharyya Remembered at RGU',
                            'summary' => '',
                            'date' => 'Guwahati, July 4, 2025:',
                            'link' => 'sugandhi-pokhilar-kobi-hiren-bhattacharyya-remembered-at-rgu',
                            'image' => 'mobile-assets/media-corner/news19/2.jpg',
                            'content' =>
                                'To honour the legacy of the beloved Assamese poet Hiren Bhattacharyya, fondly remembered as ‘Sugandhi Pokhilar Kobi’, the Dr. Bhupen Hazarika Centre for Creativity, Royal Global University, organized a heartfelt commemorative programme today on his death anniversary. The event was a celebration of Bhattacharyya’s poetic genius and his enduring contributions to Assamese literature. ',
                        ],
                        [
                            'title' => 'Week-long FDP on Indigenous Knowledge Systems held at RGU',
                            'summary' => '',
                            'date' => 'Guwahati, July 3, 2025:',
                            'link' => 'week-long-fdp-on-indigenous-knowledge-systems-held-at-rgu',
                            'image' => 'mobile-assets/media-corner/news18/day 6.jpg',
                            'content' =>
                                'The Indian Knowledge Systems (IKS) Cell, in collaboration with the Royal Centre for Human Resource Development and the Internal Quality Assurance Cell of RGU conducted a highly enriching week-long Faculty Development Programme from 23rd to 28th June 2025 on the theme “Reimagining Education through NEP 2020: Multidisciplinarity, Innovation, and Integration of Indigenous Knowledge Systems”.',
                        ],
                        [
                            'title' => 'RGU Faculty Awarded at ICPPS South Korea',
                            'summary' => '',
                            'date' => 'Guwahati, July 2, 2025:',
                            'link' => 'rgu-faculty-awarded-at-icpps-south-korea',
                            'image' => 'mobile-assets/media-corner/news17/Suman Kumar.jpg',
                            'content' =>
                                'Mr. Suman Kumar, Assistant Professor at The Assam Royal Global University, has been awarded the Best Oral Presentation Award at the prestigious International Conference on Pharmacy and Pharmaceutical Sciences (ICPPS-2025) held in Jeju Island, South Korea.',
                        ],
                        [
                            'title' => 'Academic Exchange of RGU Students at Krirk University, Bangkok',
                            'summary' => '',
                            'date' => 'Guwahati, July 1, 2025:',
                            'link' => 'academic-exchange-of-rgu-students-at-krirk-university-bangkok',
                            'image' => 'mobile-assets/media-corner/news16/2.jpeg',
                            'content' =>
                                'A team of students from the Assam Royal Global University (RGU) has participated in a prestigious academic exchange programme at Krirk University, Bangkok, Thailand from 23rd to 25th June 2025. The three-day exchange aimed at fostering academic collaboration, promoting intercultural understanding, and enhancing educational opportunities for both institutions.',
                        ],
                        [
                            'title' => 'Ahir Bhairav: Musical Gathering for Cultural Enrichment at RGU',
                            'summary' => '',
                            'date' => 'Guwahati, June 26, 2025:',
                            'link' => 'ahir-bhairav-musical-gathering-for-cultural-enrichment-at-rgu',
                            'image' => 'mobile-assets/media-corner/news15/1.jpg',
                            'content' =>
                                'The Assam Royal Global University (RGU) has hosted a vibrant and enriching cultural gathering titled “Ahir Bhairav”. Organized by the Office of Student Affairs yesterday in the university campus, the event served as a joyful celebration of music and movement, fostering creative expression and camaraderie among members of the university community.',
                        ],
                        [
                            'title' => 'Electric Vehicle Laboratory Skill Development Centre Inaugurated at RGU',
                            'summary' => '',
                            'date' => 'Guwahati, June 24, 2025:',
                            'link' => 'electric-vehicle-laboratory-skill-development-centre-inaugurated-at-rgu',
                            'image' => 'mobile-assets/media-corner/news13/img1.jpg',
                            'content' =>
                                'A state-of-the-art Electric Vehicle (EV) Laboratory Skill Development Centre has been inaugurated today at The Assam Royal Global University (RGU) by Mr L. Lanuwabang, Director, National Institute of Electronics & Information Technology (NIELIT) Guwahati, Kohima and Shillong. The programme was organised under IQAC of RGU and it was graced by Prof. Alak Kumar Buragohain, Vice Chancellor RGU, Prof. Diganta Munshi...',
                        ],
                        [
                            'title' => 'Memories and Melodies Echo as Doyens Recall Personal Moments with Kalaguru',
                            'summary' => 'RGU Pays Heartfelt Tribute to Kalaguru Bishnu Rabha on Rabha Divas',
                            'date' => 'Guwahati, June 20, 2025:',
                            'link' => 'memories-and-melodies-echo-as-doyens-recall-personal-moments-with-kalaguru',
                            'image' => 'mobile-assets/media-corner/news14/1.jpg',
                            'content' =>
                                'The Assam Royal Global University (RGU) observed Rabha Divas today with a heartfelt tribute to Kalaguru Bishnu Prasad Rabha, the legendary cultural stalwart of Assam, marking his 56th death anniversary. The commemorative event was organised...',
                        ],
                        [
                            'title' => 'RGU Signs MoU with CRPF: Offers New Scholarships for Wards of Security Forces',
                            'summary' => 'RGU-CRPF MoU Brings Scholarship Opportunities for Wards of Security Forces',
                            'date' => 'Guwahati, June 18, 2025:',
                            'link' => 'rgu-signs-mou-with-crpf-offers-new-scholarships-for-wards-of-security-forces',
                            'image' => 'mobile-assets/media-corner/media-img/12.jpg',
                            'content' =>
                                'To promote quality access to higher education and honour the service and sacrifices of the personnel of the force, the Assam Royal Global University (RGU) has signed a Memorandum of Understanding with the Central Reserve Police Force (CRPF)...',
                        ],
                        [
                            'title' => 'Industry Titan & Former Tata Motors Chief Ravi Kant Joins RGU Advisory Board',
                            'summary' => '',
                            'date' => 'Guwahati, June 13, 2025:',
                            'link' => 'industry-titan-&-former-tata-motors-chief-ravi-kant-joins-rgu-advisory-board',
                            'image' => 'mobile-assets/media-corner/media-img/news11.jpg',
                            'content' =>
                                'Eminent industry leader Sri Ravi Kant has recently joined The Assam Royal Global University (RGU) as Member of its Advisory Board. His inclusion marks a significant step forward in strengthening the university’s strategic vision and societal impact.',
                        ],
                        [
                            'title' =>
                                'Bhutan to Strengthen Relations with Institutions in Assam: Bhutanese Delegation at RGU',
                            'summary' =>
                                'Bhutan’s Gelephu Mindfulness City Delegation Visits Assam Royal Global University',
                            'date' => 'Guwahati, June 11, 2025:',
                            'link' =>
                                'bhutan-to-strengthen-relations-with-institutions-in-assam-bhutanese-delegation-at-rgu',
                            'image' => 'mobile-assets/media-corner/media-img/news10.jpg',
                            'content' =>
                                'A nine-member delegation from Bhutan’s Gelephu Mindfulness City, currently on a visit to Assam, today engaged in meaningful discussions with senior officials of Assam Royal Global University (RGU) at its campus in Guwahati.',
                        ],
                        [
                            'title' => 'World Environment Day observed at RGU',
                            'summary' => '',
                            'date' => 'Guwahati, June 5, 2025:',
                            'link' => 'world-environment-day-observed-at-rgu',
                            'image' => 'mobile-assets/media-corner/media-img/news9.jpg',
                            'content' =>
                                'On the occasion of the World Environment Day 2025, the Guwahati Municipal Corporation under the joint initiative of Swachh Bharat Mission 2.0 and the National Clean Air Programme, and in association with The Assam Royal Global University organized a day-long event at the university campus today.',
                        ],
                        [
                            'title' =>
                                'The Threads of Tomorrow’: Lookbook Launched by Royal School of Fashion Design & Technology',
                            'summary' => '',
                            'date' => 'Guwahati, June 4, 2025:',
                            'link' => 'lookbook-launched-by-royal-school-of-fashion-design-&-technology',
                            'image' => 'mobile-assets/media-corner/media-img/news8.jpg',
                            'content' =>
                                'The Royal School of Fashion Design and Technology (RSFT) has unveiled its first-ever lookbook, ‘The Threads of Tomorrow’ at The Assam Royal Global University (RGU) today. The lookbook was launched by acclaimed fashion designer and textile revivalist Ms. Arita Kashyap in the presence of Mr Ankur Pansari, Executive Vice President, RGU; Mrs Angira Mimani, Associate Dean, Student Affairs; and other dignitaries, faculty members and students.',
                        ],
                        [
                            'title' =>
                                'Veteran Journalist PJ Baruah Joins Royal Global University as Distinguished Professor',
                            'summary' => '',
                            'date' => 'Guwahati, June 3, 2025:',
                            'link' => 'veteran-journalist-pj-baruah-joins-royal-global-university',
                            'image' => 'mobile-assets/media-corner/media-img/news7.JPG',
                            'content' =>
                                'In a significant development for media education in the region, renowned journalist Shri Prasanta Jyoti Baruah has joined The Assam Royal Global University (RGU) as a Distinguished Professor at the Royal School of Communication and Media. A veteran in the field, Shri Baruah has served as the Executive Editor of The Assam Tribune for several decades, making notable contributions to journalism in Northeast India.',
                        ],
                        [
                            'title' =>
                                'Prof. Amarjyoti Choudhury to Lead Dr Bhupen Hazarika Centre for Creativity at Royal Global University',
                            'summary' => '',
                            'date' => 'Guwahati, June 2, 2025:',
                            'link' => 'dr-bhupen-hazarika-centre-for-creativity-at-royal-global-university',
                            'image' => 'mobile-assets/media-corner/media-img/news6.jpg',
                            'content' =>
                                'In a historic and emotionally resonant announcement that bridges the past and the future, The Assam Royal Global University (RGU) has proudly welcomed Prof. (Dr.) Amarjyoti Choudhury, renowned scholar, scientist, artist and visionary thinker as Emeritus Prof. and Chair of the newly instituted ‘Dr Bhupen Hazarika Centre for Creativity’...',
                        ],
                        [
                            'title' =>
                                'AI Dependence is Making Slaves, Mind is Far Superior to Technology: JNU VC Prof. Santishree Pandit at RGU',
                            'summary' =>
                                'JNU VC Prof. Santishree Pandit addresses students and faculty members at Assam Royal Global University',
                            'date' => 'Guwahati, May 28, 2025:',
                            'link' =>
                                'ai-dependence-is-making-slaves-mind-is-far-superior-to-technology-jnu-vc-prof-santishree-pandit-at-rgu',
                            'image' => 'mobile-assets/media-corner/media-img/news5.jpg',
                            'content' =>
                                'Intelligence has become artificial, but stupidity is original. Machines are learning, humans are serving. Students, please don’t lose your talent to read, to write and to think independently. ChatGPT and AI dependence is making slaves...',
                        ],
                        [
                            'title' => 'RGU Awarded Most Eminent Private University of North East 2025',
                            'summary' => '',
                            'date' => 'Guwahati, May 25, 2025:',
                            'link' => 'rgu-awarded-most-eminent-private-university-of-north-east-2025',
                            'image' => 'mobile-assets/media-corner/media-img/news4.jpg',
                            'content' =>
                                'In recognition to its contribution in the field of higher education, The Assam Royal Global University (RGU) has been conferred the “Most Eminent Private University of North East” Award at the prestigious Education Eminence Awards 2025 organised by News18 Assam North East in association with the Lions Club. Shri Pijush Hazarika, Minister of Information, Public Relations, Social Justice & Empowerment, Government of Assam and Lt. Gen. (Retd.) Rana Pratap Kalita handed over the award yesterday evening at a grand ceremony in the city in the presence... ',
                        ],
                        [
                            'title' =>
                                'Discipline and Dedication Keys to Success: Lt Col Singh at RGU Scholarship Ceremony',
                            'summary' => '129 RGU Students Awarded Scholarships for Outstanding Academic Performance',
                            'date' => 'Guwahati, May 22, 2025:',
                            'link' => '129-RGU-Students-Awarded-Scholarships-for-Outstanding-Academic-Performance',
                            'image' => 'mobile-assets/media-corner/news3/headimg.jpg',
                            'content' => 'With its continued effort to foster academic excellence and reward outstanding student performance, The Assam Royal Global University (RGU) yesterday organised a Monthly Scholarship award ceremony to honour the exemplary students who qualified for the Semester Topper Scholarship for the Odd Semester Examination 2024–25.
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                ',
                        ],
                        [
                            'title' => 'RGU Celebrates Commendation Day for Placed Graduating Students',
                            'summary' => '',
                            'date' => 'Guwahati, May 21, 2025:',
                            'link' => 'RGU-Celebrates-Commendation-Day-for-Placed-Graduating-Students',
                            'image' => 'mobile-assets/media-corner/news2/headimg.jpg',
                            'content' =>
                                'The Royal Centre for Corporate Relations (RCCR) at Assam Royal Global University (RGU) today hosted its “Soaring High" Commendation Day to honour the achievements of the graduating students who have successfully secured placements in reputed organisations. The event was graced by faculty members, university leadership, recruiters, and proud family members.',
                        ],
                        [
                            'title' =>
                                'RGU Launches Integrated BA and B.Sc. Programs with Civil Services Coaching by SPM IAS Academy',
                            'summary' => '',
                            'date' => 'Guwahati, May 16, 2025:',
                            'link' =>
                                'RGU-Launches-Integrated-BA-and-BSc-Programs-with-Civil-Services-Coaching-by-SPM-IAS-Academy',
                            'image' => 'mobile-assets/media-corner/news1/pic1.JPG',
                            'content' =>
                                'In a significant step toward empowering Northeast India’s youth with academic excellence and competitive readiness for civil services examinations, the Assam Royal Global University (RGU) today launched its pioneering Integrated BA and BSc Programs with coaching for Civil Services examinations. This new initiative by RGU will be implemented in collaboration with OnCampus, where coaching will be given by the renowned SPM IAS Academy.',
                        ],
                    ];
                @endphp

                @foreach ($newsItems as $index => $news)
                    <div class="col-12 mb-4 news-item" data-title="{{ strtolower($news['title']) }}"
                        data-date="{{ $news['date'] }}" data-index="{{ $index }}">
                        <div class="card shadow-sm">
                            <div class="row p-3 g-0">
                                <div class="col-12 col-md-4">
                                    <img class="rounded shadow-sm border" style="width: 100%; height:270px;"
                                        src="{{ asset($news['image']) }}" alt="">
                                </div>
                                <div class="col-12 col-md-8 ps-md-3 pt-3 pt-md-0">
                                    <h2 class="fw-bold" style="color: #264273; font-size: 23px;">{{ $news['title'] }}</h2>
                                    @if ($news['summary'])
                                        <p class="fw-bold text-dark" style="font-size: 20px !important;">
                                            {{ $news['summary'] }}</p>
                                    @endif
                                    <p class="text-dark para1" style="text-align: justify">
                                        <strong class="fw-bold">{{ $news['date'] }}</strong>
                                        {{ $news['content'] }}
                                    </p>
                                    <a href="{{ $news['link'] }}"
                                        style="background-color: #FF9A1E; border: none; color: #fff; font-weight: 400; border-radius: 8px; padding: 5px 10px; text-align: center; text-decoration: none; display: inline-block;">
                                        Read More
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="text-center mt-4">
                <button id="prevPage" style="padding: 6px 14px; border-radius: 5px; border: 1px solid #ccc;">Prev</button>
                <span id="pageNum" style="margin: 0 10px; font-weight: bold;">1</span>
                <button id="nextPage" style="padding: 6px 14px; border-radius: 5px; border: 1px solid #ccc;">Next</button>
            </div>
        </div>

    </section>

    {{-- Inline JS for Search + Pagination --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            const items = Array.from(document.querySelectorAll('.news-item'));
            const prevBtn = document.getElementById('prevPage');
            const nextBtn = document.getElementById('nextPage');
            const pageNum = document.getElementById('pageNum');

            const itemsPerPage = 5;
            let currentPage = 1;

            function applyFilters() {
                const searchText = searchInput.value.toLowerCase();
                return items.filter(item => {
                    const title = item.getAttribute('data-title');
                    return title.includes(searchText);
                });
            }

            function showPage(filteredItems, page) {
                const start = (page - 1) * itemsPerPage;
                const end = start + itemsPerPage;

                items.forEach(item => item.style.display = 'none');
                filteredItems.slice(start, end).forEach(item => item.style.display = 'block');

                pageNum.textContent = page;
                prevBtn.disabled = page === 1;
                nextBtn.disabled = end >= filteredItems.length;
            }

            function updatePagination() {
                const filteredItems = applyFilters();
                const totalPages = Math.ceil(filteredItems.length / itemsPerPage);

                if (currentPage > totalPages) currentPage = totalPages || 1;
                showPage(filteredItems, currentPage);
            }

            searchInput.addEventListener('input', () => {
                currentPage = 1;
                updatePagination();
            });

            prevBtn.addEventListener('click', () => {
                currentPage--;
                updatePagination();
            });

            nextBtn.addEventListener('click', () => {
                currentPage++;
                updatePagination();
            });

            updatePagination();
        });
    </script>
@endsection
