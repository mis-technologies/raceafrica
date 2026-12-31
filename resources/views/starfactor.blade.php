@extends('layouts.master')

@section('title', 'StarFactor | Race Africa')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/starfactor/starfactor.css') }}?v={{ filemtime(public_path('assets/starfactor/starfactor.css')) }}">
@endpush

@php
    // Application form, used by both Apply buttons.
    $applyUrl = 'https://forms.gle/j9Amc89k14j1P4Uh9';
@endphp

@section('content')
<main class="sf">

<section class="sf-hero">
<div class="sf-wrap">
<img class="sf-logo" src="{{ asset('assets/starfactor/images/logo.jpg') }}" width="925" height="349" alt="StarFactor">
<div class="sf-label">STARFACTOR · MUSIC INDUSTRY ECOSYSTEM</div>
<h1><span>Get discovered.</span> <span>Get developed.</span> <span>Get connected.</span></h1>
<div class="sf-hero-grid">
<div>
<h3>The StarFactor ecosystem</h3>
<p>StarFactor is a music industry ecosystem for emerging artists. It discovers talent, develops it through the StarFactor Academy and connects artists to professionals, resources and opportunities through the StarFactor Network.</p>
<h3>The StarFactor Contest</h3>
<p>The Contest is your way in. It is a 100% online search for promising music artists, where outstanding participants can win career-changing deals.</p>
<p class="sf-prize">GRAND PRIZE: ₦10 MILLION MUSIC DEAL AND FULLY FUNDED MUSIC EXPERIENCE IN LAGOS</p>
<a class="sf-btn" href="{{ $applyUrl }}" target="_blank" rel="noopener">Apply before 20 Jan 2027</a>
<p class="sf-note">No travel needed to take part. Open to every genre. Applying is free.</p></div>
<img class="sf-photo" src="{{ asset('assets/starfactor/images/artist.jpg') }}" width="877" height="1174" alt="Artist singing into a vintage microphone"></div>
</div>
</section>

<section class="sf-section">
<div class="sf-wrap">
<div class="sf-label">THE STARFACTOR CONTEST</div>
<h2>Where promising artists are discovered.</h2>
<p>Are you a music artist in a Nigerian university, or a graduate within the last two years? Whether you sing, rap, perform spoken word or make Afrobeats, this is your platform.</p>
<div class="sf-card sf-grand">
<div class="sf-label">GRAND PRIZE · FOR THE OVERALL WINNER</div>
<h2>₦10 MILLION MUSIC DEAL AND FULLY FUNDED MUSIC EXPERIENCE IN LAGOS</h2>
<p><b>Two separate parts:</b></p>
<div class="sf-grid">
<div class="sf-card">
<h3>1. ₦10 million music deal</h3>
<p>Invested mainly in:</p>
<ul>
<li>Recording, including professional production for your EP</li>
<li>Music promotion and marketing</li>
<li>Digital music distribution</li>
<li>Content creation and photoshoots</li></ul>
</div>
<div class="sf-card">
<h3>2. Fully funded music experience in Lagos</h3>
<p>Separate from the ₦10 million:</p>
<ul>
<li>Hotel accommodation and feeding</li>
<li>Opportunity to attend music business and entertainment summits</li>
<li>Introductions to music industry players</li>
<li>Media appearances and publicity opportunities</li>
<li>Artist development and professional guidance</li></ul>
</div>
</div>
<div class="sf-debt">
<h3>An investment in your career, not a debt.</h3>
<p>This is not a record deal. A record deal typically expects its money back from your music. With StarFactor, you are under no obligation to repay the ₦10 million. As your partner, we earn a share of royalties from the music we invest in, on terms you will see and agree in writing before you accept.</p></div>
</div>
<div class="sf-grid sf-three">
<div class="sf-card">
<h3>StarFactor Academy</h3>
<p>A spot in the Academy.</p></div>
<div class="sf-card">
<h3>Get signed</h3>
<p>A chance to be signed by a record label executive. This is separate from the grand prize.</p></div>
<div class="sf-card">
<h3>Other prizes</h3>
<p>For outstanding contestants.</p></div>
</div>
</div>
</section>

<section class="sf-section">
<div class="sf-wrap">
<div class="sf-label">YOU DON’T HAVE TO WIN TO BENEFIT</div>
<h2>The opportunities go beyond the grand prize.</h2>
<div class="sf-grid sf-three">
<div class="sf-card">
<h3>StarFactor Academy</h3>
<p>Builds your industry knowledge, professional skills and career. Tuition-free admission is open to participants who meet the voting threshold, announced when the contest begins. You don’t need to reach the Top 40 or Top 20.</p></div>
<div class="sf-card">
<h3>StarFactor Network</h3>
<p>Connects artists to music industry players, partners, professional services, offers and other opportunities. Academy participants can also access opportunities and offers from partners in the network.</p></div>
<div class="sf-card">
<h3>A bigger audience</h3>
<p>Grow your fan base, represent your university and build your artist brand. Get seen by talent scouts, record label executives and other industry professionals.</p></div>
</div>
<div class="sf-card sf-wide">
<h3>Inside the Academy, you’ll learn</h3>
<ul>
<li>Artist branding and development</li>
<li>Music distribution and streaming platforms</li>
<li>Music marketing and promotion</li>
<li>Music publishing, licensing and royalties</li>
<li>Playlist placement and monetisation</li>
<li>Record deals and industry partnerships</li>
<li>Financial management and building a sustainable music career</li></ul>
</div>
</div>
</section>

<section class="sf-section">
<div class="sf-wrap">
<div class="sf-label">THE STAGES OF THE CONTEST</div>
<div class="sf-grid sf-three">
<div class="sf-card">
<h3>1. Application</h3>
<p>Open 20 December 2026 to 20 January 2027. Music artists of every genre from participating universities can apply. Applying is free. A performance demo is optional, but it can strengthen your application.</p></div>
<div class="sf-card">
<h3>2. Online voting</h3>
<p>Selected applicants enter online voting, with no travel needed. Showcase your talent, engage your audience and build support. Selection happens at university level, and the top talents from each participating university go on to represent their schools.</p></div>
<div class="sf-card">
<h3>3. The Top 40</h3>
<p>The 40 selected contestants take part in online performances and challenges, with guidance from coaches and music professionals.</p></div>
<div class="sf-card">
<h3>4. The Top 20</h3>
<p>A further round of voting and assessment decides the 20 contestants who advance.</p></div>
<div class="sf-card">
<h3>5. The Grand Winner</h3>
<p>The Top 20 compete online in the final stage. The overall winner receives the ₦10 million music deal and fully funded music experience in Lagos.</p></div>
</div>
<div class="sf-label">WHO CAN APPLY</div>
<div class="sf-card sf-wide">
<ul>
<li>Living in Nigeria</li>
<li>A current student, or a graduate of the last 2 years, of a participating Nigerian university</li>
<li>A music artist of every genre, including Afrobeats, singing, rap and spoken word</li>
<li>Serious about a professional music career</li>
<li><b>No age limit</b></li></ul>
</div>
</div>
</section>

<section class="sf-section">
<div class="sf-wrap">
<div class="sf-label">FAQ</div>
<div class="sf-grid sf-three">
<div class="sf-card">
<h3>Will I have to travel?</h3>
<p>No. Participation in the contest is 100% online, from application to the final. Only the grand winner comes to Lagos, for the fully funded experience.</p></div>
<div class="sf-card">
<h3>Is this a record deal?</h3>
<p>No. It is an investment in your career, and you are under no obligation to repay it.</p></div>
<div class="sf-card">
<h3>Will StarFactor earn from my music?</h3>
<p>Yes. We earn a share of royalties from the music we invest in, on terms agreed in writing.</p></div>
<div class="sf-card">
<h3>Is it free to apply?</h3>
<p>Yes. Applying is free.</p></div>
<div class="sf-card">
<h3>Which genres can apply?</h3>
<p>Every genre. If you make music, you’re welcome.</p></div>
<div class="sf-card">
<h3>Is voting required?</h3>
<p>Yes. Voting is important for progressing in the contest and for getting into the StarFactor Academy.</p></div>
<div class="sf-card">
<h3>Is the ₦10 million paid to me in cash?</h3>
<p>No. It is invested in your recording, promotion, distribution and content.</p></div>
<div class="sf-card">
<h3>Do I need the Top 40 or Top 20 for the Academy?</h3>
<p>No. Academy admission is separate from the contest rounds. It depends on meeting the voting threshold.</p></div>
<div class="sf-card">
<h3>Do I need a demo?</h3>
<p>It’s optional, but a performance demo can strengthen your application.</p></div>
<div class="sf-card">
<h3>Which universities are participating?</h3>
<p>The list will be published after applications.</p></div>
<div class="sf-card">
<h3>Who are the coaches?</h3>
<p>Coaches will be announced after the contest begins.</p></div>
</div>
</div>
</section>

<section class="sf-end">
<div class="sf-wrap">
<h2>Your talent deserves an opportunity.</h2>
<p>Applications close 20 January 2027.</p><a class="sf-btn" href="{{ $applyUrl }}" target="_blank" rel="noopener">Apply now</a>
<div class="sf-card sf-contact">
<h3>For inquiries, please contact</h3>
<p>Phone: <a href="tel:08142218337">0814-221-8337</a><br>Email: <a href="mailto:starfactorworld@gmail.com">starfactorworld@gmail.com</a></p></div>
<p>StarFactor is powered by RACE Africa, an international talent development organisation working across Africa.</p>
<div class="sf-label">DISCOVER. DEVELOP. CONNECT. BECOME A STAR.</div>
</div>
</section>

</main>

<div class="go-top"><i class="fas fa-arrow-up"></i></div>

<script src="{{ asset('assets/js/jquery.min.js') }}"></script>
<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/js/meanmenu.js') }}"></script>
<script src="{{ asset('assets/js/nice-select.min.js') }}"></script>
<script src="{{ asset('assets/js/slick.min.js') }}"></script>
<script src="{{ asset('assets/js/magnific-popup.min.js') }}"></script>
<script src="{{ asset('assets/js/appear.min.js') }}"></script>
<script src="{{ asset('assets/js/odometer.min.js') }}"></script>
<script src="{{ asset('assets/js/owl.carousel.min.js') }}"></script>
<script src="{{ asset('assets/js/parallax.min.js') }}"></script>
<script src="{{ asset('assets/js/wow.min.js') }}"></script>
<script src="{{ asset('assets/js/form-validator.min.js') }}"></script>
<script src="{{ asset('assets/js/contact-form-script.js') }}"></script>
<script src="{{ asset('assets/js/main.js') }}"></script>
@endsection
