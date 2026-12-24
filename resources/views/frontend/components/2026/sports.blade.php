@php
    $athletes = [
        [
            'name' => 'Ankita Bhakat',
            'sport' => 'Archer',
            'course' => 'Pursuing B.Com',
            'achievements' => [
                'Gold Medalist, Asian Games 2026',
            ],
            'image' => '/2026/assets/athletes/ankita-bhakat.webp',
            'focus' => '50%',
        ],
        [
            'name' => 'Hima Das',
            'sport' => 'Athlete',
            'course' => 'Pursuing MBA',
            'achievements' => [
                'Gold Medalist, World U20 Championship',
                'Gold Medalist, Asian Games 2018',
            ],
            'image' => '/2026/assets/athletes/hima-das.webp',
            'focus' => '60%',
        ],
        [
            'name' => 'Riyan Parag',
            'sport' => 'Cricketer',
            'course' => 'Alumni MBA',
            'achievements' => [
                'Winner, U-19 World Cup 2018',
                'Member, Team India & Rajasthan Royals',
            ],
            'image' => '/2026/assets/athletes/riyan-parag.webp',
            'focus' => '40%',
        ],
        [
            'name' => 'Jayanta Talukdar',
            'sport' => 'Archer',
            'course' => 'Pursuing MBA',
            'achievements' => [
                'Arjuna Award in Archery',
                'Bronze Medalist, Asian Games 2006',
            ],
            'image' => '/2026/assets/athletes/jayanta-talukdar.webp',
            'focus' => '57%',
        ],
        [
            'name' => 'Shivangi Sarma',
            'sport' => 'Swimmer',
            'course' => 'Pursuing MA Sociology',
            'achievements' => [
                'Gold Medalist, Khelo India Youth Games',
                'Gold Medalist, South Asian Games',
            ],
            'image' => '/2026/assets/athletes/shivangi-sarma.webp',
            'focus' => '42%',
        ],
        [
            'name' => 'Ashmita Chaliha',
            'sport' => 'Badminton Player',
            'course' => 'Pursuing BA Sociology',
            'achievements' => [
                'Gold Medalist, Asian Badminton Team Championship',
            ],
            'image' => '/2026/assets/athletes/ashmita-chaliha.webp',
            'focus' => '64%',
        ],
        [
            'name' => 'Nayanmoni Saikia',
            'sport' => 'Lawn Bowler',
            'course' => 'Pursuing BA Psychology',
            'achievements' => [
                'Arjuna Awardee',
                'Gold Medalist, 2022 Commonwealth Games',
            ],
            'image' => '/2026/assets/athletes/nayanmoni-saikia.webp',
            'focus' => '50%',
        ],
        [
            'name' => 'Jintimani Kalita',
            'sport' => 'Cricketer',
            'course' => 'Pursuing BPES',
            'achievements' => [
                'Senior India women\'s cricket team',
                'Member, Team India (Women\'s Team) & Gujarat Giants',
            ],
            'image' => '/2026/assets/athletes/jintimani-kalita.webp',
            'focus' => '50%',
        ],
        [
            'name' => 'Deepika Kumari',
            'sport' => 'Archer',
            'course' => 'Pursuing B.Com',
            'achievements' => [
                'Four-time Olympian',
                'Two-time World Championships silver medallist',
                'Awarded the Arjuna & the Padma Shri'
            ],
            'image' => '/2026/assets/graduates/deepika-kumari.webp',
            'focus' => '42%',
        ],
    ];
    $featuredAthlete = $athletes[0];
@endphp
@push('page-data')
<script id="rgu-sports-data" type="application/json">@json($athletes)</script>
@endpush
    <!-- = Sports -->
    <section id="sports" class="Sports_sports" aria-labelledby="sports-title">

      <!-- = Header -->
      <header class="Sports_head">
        <div class="">
          <h2 id="sports-title" class="SectionHeading_title">Sports Trailblazers</h2>
        </div><p>Meet the RGU students competing at national and international level.</p>
      </header>
      <div class="Sports_layout">
        <article class="Sports_profile" aria-live="polite"><span class="Photo_frame Photo_loading Sports_poster"><img src="{{ $featuredAthlete['image'] }}" alt="" class="" style="object-position:50% 0" loading="lazy" decoding="async"/></span>
          <div class="Sports_copy">
            <div><p class="Sports_sport">{{ $featuredAthlete['sport'] }}<span> · <!-- -->{{ $featuredAthlete['course'] }}</span></p>
              <h3>{{ $featuredAthlete['name'] }}</h3><p class="Sports_course">Pursuing <!-- -->{{ $featuredAthlete['course'] }}</p>
            </div>
            <ul>
@foreach ($featuredAthlete['achievements'] as $achievement)
              <li>{{ $achievement }}</li>
@endforeach
            </ul>
          </div>
        </article>
        <div class="Sports_lineup">@foreach ($athletes as $idx => $athlete)<button type="button" aria-label="{{ $athlete['name'] }}, {{ $athlete['sport'] }}" aria-pressed="{{ $idx === 0 ? 'true' : 'false' }}"><span class="Photo_frame Photo_loading Sports_strip"><img src="{{ $athlete['image'] }}" alt="" class="" style="object-position:{{ $athlete['focus'] }} 25%" loading="lazy" decoding="async"/></span></button>@endforeach
        </div>
        <ul class="Sports_list">
@foreach ($athletes as $idx => $athlete)
          <li><button type="button" aria-pressed="{{ $idx === 0 ? 'true' : 'false' }}">{{ $athlete['name'] }}<small>{{ $athlete['sport'] }}</small></button>
          </li>
@endforeach
        </ul>
      </div>
    </section>
