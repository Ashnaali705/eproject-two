<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>About Us — [Your Shop Name]</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Marcellus&family=Roboto:wght@300;400;500;700&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --bg: #f7f8fb;
            --card: #ffffff;
            --accent: #b0adac;
            --accent-2: #212529;
            --muted: #6b7280;
            --glass: rgba(255, 255, 255, 0.6);
            --focus-border: rgba(221, 224, 224, 0.25);
            --max-width: 1100px;
        }

        * {
            box-sizing: border-box
        }

        html,
        body {
            height: 100%
        }

        body {
            margin: 0;
            font-family: "Roboto", sans-serif;
            background: radial-gradient(1200px 600px at 10% 10%, rgba(42, 157, 143, 0.06), transparent),
                radial-gradient(900px 400px at 90% 90%, rgba(231, 111, 81, 0.04), transparent),
                var(--bg);
            color: #111827;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            line-height: 1.5;
            padding: 32px 18px;
        }

        .wrap {
            max-width: var(--max-width);
            margin: 0 auto;
        }

        .hero {
            display: grid;
            grid-template-columns: 1fr 420px;
            gap: 28px;
            align-items: center;
            margin-bottom: 28px;
        }

        @media (max-width:900px) {
            .hero {
                grid-template-columns: 1fr;
                text-align: center
            }
        }

        .brand {
            padding: 28px;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.8), rgba(255, 255, 255, 0.6));
            border-radius: 14px;
            box-shadow: 0 6px 20px rgba(16, 24, 40, 0.06);
            backdrop-filter: blur(6px);
        }

        .brand h1 {
            margin: 0 0 6px 0;
            font-family: "Marcellus", serif;
            font-size: 34px;
            letter-spacing: .6px;
            color: #0f172a;
        }

        .brand p.lead {
            margin: 0;
            color: var(--muted);
            font-weight: 500;
        }

        .card {
            background: var(--card);
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(16, 24, 40, 0.06);
        }

        .contact-quick {
            display: flex;
            flex-direction: column;
            gap: 10px
        }

        .contact-quick a {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            padding: 10px 14px;
            border-radius: 10px;
            border: 1px dashed rgba(15, 23, 42, 0.06);
            color: #0f172a;
            font-weight: 500;
            transition: transform .18s ease, box-shadow .18s ease;
        }

        .contact-quick a:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06)
        }

        .about-grid {
            display: grid;
            grid-template-columns: 1fr 360px;
            gap: 26px;
            margin-top: 22px;
        }

        @media (max-width:1000px) {
            .about-grid {
                grid-template-columns: 1fr
            }
        }

        .about-card {
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.99), rgba(255, 255, 255, 0.96));
            border-radius: 12px;
            padding: 26px;
            box-shadow: 0 8px 30px rgba(16, 24, 40, 0.04);
        }

        .about-card h2 {
            font-family: "Marcellus", serif;
            margin: 0 0 8px 0;
            font-size: 26px;
        }

        .about-card p {
            color: var(--muted);
            margin: 0 0 14px 0;
            text-align: justify
        }

        .features {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 12px
        }

        .feature {
            flex: 1 1 150px;
            min-width: 140px;
            background: var(--glass);
            padding: 12px;
            border-radius: 10px;
            text-align: center;
            border: 1px solid rgba(15, 23, 42, 0.03)
        }

        .feature b {
            display: block;
            font-size: 14px
        }

        .feature small {
            color: var(--muted)
        }

        .side-info {
            display: flex;
            flex-direction: column;
            gap: 12px
        }

        .map-placeholder {
            background: linear-gradient(90deg, rgba(42, 157, 143, 0.06), rgba(231, 111, 81, 0.04));
            border-radius: 10px;
            padding: 12px;
            min-height: 160px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--muted);
            font-weight: 500;
        }

        .cta {
            display: flex;
            gap: 12px;
            align-items: center;
            margin-top: 12px;
        }

        .btn {
            display: inline-block;
            background: linear-gradient(135deg, var(--accent), var(--accent-2));
            color: white;
            padding: 12px 18px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            box-shadow: 0 8px 24px rgba(231, 111, 81, 0.12);
            transition: transform .18s ease, filter .18s ease;
        }

        .btn:hover {
            transform: translateY(-4px);
            filter: brightness(1.04)
        }

        .btn.secondary {
            background: transparent;
            color: var(--accent-2);
            border: 1px solid rgba(42, 157, 143, 0.12);
            box-shadow: none;
        }

        .mini-form {
            display: flex;
            flex-direction: column;
            gap: 8px
        }

        .mini-form input,
        .mini-form textarea {
            padding: 10px 12px;
            border-radius: 10px;
            border: 1px solid rgba(15, 23, 42, 0.06);
            outline: none;
            font-size: 15px;
        }

        .mini-form input:focus,
        .mini-form textarea:focus {
            box-shadow: 0 8px 30px var(--focus-border);
            border-color: rgba(42, 157, 143, 0.18);
        }

        .fade-up {
            transform: translateY(18px);
            opacity: 0;
            transition: transform .6s cubic-bezier(.2, .9, .2, 1), opacity .6s ease;
            will-change: transform, opacity;
        }

        .in-view {
            transform: none;
            opacity: 1;
        }

        footer {
            margin-top: 30px;
            color: var(--muted);
            text-align: center;
            font-size: 13px
        }

        .spotlight {
            position: fixed;
            inset: 0;
            display: none;
            align-items: center;
            justify-content: center;
            background: linear-gradient(180deg, rgba(2, 6, 23, 0.35), rgba(2, 6, 23, 0.45));
            z-index: 60;
        }

        .spotlight.show {
            display: flex
        }

        .spotlight .panel {
            background: var(--card);
            padding: 20px 24px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 10px 40px rgba(2, 6, 23, 0.5);
        }

        .spotlight .panel p {
            margin: 0 0 12px 0
        }
    </style>
</head>

<body>
    <div class="wrap" id="page-root">
        <header class="hero">
            <div class="brand fade-up">
                <h1>[Your Shop Name]</h1>
                <p class="lead">Beautiful, high-quality stationery for all ages — every page is a fresh start.</p>

                <div style="margin-top:14px; display:flex; gap:12px; flex-wrap:wrap;">
                    <a class="btn" href="contact.html" id="contactBtn">Contact Us</a>
                    <a class="btn secondary" href="#products">Browse Products</a>
                </div>
            </div>

            <aside class="card fade-up">
                <div class="contact-quick">
                    <a href="tel:+923000000000">📞 Phone: +92 300 0000000</a>
                    <a href="mailto:info@example.com">✉️ Email: info@example.com</a>
                    <div style="display:flex;gap:8px;align-items:center;justify-content:space-between;">
                        <small style="color:var(--muted)">Hours: Mon–Sat, 9:00–18:00</small>
                        <small style="color:var(--muted)">Shipping: Nationwide</small>
                    </div>
                </div>

                <hr style="margin:12px 0; opacity:.06">

                <div class="mini-form">
                    <input placeholder="Your Name" aria-label="name">
                    <input placeholder="Phone or Email" aria-label="contact">
                    <textarea rows="2" placeholder="Message (optional)"></textarea>
                    <a class="btn" href="contact.html">Send</a>
                </div>
            </aside>
        </header>

        <section class="about-grid">
            <article class="about-card fade-up">
                <h2>Who We Are</h2>
                <p>
                    [Your Shop Name] is a small but passionate stationery store that puts quality and creativity first.
                    We make sure that every product — whether it's a notebook, a set of colors, or fine art supplies —
                    is beautiful, durable, and reliable. Our goal is to equip students, artists, and offices with the
                    tools they need to do their best work.
                </p>

                <div class="features">
                    <div class="feature"><b>Quality</b><small>Feel it in every page</small></div>
                    <div class="feature"><b>Affordability</b><small>Budget-friendly options</small></div>
                    <div class="feature"><b>Variety</b><small>From school to pro</small></div>
                    <div class="feature"><b>Support</b><small>Friendly & fast</small></div>
                </div>

                <h3 style="margin-top:14px;font-family:'Marcellus',serif;">Our Story</h3>
                <p>
                    We started six years ago as a small shop. Today, we’ve grown both online and offline — improving
                    our products at every step by listening to our customers’ feedback. Your thoughts matter to us —
                    that’s why we include a small thank-you card with every order.
                </p>
            </article>

            <aside class="side-info fade-up">
                <div class="card map-placeholder" aria-hidden="true">
                    <iframe class="fade-up"
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3620.412192284918!2d67.00113621500204!3d24.860734984054514!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMjTCsDUxJzM4LjYiTiA2N8KwMDAnMDcuNiJF!5e0!3m2!1sen!2s!4v1600000000000!5m2!1sen!2s"></iframe>
                </div>

                <div class="card" style="padding:16px;">
                    <h4 style="margin:0 0 8px 0;font-family:'Marcellus',serif;">Why Choose Us?</h4>
                    <p style="margin:0;color:var(--muted);">Fast delivery, careful packaging, and easy nationwide
                        returns.</p>

                    <div style="margin-top:12px; display:flex; gap:8px;">
                        <a class="btn" href="contact.html">Become a Dealer</a>
                        <a class="btn secondary" href="#faq">FAQ</a>
                    </div>
                </div>
            </aside>
        </section>

        <footer>
            © <span id="year"></span> [Your Shop Name] — creativity & quality combined.
        </footer>
    </div>

    <div class="spotlight" id="spot">
        <div class="panel">
            <p>Ready to get in touch?</p>
            <a class="btn" href="contact.html">Contact Us</a>
            <div style="height:8px"></div>
            <button onclick="toggleSpot(false)" class="btn secondary" style="padding:8px 12px">Close</button>
        </div>
    </div>

    <script>
        document.getElementById('year').textContent = new Date().getFullYear();
        const io = new IntersectionObserver((entries) => {
            entries.forEach(e => {
                if (e.isIntersecting) e.target.classList.add('in-view');
            });
        }, { threshold: 0.12 });
        document.querySelectorAll('.fade-up').forEach(el => {
            io.observe(el);
        });
        const pageRoot = document.getElementById('page-root');
        const spot = document.getElementById('spot');
        function toggleSpot(show) {
            spot.classList.toggle('show', !!show);
            if (show) document.body.style.overflow = 'hidden'; else document.body.style.overflow = '';
        }
        pageRoot.addEventListener('click', (ev) => {
            const interactive = ev.target.closest('a, button, input, textarea, .card, .btn');
            if (!interactive) {
                toggleSpot(true);
            }
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') toggleSpot(false);
        });
    </script>
</body>

</html>