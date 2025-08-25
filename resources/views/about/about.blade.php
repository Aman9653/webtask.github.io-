@extends('layouts.app')

@section('title', 'About Us • Djobzy')

@section('hero')
<section class="hero">
  <div class="container hero-inner">
    <h1>About Us</h1>
  </div>
</section>
@endsection

@section('content')
<!-- What is Djobzy -->
<section class="container pad-xy section-tight">
  <div class="grid-3col">
    <!-- Left Image -->
    <img class="img-card" src="https://media.istockphoto.com/id/1369199360/photo/portrait-of-a-handsome-young-businessman-working-in-office.jpg?s=612x612&w=0&k=20&c=ujyGdu8jKI2UB5515XZA33Tt4DBhDU19dKSTUTMZvrg=" alt="Professional using laptop" loading="lazy">

    <!-- Center Content -->
    <div class="center-copy">
      <p class="eyebrow">What is Djobzy</p>
      <h2 class="display">Connecting Ambition <br> to Opportunity</h2>
      <p class="lead">
        Djobzy is recruitment platform that was born from a simple but powerful idea:
        finding the right job should feel less transactional — and more transformational.
        Founded by recruiters and technologists who knew hiring could be better, our platform
        was built to bridge the gaps left by outdated systems. Today, Djobzy stands as a
        human-first, tech-smart solution for job seekers and employers who crave a more
        efficient, personalized way to connect.
      </p>
      <a href="#" class="btn-rose">▶ Watch Djobzy Video</a>
    </div>

    <!-- Right Image -->
    <img class="img-card" src="https://media.istockphoto.com/id/1352605843/photo/young-woman-working-at-home-stock-photo.jpg?s=612x612&w=0&k=20&c=lV9QlehNiuSnee8Q92n3SDnUmKLmFQiYLdEs4SkVhkc=" alt="Team collaborating in meeting" loading="lazy">
    
  </div>

  <!-- Bottom Image -->
  <div class="grid-2col mt-48">
    <img class="img-card" src="https://media.istockphoto.com/id/2147548151/video/collaboration-laptop-and-colleagues-in-office-for-data-in-business-meeting-and-smile-for.avif?s=640x640&k=20&c=UV8CtLEwxEfbAXVHIEaxDL7egwLl56X3cudd2vSZdzk=" alt="Remote worker on video call" loading="lazy">
    <img  class="img-card" style="margin-left:130; margin: right 0%;" src="https://media.istockphoto.com/id/2147548151/video/collaboration-laptop-and-colleagues-in-office-for-data-in-business-meeting-and-smile-for.avif?s=640x640&k=20&c=UV8CtLEwxEfbAXVHIEaxDL7egwLl56X3cudd2vSZdzk=" alt="Remote worker on video call" loading="lazy">

    <div>
      
    </div>
  </div>
</section>

<!-- What We Stand For -->
<section class="standfor">
  <div class="container grid-2col gap-48">
    <div class="phone-visual">
      <img class="img-rounded" src="https://media.istockphoto.com/id/538201071/photo/full-length-of-attractive-young-woman.jpg?s=612x612&w=0&k=20&c=gGyd0ypFcnwyS0FgElQg6zdPUmYHedVZYzcFyXDpf2A=" alt="Happy professional holding a phone" loading="lazy">
      <div class="floating-chip tl">Promote your business</div>
      <div class="floating-chip tr">Safe &amp; Secure</div>
      <div class="floating-chip bl">join a new marketplace for short‑term jobs today</div>
      <div class="floating-chip br">Safe &amp; Secure</div>
    </div>
    <div>
      <h3 class="section-title">What We Stand For</h3>
      <p class="lead">We believe in impact‑driven hiring — and in making every career move meaningful.
        Our platform merges smart automation with deep human understanding to empower every connection.</p>

      <ul class="bullet-list">
        <li>
          <div class="bullet-icon">◎</div>
          <div>
            <h4>Transparency:</h4>
            <p>We build trust through clarity.</p>
          </div>
        </li>
        <li>
          <div class="bullet-icon">✦</div>
          <div>
            <h4>Innovation:</h4>
            <p>We evolve alongside the industries we serve.</p>
          </div>
        </li>
        <li>
          <div class="bullet-icon">☼</div>
          <div>
            <h4>Empowerment:</h4>
            <p>We champion both talent and teams.</p>
          </div>
        </li>
      </ul>
    </div>
  </div>
</section>

<!-- Meet the People -->
<section class="people">
  <div class="container">
    <div class="people-grid">
      <!-- Left side text -->
      <div class="people-text">
        <h3 class="section-title invert">Meet the People<br>Behind the Platform</h3>
        <p class="invert sub">
          We’re a blend of strategists, creatives, engineers, and career advocates —
          brought together by our shared passion for people. At DJOBZY, team culture is
          more than just buzzwords; it’s how we innovate, collaborate, and push boundaries
          every day.
        </p>
        <p class="invert sub highlight">
          Whether it’s a fast-growing tech startup or a seasoned enterprise, DJOBZY delivers results that matter.
        </p>
      </div>

      <!-- Right side map -->
      <div class="worldmap-wrapper">
        <img class="worldmap" src="https://static.vecteezy.com/system/resources/thumbnails/010/198/997/small/white-dots-world-map-vector.jpg" alt="World map with team avatars">

        <!-- Team avatars -->
        <img class="avatar" style="top:30%; left:28%;" src="https://randomuser.me/api/portraits/men/1.jpg" alt="Team member">
        <img class="avatar" style="top:32%; left:32%;" src="https://randomuser.me/api/portraits/women/2.jpg" alt="Team member">
        <img class="avatar" style="top:40%; left:55%;" src="https://randomuser.me/api/portraits/men/3.jpg" alt="Team member">
        <img class="avatar" style="top:42%; left:60%;" src="https://randomuser.me/api/portraits/men/4.jpg" alt="Team member">
        <img class="avatar" style="top:36%; left:65%;" src="https://randomuser.me/api/portraits/women/5.jpg" alt="Team member">
      </div>
    </div>

    <!-- Stats -->
    <div class="stats">
      <div class="stat">
        <div class="stat-icon">💼</div>
        <p class="stat-label">Careers Launched</p>
        <p class="stat-value">26,000+</p>
      </div>
      <div class="stat">
        <div class="stat-icon">🏢</div>
        <p class="stat-label">Companies Served</p>
        <p class="stat-value">10,000+</p>
      </div>
      <div class="stat">
        <div class="stat-icon">🤝</div>
        <p class="stat-label">Client Retention</p>
        <p class="stat-value">98%</p>
      </div>
      <div class="stat">
        <div class="stat-icon">🏭</div>
        <p class="stat-label">Industries Represented</p>
        <p class="stat-value">60+</p>
      </div>
    </div>
  </div>
</section>


<!-- Our Features -->
<section class="container pad-xy">
  <h3 class="section-title">Our Features</h3>
  <div class="grid-2col">
    <div>
      <p class="leads">Did you know that nowadays you can hire someone remotely for an actual physical job in another
        country with a couple of clicks? It is possible to hire a person who lives ten thousand miles away for a few hour
        job and get the result instantly via the internet. It may sound like science fiction, but it is real — made possible
        by Djobzy. See examples below.</p>

      <div class="video-card">
       
        <iframe width="560" height="315" src="https://www.youtube.com/embed/h3fUgOKFMNU?si=fwK8CH4VbUQ0lO9l" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
        <a href="#" class="play">▶</a>
        <div class="video-caption">Hire in another country</div>
      </div>
    </div>
    <div class="circle-art">
      <img style="height:100%;margin-left:120px;" src="https://img.freepik.com/free-photo/woman-with-beautiful-hair-showing-copy-space_329181-108.jpg" alt="User browsing on phone" loading="lazy">
    </div>
  </div>
</section>

<!-- How it works -->
<section class="how">
  <div class="container">
    <h3 class="section-title invert">How Djobzy works</h3>
    <div class="how-grid">
      <img src="{{ asset('images/map.png') }}" alt="Flow of buying, research and shipping steps" class="how-card" loading="lazy">
      <img src="{{('images/map2.png')}}" alt="Flow of gifting, car clean and office key steps" class="how-card" loading="lazy">
    </div>
  </div>
</section>

<!-- Other features grid -->
<section class="features">
  <div class="container">
    <h3 class="section-title invert">Some other features</h3>
    <div class="features-grid">
      @php
        $items = [
          "It Takes 2 Minutes to Post a Job/Task (For Free)",
          "Companies & Individuals can Sell their Services / Products",
          "Post any Tasks / Errands",
          "Hire an Employee in Another City / Country",
          "Verified Users / Fair System",
          "Be an Employer & Employee at the Same Time",
          "Djobzy for Companies (reduces costs & increases efficiency)",
          "Career Passport",
          "Web Shop of Services",
          "Anyone Can Make Money Instantly",
          "Get Employed Based on Any of your Expertise",
          "Job / Employee Search on the Map",
        ];
      @endphp
      @foreach ($items as $text)
        <div class="feature-tile">
          <div class="tile-icon"></div>
          <p>{{ $text }}</p>
        </div>
      @endforeach
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta">
  <div class="container-fluid center">
    <h3 class="section-title">Let’s Build the Future<br>of Work Together</h3>
    <p class="lead">DJOBZY isn’t just changing how people hire. We’re changing why people hire.
       Whether you’re ready to scale, shift, or spark a transformation — we’re the platform that
       meets you where you are, and helps take you further.</p>

    <div class="cta-actions">
      <a href="#" class="btn btn-rose">Explore Our Solutions</a>
      <a href="#" class="btn btn-green">Partner With Us</a>
    </div>

    <div class="cta-gallery row">
      <img class="img-card" src="https://media.istockphoto.com/id/1444802210/photo/business-handshake-businessman-man-office-meeting-agreement-hand-teamwork-contract-greeting.jpg?s=612x612&w=0&k=20&c=EI_cJttSi20K81nqd0jOSLNYewk_YwEI59_o807LIyk=" alt="Friendly handshake" loading="lazy">
      <img class="img-card" src="https://media.istockphoto.com/id/1265114913/photo/female-freelancer-using-mock-up-smartphone-while-sitting-in-workplace.jpg?s=612x612&w=0&k=20&c=sJ29TY-mfAsiCKuTOyw5_ztpANwb0QCXZdZFFAQAPmY=" alt="Mobile app preview" loading="lazy">
      <img class="img-card" src="https://media.istockphoto.com/id/511978562/photo/business-men-shaking-hands-isolated-on-white.jpg?s=612x612&w=0&k=20&c=lXS9yyXbvjf-kdmVxtjHrMvqGrtY8Uo925Ay_gnL_DU=" alt="Business deal handshake" loading="lazy">
    </div>
  </div>
</section>
@endsection
