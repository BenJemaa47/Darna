<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f6f5f0">
    <meta name="description" content="Find a place to call home with Darna. Explore thoughtfully selected homes for sale and rent across Morocco.">
    <title>Darna — Find your place in Morocco</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        :root{--ink:#1d302d;--muted:#78827c;--green:#31574b;--green-dark:#233f37;--gold:#c8a86b;--cream:#f6f5f0;--line:#e8e7df;--bs-body-font-family:'DM Sans',sans-serif;--bs-body-color:var(--ink)}
        html{scroll-behavior:smooth}body{background:#fff;color:var(--ink)}a{color:inherit;text-decoration:none}.serif{font-family:'Playfair Display',Georgia,serif}
        .announcement{background:var(--green-dark);color:#eef0e9;font-size:.75rem;letter-spacing:.04em}.announcement a{color:#e1c98f}.navbar{background:rgba(255,255,255,.97)}.navbar-brand{color:var(--ink);font-size:1.15rem;font-weight:700;letter-spacing:.15em}.brand-mark{display:inline-grid;place-items:center;width:35px;height:35px;margin-right:.55rem;border:1px solid var(--gold);border-radius:50%;color:var(--green);font-family:Georgia,serif;font-size:1.15rem;letter-spacing:0}.nav-link{color:#59645f;font-size:.88rem}.nav-link:hover,.nav-link:focus{color:var(--green)}
        .btn-darna{--bs-btn-color:#fff;--bs-btn-bg:var(--green);--bs-btn-border-color:var(--green);--bs-btn-hover-color:#fff;--bs-btn-hover-bg:var(--green-dark);--bs-btn-hover-border-color:var(--green-dark);--bs-btn-active-bg:var(--green-dark);--bs-btn-active-border-color:var(--green-dark);border-radius:3px;padding:.8rem 1.35rem;font-size:.86rem;font-weight:600}.btn-outline-darna{--bs-btn-color:var(--green);--bs-btn-border-color:#aab9ae;--bs-btn-hover-color:#fff;--bs-btn-hover-bg:var(--green);--bs-btn-hover-border-color:var(--green);border-radius:3px;padding:.75rem 1.25rem;font-size:.86rem;font-weight:600}
        .hero{position:relative;min-height:580px;display:flex;align-items:center;overflow:hidden;color:#fff;background:#314840}.hero:before{position:absolute;inset:0;content:'';background:linear-gradient(90deg,rgba(18,35,31,.79),rgba(18,35,31,.52) 48%,rgba(18,35,31,.14)),url('https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=2200&q=85') center 53%/cover no-repeat}.hero-content{position:relative;z-index:1;padding:3rem 0 5.25rem}.eyebrow{color:var(--gold);font-size:.72rem;font-weight:700;letter-spacing:.19em;text-transform:uppercase}.hero h1{max-width:720px;margin:1.1rem 0 1.2rem;font-size:clamp(2.8rem,6vw,5rem);line-height:1.04}.hero-copy{max-width:500px;color:rgba(255,255,255,.82);font-size:1.05rem;line-height:1.8}.hero-note{display:flex;align-items:center;gap:.55rem;color:rgba(255,255,255,.78);font-size:.8rem}.hero-note span{color:var(--gold)}
        .search-wrap{position:relative;z-index:2;margin-top:-2.35rem}.search-panel{padding:1.25rem;border:1px solid rgba(29,48,45,.08);border-radius:5px;background:#fff;box-shadow:0 16px 50px rgba(29,48,45,.11)}.search-panel label{margin-bottom:.45rem;color:var(--muted);font-size:.68rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase}.search-panel .form-select{min-height:46px;border-color:var(--line);border-radius:3px;color:var(--ink);font-size:.88rem}
        .section{padding:6rem 0}.section-kicker{color:var(--green);font-size:.7rem;font-weight:700;letter-spacing:.17em;text-transform:uppercase}.section-title{margin:.65rem 0 0;font-size:clamp(2rem,4vw,3.1rem);line-height:1.16}.section-intro{max-width:560px;margin:1rem auto 0;color:var(--muted);line-height:1.8}
        .property-card{height:100%;overflow:hidden;border:1px solid var(--line);border-radius:4px;background:#fff;transition:transform .2s ease,box-shadow .2s ease}.property-card:hover{transform:translateY(-4px);box-shadow:0 15px 35px rgba(29,48,45,.1)}.property-image{position:relative;height:235px;overflow:hidden;background:var(--cream)}.property-image img{width:100%;height:100%;object-fit:cover;transition:transform .45s ease}.property-card:hover .property-image img{transform:scale(1.04)}.badge-soft{position:absolute;top:14px;left:14px;padding:.45rem .65rem;border-radius:2px;background:#fff;color:var(--green);font-size:.65rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase}.property-body{padding:1.2rem 1.2rem 1.1rem}.property-location{color:var(--muted);font-size:.75rem}.property-title{margin:.45rem 0 .85rem;font-family:'Playfair Display',Georgia,serif;font-size:1.22rem}.property-meta{display:flex;flex-wrap:wrap;gap:.9rem;color:#65716b;font-size:.73rem}.property-footer{display:flex;align-items:center;justify-content:space-between;margin-top:1.1rem;padding-top:.9rem;border-top:1px solid var(--line)}.property-price{color:var(--green);font-size:1.08rem;font-weight:700}.property-price small{color:var(--muted);font-size:.69rem;font-weight:400}.text-link{color:var(--green);font-size:.82rem;font-weight:700}.text-link:hover{color:var(--gold)}
        .neighborhood-card{position:relative;min-height:335px;overflow:hidden;border-radius:4px;background:#435950}.neighborhood-card img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;transition:transform .5s ease}.neighborhood-card:hover img{transform:scale(1.05)}.neighborhood-card:after{position:absolute;inset:0;content:'';background:linear-gradient(180deg,transparent 30%,rgba(16,31,27,.75))}.neighborhood-info{position:absolute;z-index:1;right:1.4rem;bottom:1.3rem;left:1.4rem;color:white}.neighborhood-info small{color:rgba(255,255,255,.75);font-size:.74rem}.neighborhood-info h3{margin:.2rem 0;font-size:1.65rem}
        .story-section{background:var(--cream)}.story-image{min-height:470px;background:url('https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1400&q=85') center/cover no-repeat}.story-copy{max-width:520px;padding:3.5rem clamp(1.5rem,6vw,5.5rem)}.story-copy p{color:var(--muted);line-height:1.85}.stat-number{color:var(--green);font-family:'Playfair Display',Georgia,serif;font-size:1.85rem}.stat-label{color:var(--muted);font-size:.72rem}
        .testimonial{background:var(--green-dark);color:#fff}.quote-mark{color:var(--gold);font-family:Georgia,serif;font-size:4.5rem;line-height:.8}.testimonial blockquote{max-width:760px;margin:1.25rem auto;font-size:clamp(1.25rem,2.4vw,1.8rem);line-height:1.6}.testimonial .attribution{color:rgba(255,255,255,.68);font-size:.8rem}.cta{position:relative;overflow:hidden;background:#efe8d8}.cta:after{position:absolute;top:-80px;right:-40px;width:330px;height:330px;border:1px solid rgba(49,87,75,.14);border-radius:50%;content:'';box-shadow:0 0 0 38px rgba(49,87,75,.035),0 0 0 76px rgba(49,87,75,.025)}
        .footer{background:#192d29;color:#f4f3ed}.footer a{color:rgba(244,243,237,.72)}.footer a:hover{color:#e1c98f}.footer-muted{color:rgba(244,243,237,.58);font-size:.82rem;line-height:1.8}.footer-heading{margin-bottom:1rem;color:#e1c98f;font-size:.7rem;font-weight:700;letter-spacing:.14em;text-transform:uppercase}.footer-links{display:grid;gap:.7rem;font-size:.82rem}.footer-bottom{border-top:1px solid rgba(255,255,255,.13);color:rgba(244,243,237,.52);font-size:.72rem}
        @media(max-width:767.98px){.hero{min-height:560px}.hero:before{background-position:58% center}.hero-content{padding-top:2rem;padding-bottom:4.5rem}.search-wrap{margin-top:-2rem}.section{padding:4.25rem 0}.story-image{min-height:330px}.story-copy{padding:2.5rem 1.5rem}.neighborhood-card{min-height:290px}}
    </style>
</head>
<body>
    <div class="announcement py-2 text-center">A better way to find home in Morocco <span class="mx-2">·</span> <a href="#properties">Explore our latest listings</a></div>

    <nav class="navbar navbar-expand-lg sticky-top border-bottom border-light-subtle py-3" aria-label="Main navigation">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#home" aria-label="Darna home"><span class="brand-mark" aria-hidden="true">د</span> DARNA</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav mx-auto my-3 my-lg-0 gap-lg-3">
                    <li class="nav-item"><a class="nav-link" href="#properties">Properties</a></li>
                    <li class="nav-item"><a class="nav-link" href="#neighborhoods">Neighborhoods</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">About Darna</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                </ul>
                @guest
                    <div class="d-flex align-items-center gap-2 mt-3 mt-lg-0">
                        <a class="nav-link" href="{{ route('login') }}">Sign in</a>
                        <a class="btn btn-darna btn-sm" href="{{ route('register') }}">Create account</a>
                    </div>
                @else
                    <div class="d-flex align-items-center gap-2 mt-3 mt-lg-0">
                        <a class="btn btn-darna btn-sm" href="{{ route('dashboard') }}">Dashboard</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="btn btn-outline-darna btn-sm" type="submit">Sign out</button>
                        </form>
                    </div>
                @endguest
            </div>
        </div>
    </nav>

    <main>
        <section class="hero" id="home" aria-labelledby="hero-title">
            <div class="container hero-content"><div class="row"><div class="col-lg-8 col-xl-7">
                <p class="eyebrow mb-0">A place to belong</p>
                <h1 class="serif" id="hero-title">Find your place in Morocco.</h1>
                <p class="hero-copy mb-4">From sunlit riads to modern city apartments, discover a home that feels like it was always yours.</p>
                <a class="btn btn-light rounded-1 px-4 py-3 fw-semibold" href="#properties">Explore homes <span class="ms-2" aria-hidden="true">→</span></a>
                <p class="hero-note mt-4 mb-0"><span aria-hidden="true">✦</span> Curated with care. Rooted in Morocco.</p>
            </div></div></div>
        </section>

        <section class="search-wrap" aria-label="Find a property"><div class="container">
            <form class="search-panel row g-3 align-items-end" action="{{ route('properties.index') }}" method="get">
                <div class="col-12 col-md-4"><label for="location">Where</label><select class="form-select" id="location" name="city"><option value="">All locations</option><option>Tunis</option><option>Sousse</option><option>Nabeul</option><option>Sfax</option><option>Djerba</option></select></div>
                <div class="col-6 col-md-3"><label for="property-type">Property type</label><select class="form-select" id="property-type" name="type"><option value="">Any type</option><option value="apartment">Apartment</option><option value="house">House</option><option value="villa">Villa</option><option value="land">Land</option><option value="commercial">Commercial</option></select></div>
                <div class="col-6 col-md-3"><label for="intent">I want to</label><select class="form-select" id="intent" name="transaction_type"><option value="">Any</option><option value="sale">Buy</option><option value="rent">Rent</option></select></div>
                <div class="col-12 col-md-2 d-grid"><button class="btn btn-darna" type="submit">Find a home</button></div>
            </form>
        </div></section>

        <section class="section" id="properties" aria-labelledby="properties-title"><div class="container">
            <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3 mb-4 mb-lg-5">
                <div><p class="section-kicker mb-0">A few good places</p><h2 class="section-title serif" id="properties-title">Homes worth coming home to</h2></div>
                <a class="text-link" href="#contact">View all properties <span class="ms-1" aria-hidden="true">→</span></a>
            </div>
            <div class="row g-4">
                @forelse ($featuredProperties as $property)
                    <div class="col-md-6 col-lg-4"><article class="property-card">
                        <div class="property-image"><div class="h-100 d-flex align-items-center justify-content-center bg-light"><span class="serif fs-2 text-secondary">{{ strtoupper(substr($property->type, 0, 1)) }}</span></div><span class="badge-soft">{{ $property->transaction_type === 'rent' ? 'For rent' : 'For sale' }}</span></div>
                        <div class="property-body"><p class="property-location mb-0">{{ $property->city }}</p><h3 class="property-title">{{ $property->title }}</h3>
                            <div class="property-meta" aria-label="Property details"><span>{{ ucfirst($property->type) }}</span><span>{{ $property->surface }} m²</span><span>{{ $property->bedrooms ?? '—' }} beds</span><span>{{ $property->bathrooms ?? '—' }} baths</span></div>
                            <div class="property-footer"><p class="property-price mb-0">{{ number_format((float) $property->price, 2) }} TND</p><a class="text-link" href="{{ route('properties.show', $property) }}">Details <span aria-hidden="true">→</span></a></div>
                        </div>
                    </article></div>
                @empty
                    <div class="col-12 text-center"><p class="text-muted">No available properties yet.</p></div>
                @endforelse
            </div>
        </div></section>

        <section class="section pt-0" id="neighborhoods" aria-labelledby="neighborhoods-title"><div class="container">
            <div class="text-center mb-4 mb-lg-5"><p class="section-kicker mb-0">Get to know the feeling</p><h2 class="section-title serif" id="neighborhoods-title">A neighborhood for every story</h2><p class="section-intro">Every city has its own rhythm. Find the corner of Morocco that feels most like you.</p></div>
            <div class="row g-3">
                <div class="col-md-6 col-lg-4"><a class="neighborhood-card d-block" href="#properties" aria-label="Explore homes in Marrakech"><img src="https://images.unsplash.com/photo-1597212618440-806262de4f6b?auto=format&fit=crop&w=900&q=80" alt="Terracotta rooftops in Marrakech" loading="lazy"><div class="neighborhood-info"><small>Red city · 24 homes</small><h3 class="serif">Marrakech</h3></div></a></div>
                <div class="col-md-6 col-lg-4"><a class="neighborhood-card d-block" href="#properties" aria-label="Explore homes in Casablanca"><img src="https://images.unsplash.com/photo-1577147443647-81856d5151af?auto=format&fit=crop&w=900&q=80" alt="The Hassan II Mosque and Atlantic coast in Casablanca" loading="lazy"><div class="neighborhood-info"><small>By the Atlantic · 18 homes</small><h3 class="serif">Casablanca</h3></div></a></div>
                <div class="col-md-6 col-lg-4"><a class="neighborhood-card d-block" href="#properties" aria-label="Explore homes in Rabat"><img src="https://images.unsplash.com/photo-1516483638261-f4dbaf036963?auto=format&fit=crop&w=900&q=80" alt="Historic blue and white architecture in a Moroccan city" loading="lazy"><div class="neighborhood-info"><small>Calm by the river · 12 homes</small><h3 class="serif">Rabat</h3></div></a></div>
            </div>
        </div></section>

        <section class="story-section" id="about" aria-labelledby="about-title"><div class="row g-0 align-items-stretch">
            <div class="col-lg-6 story-image" role="img" aria-label="A calm, light-filled living space"></div>
            <div class="col-lg-6 d-flex align-items-center"><div class="story-copy">
                <p class="section-kicker mb-0">More than a house</p><h2 class="section-title serif mb-3" id="about-title">A little more heart in finding home.</h2>
                <p>Home is more than an address. It's the morning light, the neighbor who knows your name, and the feeling that you are exactly where you belong.</p>
                <p>We know these streets, these cities, and the people who make them special. Our local team is here to make your next move feel a little less like a search and a lot more like a beginning.</p>
                <a class="btn btn-outline-darna mt-2" href="#contact">Get to know us <span class="ms-2" aria-hidden="true">→</span></a>
                <div class="row g-3 mt-4 pt-3 border-top"><div class="col-4"><div class="stat-number">12+</div><div class="stat-label">years in Morocco</div></div><div class="col-4"><div class="stat-number">850</div><div class="stat-label">happy homecomings</div></div><div class="col-4"><div class="stat-number">6</div><div class="stat-label">cities, one team</div></div></div>
            </div></div>
        </div></section>

        <section class="testimonial section text-center" aria-label="Client testimonial"><div class="container">
            <p class="eyebrow mb-0">A note from a new neighbor</p><div class="quote-mark" aria-hidden="true">“</div>
            <blockquote class="serif">“Darna made a big move feel like the most natural thing in the world. We didn't just find a riad — we found our people.”</blockquote>
            <p class="attribution mb-0">Leila &amp; Adam <span class="mx-2">·</span> Marrakech homeowners</p>
        </div></section>

        <section class="cta section text-center" id="contact" aria-labelledby="contact-title"><div class="container position-relative" style="z-index:1">
            <p class="section-kicker mb-0">Your next chapter starts here</p><h2 class="section-title serif" id="contact-title">Shall we find your Darna?</h2>
            <p class="section-intro mb-4">Tell us what home looks like for you. We'll help you find it.</p><a class="btn btn-darna" href="mailto:hello@darna.ma">Start a conversation <span class="ms-2" aria-hidden="true">→</span></a>
        </div></section>
    </main>

    <footer class="footer pt-5"><div class="container">
        <div class="row g-4 pb-5">
            <div class="col-lg-5 pe-lg-5"><a class="navbar-brand d-inline-flex align-items-center text-white mb-3" href="#home"><span class="brand-mark text-white">د</span> DARNA</a><p class="footer-muted mb-0">Thoughtful homes, local knowledge, and a warm welcome. We're here to help you find your place in Morocco.</p></div>
            <div class="col-6 col-lg-2"><h2 class="footer-heading">Explore</h2><div class="footer-links"><a href="#properties">Properties</a><a href="#neighborhoods">Neighborhoods</a><a href="#about">Our story</a></div></div>
            <div class="col-6 col-lg-2"><h2 class="footer-heading">Find us</h2><div class="footer-links"><a href="mailto:hello@darna.ma">hello@darna.ma</a><a href="tel:+212520000000">+212 520 00 00 00</a><span class="footer-muted">Marrakech · Casablanca · Rabat</span></div></div>
            <div class="col-lg-3"><h2 class="footer-heading">Come say hello</h2><p class="footer-muted mb-0">We'd love to hear what you're looking for. Our local advisors are just a message away.</p></div>
        </div>
        <div class="footer-bottom d-flex flex-column flex-sm-row justify-content-between gap-2 py-3"><span>© {{ date('Y') }} Darna Realty. Made with care in Morocco.</span><span>Every good story begins at home.</span></div>
    </div></footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
