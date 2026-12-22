<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Study at Royal | The Assam Royal Global University')</title>
<meta name="description" content="@yield('meta_description', 'The Assam Royal Global University, Guwahati. Explore 130+ undergraduate, postgraduate and doctoral programmes, campus life, research and admissions.')">
<link rel="canonical" href="@yield('canonical', 'https://www.rgu.ac/')">
<meta property="og:type" content="website">
<meta property="og:url" content="@yield('og_url', 'https://www.rgu.ac/')">
<meta property="og:title" content="@yield('og_title', 'Study at Royal | The Assam Royal Global University')">
<meta property="og:description" content="@yield('og_description', 'Explore 130+ programmes, campus life, research and admissions at RGU, Guwahati.')">
<link rel="icon" href="https://bucket-0534zd.s3.ap-south-1.amazonaws.com/favicons/30x30.png" sizes="32x32">
<link rel="icon" href="https://bucket-0534zd.s3.ap-south-1.amazonaws.com/favicons/192x192.png" sizes="192x192">
<link rel="apple-touch-icon" href="https://bucket-0534zd.s3.ap-south-1.amazonaws.com/favicons/180x180.png">
<!-- Copies on any other address (previews) stay out of search results. -->
<script>if(!/(^|\.)rgu\.ac$/.test(location.hostname))document.head.insertAdjacentHTML('beforeend','<meta name="robots" content="noindex">')</script>
<link rel="preload" as="image" href="/2026/assets/logo/navy.png"/>
<link rel="stylesheet" href="{{ asset('2026/css/home.css') }}?v={{ filemtime(public_path('2026/css/home.css')) }}">
@stack('styles')
<script defer src="{{ asset('2026/js/home.js') }}?v={{ filemtime(public_path('2026/js/home.js')) }}"></script>
<script defer src="{{ asset('2026/js/opening-desktop.js') }}?v={{ filemtime(public_path('2026/js/opening-desktop.js')) }}"></script>
<script>
!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;
n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,
document,'script','https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '836863243133733');
fbq('track', 'PageView');
fbq('track', 'Lead');
</script>
<noscript><img height="1" width="1" style="display:none" src="https://www.facebook.com/tr?id=836863243133733&ev=PageView&noscript=1"/></noscript>
</head>
<body>
<div id="page"><div class="rgu-home ">
@include('frontend.components.2026.header')
  <main id="main-content">
@yield('content')
  </main>
@include('frontend.components.2026.footer')
</div>
@include('frontend.components.2026.modals')
</div>
@stack('page-data')
<script type="text/javascript">
var npf_d = 'https://admissions.rgu.ac';
var npf_c = '5076';
var npf_m = '1';
var s = document.createElement("script");
s.type = "text/javascript";
s.async = true;
s.src = "https://track.nopaperforms.com/js/track.js";
document.body.appendChild(s);
</script>
@stack('scripts')
</body>
</html>
