<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>YungTech Co. | Web Dev & Design</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Syne:wght@300;400;600&family=JetBrains+Mono:wght@300;400&display=swap"
        rel="stylesheet" />
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" />

    <!-- Favicon Setup -->
    <link rel="icon" type="image/svg+xml" href="favicon.svg" />
    <link rel="stylesheet" href="style.css" />
    <!-- EmailJS SDK -->
    <script src="https://cdn.jsdelivr.net/npm/@emailjs/browser@4/dist/email.min.js"></script>
</head>

<body>
    <div class="cursor" id="cursor"></div>
    <div class="cursor-trail" id="cursorTrail"></div>

    <nav id="navbar">
        <a
            href="#"
            class="nav-logo"
            onclick="
          showPage('home');
          return false;
        ">
            <svg
                xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 148 44"
                height="45"
                aria-label="YungTech Co.">
                <defs>
                    <linearGradient id="nlcg" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#00f5ff" />
                        <stop offset="100%" stop-color="#00a8b5" />
                    </linearGradient>
                    <linearGradient id="nlpg" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#bf00ff" />
                        <stop offset="100%" stop-color="#7000aa" />
                    </linearGradient>
                </defs>
                <!-- Hex icon -->
                <polygon
                    points="22,2 38,11 38,29 22,38 6,29 6,11"
                    fill="#0d1f30"
                    stroke="#00f5ff"
                    stroke-width="1.2" />
                <!-- Y left arm -->
                <line
                    x1="13"
                    y1="13"
                    x2="22"
                    y2="23"
                    stroke="url(#nlcg)"
                    stroke-width="3"
                    stroke-linecap="round" />
                <!-- Y right arm -->
                <line
                    x1="31"
                    y1="13"
                    x2="22"
                    y2="23"
                    stroke="url(#nlcg)"
                    stroke-width="3"
                    stroke-linecap="round" />
                <!-- Y stem -->
                <line
                    x1="22"
                    y1="23"
                    x2="22"
                    y2="33"
                    stroke="url(#nlpg)"
                    stroke-width="3"
                    stroke-linecap="round" />
                <!-- Dots -->
                <circle cx="13" cy="13" r="2" fill="#00f5ff" />
                <circle cx="31" cy="13" r="2" fill="#00f5ff" />
                <circle cx="22" cy="23" r="2.8" fill="#ffffff" fill-opacity="0.95" />
                <circle cx="22" cy="33" r="2" fill="#bf00ff" />
                <!-- Wordmark -->
                <text
                    x="48"
                    y="23"
                    font-family="'Orbitron', 'Courier New', monospace"
                    font-size="14"
                    font-weight="900"
                    letter-spacing="1.5"
                    fill="url(#nlcg)">
                    YUNGTECH
                </text>
                <text
                    x="48"
                    y="36"
                    font-family="'Orbitron', 'Courier New', monospace"
                    font-size="9"
                    font-weight="700"
                    letter-spacing="4"
                    fill="#bf00ff">
                    Co.
                </text>
            </svg>
        </a>
        <!-- <a
        href="#"
        class="nav-logo"
        onclick="
          showPage('home');
          return false;
        "
        >YUNG<span>TECH</span> Co.</a
      > -->
        <ul class="nav-links" id="navLinks">
            <li>
                <a
                    href="#"
                    onclick="
              showPage('home');
              return false;
            ">Home</a>
            </li>
            <li>
                <a
                    href="#"
                    onclick="
              showPage('about');
              return false;
            ">About</a>
            </li>
            <li>
                <a
                    href="#"
                    onclick="
              showPage('services');
              return false;
            ">Services</a>
            </li>
            <li>
                <a
                    href="#"
                    onclick="
              showPage('contact');
              return false;
            ">Contact</a>
            </li>
        </ul>
        <div class="nav-toggle" id="navToggle" onclick="toggleNav()">
            <span></span><span></span><span></span>
        </div>
    </nav>

    <!-- HOME -->
    <div id="home" class="page active">
        <section
            style="
          min-height: 100vh;
          display: flex;
          align-items: center;
          padding: 8rem 4rem 4rem;
          position: relative;
          overflow: hidden;
        ">
            <div class="home-bg-orb orb1"></div>
            <div class="home-bg-orb orb2"></div>
            <div class="home-bg-orb orb3"></div>
            <div class="home-inner">
                <div class="home-content">
                    <div class="home-tag">Creative digital studio</div>
                    <h1 class="home-headline">
                        Building the<br />
                        <span class="accent-cyan">Future</span> of<br />
                        <span class="accent-purple">Digital</span> Design
                    </h1>
                    <p class="home-sub">
                        We craft high-performance websites, stunning visual identities,
                        and digital experiences that push boundaries. Where accounting
                        precision meets creative code.
                    </p>
                    <div class="btn-group">
                        <a
                            href="#"
                            class="btn-primary"
                            onclick="
                  showPage('services');
                  return false;
                ">View Our Work</a>
                        <a
                            href="#"
                            class="btn-ghost"
                            onclick="
                  showPage('contact');
                  return false;
                ">Get In Touch</a>
                    </div>
                </div>
                <div class="home-stats">
                    <div class="stat-card">
                        <span class="stat-num">30+</span>
                        <span class="stat-label">Projects Done</span>
                    </div>
                    <div class="stat-card">
                        <span class="stat-num">3+</span>
                        <span class="stat-label">Years Active</span>
                    </div>
                    <div class="stat-card">
                        <span class="stat-num">100%</span>
                        <span class="stat-label">Client Satisfaction</span>
                    </div>
                </div>
            </div>
            <div class="scroll-hint hide">
                <span>Scroll</span>
                <div class="scroll-line">
                    <i class="bi bi-arrow-down"></i>
                </div>
            </div>
        </section>

        <!-- Marquee strip -->
        <div
            style="
          border-top: 1px solid var(--glass-border);
          border-bottom: 1px solid var(--glass-border);
          overflow: hidden;
          padding: 0.9rem 0;
          background: rgba(0, 245, 255, 0.02);
          position: relative;
          z-index: 1;
        ">
            <div
                style="
            display: flex;
            gap: 3rem;
            animation: marquee 20s linear infinite;
            white-space: nowrap;
            width: max-content;
          ">
                <span
                    style="
              font-family: var(--font-mono);
              font-size: 0.7rem;
              letter-spacing: 0.3em;
              color: var(--text-muted);
              text-transform: uppercase;
            ">Web Development</span>
                <span style="color: var(--neon-cyan)">✦</span>
                <span
                    style="
              font-family: var(--font-mono);
              font-size: 0.7rem;
              letter-spacing: 0.3em;
              color: var(--text-muted);
              text-transform: uppercase;
            ">Graphic Design</span>
                <span style="color: var(--neon-purple)">✦</span>
                <span
                    style="
              font-family: var(--font-mono);
              font-size: 0.7rem;
              letter-spacing: 0.3em;
              color: var(--text-muted);
              text-transform: uppercase;
            ">Brand Identity</span>
                <span style="color: var(--neon-green)">✦</span>
                <span
                    style="
              font-family: var(--font-mono);
              font-size: 0.7rem;
              letter-spacing: 0.3em;
              color: var(--text-muted);
              text-transform: uppercase;
            ">UI/UX Design</span>
                <span style="color: var(--neon-pink)">✦</span>
                <span
                    style="
              font-family: var(--font-mono);
              font-size: 0.7rem;
              letter-spacing: 0.3em;
              color: var(--text-muted);
              text-transform: uppercase;
            ">Digital Strategy</span>
                <span style="color: var(--neon-cyan)">✦</span>
                <span
                    style="
              font-family: var(--font-mono);
              font-size: 0.7rem;
              letter-spacing: 0.3em;
              color: var(--text-muted);
              text-transform: uppercase;
            ">Web Development</span>
                <span style="color: var(--neon-purple)">✦</span>
                <span
                    style="
              font-family: var(--font-mono);
              font-size: 0.7rem;
              letter-spacing: 0.3em;
              color: var(--text-muted);
              text-transform: uppercase;
            ">Graphic Design</span>
                <span style="color: var(--neon-green)">✦</span>
                <span
                    style="
              font-family: var(--font-mono);
              font-size: 0.7rem;
              letter-spacing: 0.3em;
              color: var(--text-muted);
              text-transform: uppercase;
            ">Brand Identity</span>
                <span style="color: var(--neon-pink)">✦</span>
                <span
                    style="
              font-family: var(--font-mono);
              font-size: 0.7rem;
              letter-spacing: 0.3em;
              color: var(--text-muted);
              text-transform: uppercase;
            ">UI/UX Design</span>
                <span style="color: var(--neon-cyan)">✦</span>
            </div>
        </div>
        <style>
            @keyframes marquee {
                from {
                    transform: translateX(0);
                }

                to {
                    transform: translateX(-50%);
                }
            }
        </style>
    </div>

    <!-- ABOUT -->
    <div id="about" class="page">
        <section
            style="
          min-height: 100vh;
          padding: 8rem 4rem 4rem;
          position: relative;
          overflow: hidden;
        ">
            <div class="home-bg-orb orb2" style="opacity: 0.5"></div>
            <span class="section-eyebrow reveal">// About Us</span>
            <h2 class="section-title reveal">
                The Mind
                <span
                    style="
              color: var(--neon-cyan);
              text-shadow: 0 0 20px var(--neon-cyan);
            ">Behind</span><br />the Code
            </h2>

            <div class="about-grid">
                <div>
                    <div class="about-avatar-wrap reveal">
                        <div class="about-avatar">
                            <img src="./images/avatar.png"
                                alt="Emmanuel - Founder, YungTech Co."
                                style="
                            width: 100%;
                  height: 100%;
                  object-fit: cover;
                  object-position: center top;
                  display: block;
                  position: relative;
                  
                            " />
                            <!-- <span class="avatar-initials">YT</span> -->
                            <div class="corner-accent tl"></div>
                            <div class="corner-accent tr"></div>
                            <div class="corner-accent bl"></div>
                            <div class="corner-accent br"></div>
                        </div>
                        <div class="about-badge">
                            <span>Status</span>
                            <strong>Available for Projects</strong>
                        </div>
                    </div>

                    <div class="about-tags reveal" style="margin-top: 3rem">
                        <span class="tag">Accounting</span>
                        <span class="tag">Web Dev</span>
                        <span class="tag">UI/UX</span>
                        <span class="tag">Branding</span>
                        <!-- <span class="tag">React</span> -->
                        <span class="tag">Illustrator</span>
                        <span class="tag">Figma</span>
                        <span class="tag">Data-Driven</span>
                    </div>
                </div>

                <div class="about-text">
                    <p class="reveal">
                        Hey, I'm the founder of <strong>YungTech Co.</strong> — a creative
                        studio born from an unusual intersection of disciplines. I'm
                        currently studying <strong>Accounting</strong> at university,
                        where I've developed a deep appreciation for precision, structure,
                        and analytical thinking.
                    </p>
                    <p class="reveal">
                        But numbers alone never told the full story. I found my creative
                        voice in <strong>web development</strong> and
                        <strong>graphic design</strong> — using code and visuals to build
                        experiences that don't just function, they communicate. That
                        combination of financial clarity and design intuition is what
                        makes YungTech Co. different.
                    </p>
                    <p class="reveal">
                        I believe the best digital work is built on both
                        <strong>logic and aesthetics</strong>. Every pixel is intentional.
                        Every line of code serves a purpose. Whether you need a
                        high-converting website, a brand identity that turns heads, or a
                        UI that feels effortless — I bring both hemispheres of thinking to
                        the table.
                    </p>

                    <div class="skills-section reveal">
                        <p class="skills-label">// Technical Proficiency</p>
                        <div class="skill-bar-wrap">
                            <div class="skill-bar-label">
                                <span>Web Development (HTML/CSS/JS/PHP)</span><span>90%</span>
                            </div>
                            <div class="skill-bar-track">
                                <div class="skill-bar-fill" data-width="90"></div>
                            </div>
                        </div>
                        <div class="skill-bar-wrap">
                            <div class="skill-bar-label">
                                <span>Graphic Design (Canva / Photoshop)</span><span>85%</span>
                            </div>
                            <div class="skill-bar-track">
                                <div class="skill-bar-fill" data-width="85"></div>
                            </div>
                        </div>
                        <div class="skill-bar-wrap">
                            <div class="skill-bar-label">
                                <span>UI/UX (Figma / Prototyping)</span><span>80%</span>
                            </div>
                            <div class="skill-bar-track">
                                <div class="skill-bar-fill" data-width="80"></div>
                            </div>
                        </div>
                        <div class="skill-bar-wrap">
                            <div class="skill-bar-label">
                                <span>React / Frontend Frameworks</span><span>20%</span>
                            </div>
                            <div class="skill-bar-track">
                                <div class="skill-bar-fill" data-width="20"></div>
                            </div>
                        </div>
                        <div class="skill-bar-wrap">
                            <div class="skill-bar-label">
                                <span>Brand Strategy</span><span>78%</span>
                            </div>
                            <div class="skill-bar-track">
                                <div class="skill-bar-fill" data-width="78"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- SERVICES -->
    <div id="services" class="page">
        <section
            style="
          min-height: 100vh;
          padding: 8rem 4rem 4rem;
          position: relative;
          overflow: hidden;
        ">
            <div class="home-bg-orb orb1" style="opacity: 0.5"></div>
            <span class="section-eyebrow reveal">// What We Do</span>
            <h2 class="section-title reveal">
                Services &amp;<br /><span
                    style="
              color: var(--neon-green);
              text-shadow: 0 0 20px var(--neon-green);
            ">Capabilities</span>
            </h2>
            <p class="services-intro reveal">
                From concept to launch, we handle the full spectrum of digital
                creation. Three-plus years of blending technical skill with creative
                vision — delivered with the precision of someone who also understands
                the numbers.
            </p>

            <div class="services-grid">
                <div class="service-card reveal">
                    <span class="service-num">01</span>
                    <span class="service-icon">⬡</span>
                    <div class="service-name">Web Development</div>
                    <p class="service-desc">
                        Responsive, performant websites and web apps. Clean code, fast
                        load times, SEO-ready structure. Built with modern HTML, CSS,
                        JavaScript and React.
                    </p>
                </div>
                <div class="service-card reveal">
                    <span class="service-num">02</span>
                    <span class="service-icon">◈</span>
                    <div class="service-name">Graphic Design</div>
                    <p class="service-desc">
                        Logos, posters, social media kits, and print materials. Every
                        visual crafted to communicate the right message to the right
                        audience.
                    </p>
                </div>
                <div class="service-card reveal">
                    <span class="service-num">03</span>
                    <span class="service-icon">⬟</span>
                    <div class="service-name">UI/UX Design</div>
                    <p class="service-desc">
                        Wireframes, prototypes, and pixel-perfect interfaces in Figma.
                        User-centric design that reduces friction and drives engagement.
                    </p>
                </div>
                <div class="service-card reveal">
                    <span class="service-num">04</span>
                    <span class="service-icon">◉</span>
                    <div class="service-name">Brand Identity</div>
                    <p class="service-desc">
                        Full brand packages from naming to style guide. We build visual
                        systems that are cohesive, memorable, and built to scale.
                    </p>
                </div>
            </div>

            <!-- Projects -->
            <span class="projects-label reveal">// Sample Projects</span>
            <div class="projects-grid">
                <div class="project-card reveal">
                    <div class="project-thumb">
                        <span
                            style="
                  font-size: 3rem;
                  filter: drop-shadow(0 0 20px var(--neon-cyan));
                ">🌿</span>
                        <span class="project-thumb-label">Event Venue</span>
                    </div>
                    <div class="project-info">
                        <div class="project-title">Pier 24 & Urban Garden — Event Venue Website</div>
                        <p class="project-desc">
                            Elegant website for a premium outdoor event garden. Features venue
                            showcase, booking enquiry, gallery, and responsive design built
                            for a seamless client experience.
                        </p>
                        <div class="project-tech">
                            <span class="tech-pill">HTML</span>
                            <span class="tech-pill">CSS</span>
                            <span class="tech-pill">JavaScript</span>
                            <span class="tech-pill">PHP</span>
                        </div>
                        <a
                            href="https://pier24garden.gt.tc/"
                            target="_blank"
                            rel="noopener noreferrer"
                            style="
                display: inline-block;
                margin-top: 0.8rem;
                font-family: var(--font-mono);
                font-size: 0.68rem;
                letter-spacing: 0.12em;
                color: var(--neon-cyan);
                text-decoration: none;
                text-transform: uppercase;
                border-bottom: 1px solid rgba(0,245,255,0.3);
                padding-bottom: 2px;
                transition: border-color 0.3s, color 0.3s;
              "
                            onmouseover="this.style.borderColor='var(--neon-cyan)'"
                            onmouseout="this.style.borderColor='rgba(0,245,255,0.3)'">View Live Site →</a>
                    </div>
                </div>
                <div class="project-card reveal">
                    <div class="project-thumb">
                        <span
                            style="
                  font-size: 3rem;
                  filter: drop-shadow(0 0 20px var(--neon-purple));
                ">🎨</span>
                        <span class="project-thumb-label">Brand Identity</span>
                    </div>
                    <div class="project-info">
                        <div class="project-title">Lumis Creative — Brand Rebrand</div>
                        <p class="project-desc">
                            Complete visual identity overhaul. Logo, typography system,
                            colour palette, stationery, and social media templates.
                        </p>
                        <div class="project-tech">
                            <span
                                class="tech-pill"
                                style="
                    border-color: rgba(191, 0, 255, 0.3);
                    color: rgba(191, 0, 255, 0.8);
                    background: rgba(191, 0, 255, 0.07);
                  ">Illustrator</span>
                            <span
                                class="tech-pill"
                                style="
                    border-color: rgba(191, 0, 255, 0.3);
                    color: rgba(191, 0, 255, 0.8);
                    background: rgba(191, 0, 255, 0.07);
                  ">Photoshop</span>
                            <span
                                class="tech-pill"
                                style="
                    border-color: rgba(191, 0, 255, 0.3);
                    color: rgba(191, 0, 255, 0.8);
                    background: rgba(191, 0, 255, 0.07);
                  ">Figma</span>
                        </div>
                    </div>
                </div>
                <div class="project-card reveal">
                    <div class="project-thumb">
                        <span
                            style="
                  font-size: 3rem;
                  filter: drop-shadow(0 0 20px var(--neon-green));
                ">📸</span>
                        <span class="project-thumb-label">Social Media</span>
                    </div>
                    <div class="project-info">
                        <div class="project-title">UrbanGarden Insta — Social Platform</div>
                        <p class="project-desc">
                            Instagram-inspired social media web app for urban gardening
                            enthusiasts. Features a photo feed, post interactions, and a
                            clean mobile-first UI.
                        </p>
                        <div class="project-tech">
                            <span
                                class="tech-pill"
                                style="
                    border-color: rgba(0, 255, 136, 0.3);
                    color: rgba(0, 255, 136, 0.8);
                    background: rgba(0, 255, 136, 0.07);
                  ">HTML</span>
                            <span
                                class="tech-pill"
                                style="
                    border-color: rgba(0, 255, 136, 0.3);
                    color: rgba(0, 255, 136, 0.8);
                    background: rgba(0, 255, 136, 0.07);
                  ">CSS</span>
                            <span
                                class="tech-pill"
                                style="
                    border-color: rgba(0, 255, 136, 0.3);
                    color: rgba(0, 255, 136, 0.8);
                    background: rgba(0, 255, 136, 0.07);
                  ">JavaScript</span>
                            <span
                                class="tech-pill"
                                style="
                    border-color: rgba(0, 255, 136, 0.3);
                    color: rgba(0, 255, 136, 0.8);
                    background: rgba(0, 255, 136, 0.07);
                  ">PHP</span>
                        </div>
                        <a
                            href="https://urbangardeninsta.gt.tc/?i=1"
                            target="_blank"
                            rel="noopener noreferrer"
                            style="
                display: inline-block;
                margin-top: 0.8rem;
                font-family: var(--font-mono);
                font-size: 0.68rem;
                letter-spacing: 0.12em;
                color: var(--neon-green);
                text-decoration: none;
                text-transform: uppercase;
                border-bottom: 1px solid rgba(0,255,136,0.3);
                padding-bottom: 2px;
                transition: border-color 0.3s;
              "
                            onmouseover="this.style.borderColor='var(--neon-green)'"
                            onmouseout="this.style.borderColor='rgba(0,255,136,0.3)'">View Live Site →</a>
                    </div>
                </div>
            </div>

            <!-- Timeline -->
            <div class="exp-section">
                <span class="exp-title reveal">// Experience Timeline</span>
                <div class="timeline reveal">
                    <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <div class="timeline-year">2022 — Present</div>
                        <div class="timeline-role">
                            Founder & Lead Designer — YungTech Co.
                        </div>
                        <p class="timeline-desc">
                            Building websites, brand identities, and digital products for
                            clients across Nigeria and beyond. Combining design thinking
                            with analytical rigour from accounting studies.
                        </p>
                    </div>
                    <div class="timeline-item">
                        <div
                            class="timeline-dot"
                            style="
                  background: var(--neon-purple);
                  box-shadow: 0 0 12px var(--neon-purple);
                "></div>
                        <div class="timeline-year" style="color: var(--neon-purple)">
                            2021 — 2022
                        </div>
                        <div class="timeline-role">Freelance Graphic Designer</div>
                        <p class="timeline-desc">
                            Designed logos, social media content, and print materials for
                            small businesses and startups. Built a client base of 20+
                            through referrals.
                        </p>
                    </div>
                    <div class="timeline-item">
                        <div
                            class="timeline-dot"
                            style="
                  background: var(--neon-green);
                  box-shadow: 0 0 12px var(--neon-green);
                "></div>
                        <div class="timeline-year" style="color: var(--neon-green)">
                            2020 — 2021
                        </div>
                        <div class="timeline-role">Self-taught Web Developer</div>
                        <p class="timeline-desc">
                            Completed intensive self-study in HTML, CSS, JavaScript, and
                            design tools. Built first portfolio projects and open-source
                            contributions.
                        </p>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- CONTACT -->
    <div id="contact" class="page">
        <section
            style="
          min-height: 100vh;
          padding: 8rem 4rem 4rem;
          position: relative;
          overflow: hidden;
        ">
            <div class="home-bg-orb orb3" style="opacity: 0.7"></div>
            <span class="section-eyebrow reveal">// Let's Talk</span>
            <h2 class="section-title reveal">
                Start a
                <span
                    style="
              color: var(--neon-pink);
              text-shadow: 0 0 20px var(--neon-pink);
            ">Project</span>
            </h2>

            <div class="contact-grid">
                <div>
                    <p
                        class="reveal"
                        style="
                color: var(--text-muted);
                line-height: 1.9;
                margin-bottom: 2.5rem;
                font-size: 1rem;
              ">
                        Ready to build something that stands out? Whether it's a website,
                        a brand identity, or a full digital presence — I'd love to hear
                        what you're working on.
                    </p>

                    <div class="contact-info-block">
                        <div class="contact-method reveal">
                            <span class="contact-icon">📧</span>
                            <div>
                                <div class="contact-method-label">Email</div>
                                <div class="contact-method-value">emmyyung245@gmail.com</div>
                            </div>
                        </div>
                        <div class="contact-method reveal">
                            <span class="contact-icon">📱</span>
                            <div>
                                <div class="contact-method-label">WhatsApp / Phone</div>
                                <div class="contact-method-value">+234 813 596 1715</div>
                            </div>
                        </div>
                        <div class="contact-method reveal">
                            <span class="contact-icon">📍</span>
                            <div>
                                <div class="contact-method-label">Location</div>
                                <div class="contact-method-value">
                                    Lagos, Nigeria (Available Remotely)
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="reveal" style="margin-top: 2rem">
                        <p
                            style="
                  font-family: var(--font-mono);
                  font-size: 0.68rem;
                  letter-spacing: 0.15em;
                  color: var(--text-muted);
                  text-transform: uppercase;
                  margin-bottom: 1rem;
                ">
                            // Response time
                        </p>
                        <div style="display: flex; align-items: center; gap: 0.8rem">
                            <div
                                style="
                    width: 8px;
                    height: 8px;
                    background: var(--neon-green);
                    border-radius: 50%;
                    box-shadow: 0 0 10px var(--neon-green);
                    animation: pulse 2s infinite;
                  "></div>
                            <span
                                style="
                    font-family: var(--font-mono);
                    font-size: 0.8rem;
                    color: var(--neon-green);
                  ">Usually within 24 hours</span>
                        </div>
                    </div>
                </div>

                <div class="reveal">
                    <div class="contact-form" id="contactForm">
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">First Name</label>
                                <input
                                    type="text"
                                    id="firstName"
                                    name="first_name"
                                    class="form-input"
                                    placeholder="e.g. Chidi"
                                    required />
                            </div>
                            <div class="form-group">
                                <label class="form-label">Last Name</label>
                                <input
                                    type="text"
                                    id="lastName"
                                    name="last_name"
                                    class="form-input"
                                    placeholder="e.g. Nwosu"
                                    required />
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Email Address</label>
                            <input
                                type="email"
                                id="emailAddr"
                                name="email"
                                class="form-input"
                                placeholder="you@example.com"
                                required />
                        </div>
                        <div class="form-group">
                            <label class="form-label">Service Needed</label>
                            <select class="form-select" id="service" name="service">
                                <option value="">Select a service...</option>
                                <option>Web Development</option>
                                <option>Graphic Design</option>
                                <option>UI/UX Design</option>
                                <option>Brand Identity</option>
                                <option>Full Package</option>
                                <option>Other / Consultation</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Budget Range</label>
                            <select class="form-select" id="budget" name="budget">
                                <option value="">Select a range...</option>
                                <option>Under ₦80,000</option>
                                <option>₦80,000 – ₦150,000</option>
                                <option>₦150,000 – ₦500,000</option>
                                <option>₦500,000+</option>
                                <option>Let's discuss</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Tell Us About Your Project</label>
                            <textarea
                                class="form-textarea"
                                id="message"
                                name="message"
                                required
                                placeholder="Describe what you're building, your goals, and any specific requirements..."></textarea>
                        </div>
                        <button class="form-submit" id="submitBtn" onclick="submitForm(event)">
                            Send Message →
                        </button>
                        <div class="form-success" id="formSuccess"></div>
                        <div class="form-error" id="formError"></div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <footer>
        <!-- <div class="footer-brand">YUNGTECH Co.</div> -->
        <div class="footer-brand">
            <svg
                xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 148 44"
                height="32"
                aria-label="YungTech Co.">
                <defs>
                    <linearGradient id="flcg" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#00f5ff" />
                        <stop offset="100%" stop-color="#00a8b5" />
                    </linearGradient>
                    <linearGradient id="flpg" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#bf00ff" />
                        <stop offset="100%" stop-color="#7000aa" />
                    </linearGradient>
                </defs>
                <polygon
                    points="22,2 38,11 38,29 22,38 6,29 6,11"
                    fill="#0d1f30"
                    stroke="#00f5ff"
                    stroke-width="1.2" />
                <line
                    x1="13"
                    y1="13"
                    x2="22"
                    y2="23"
                    stroke="url(#flcg)"
                    stroke-width="3"
                    stroke-linecap="round" />
                <line
                    x1="31"
                    y1="13"
                    x2="22"
                    y2="23"
                    stroke="url(#flcg)"
                    stroke-width="3"
                    stroke-linecap="round" />
                <line
                    x1="22"
                    y1="23"
                    x2="22"
                    y2="33"
                    stroke="url(#flpg)"
                    stroke-width="3"
                    stroke-linecap="round" />
                <circle cx="13" cy="13" r="2" fill="#00f5ff" />
                <circle cx="31" cy="13" r="2" fill="#00f5ff" />
                <circle cx="22" cy="23" r="2.8" fill="#ffffff" fill-opacity="0.95" />
                <circle cx="22" cy="33" r="2" fill="#bf00ff" />
                <text
                    x="48"
                    y="23"
                    font-family="'Orbitron','Courier New',monospace"
                    font-size="14"
                    font-weight="900"
                    letter-spacing="1.5"
                    fill="url(#flcg)">
                    YUNGTECH
                </text>
                <text
                    x="48"
                    y="36"
                    font-family="'Orbitron','Courier New',monospace"
                    font-size="9"
                    font-weight="700"
                    letter-spacing="4"
                    fill="#bf00ff">
                    Co.
                </text>
            </svg>
        </div>
        <div class="footer-copy">© <?php echo date("Y"); ?> YungTech Co. All rights reserved.</div>
        <div class="footer-socials">
            <a href="https://x.com/emmy_ogah" class="footer-social">Twitter</a>
            <a href="https://wa.me/2349156337349" class="footer-social">Whatsapp</a>
            <a href="#" class="footer-social">LinkedIn</a>
            <a href="https://github.com/YungTech-oe" class="footer-social">GitHub</a>
        </div>
    </footer>

    <script src="index.js"></script>
</body>

</html>