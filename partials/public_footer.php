</div>
<footer class="bg-dark text-light mt-4 pt-4 pb-3">
    <div class="container">
        <div class="row g-3 align-items-start">
            <div class="col-md-5">
                <h5 class="fw-semibold mb-2">University of Technology (UIT), Kolkata</h5>
                <p class="mb-1 small">Plot No. 122, Ring Road, Sector 2, Salt Lake, Kolkata – 700091</p>
                <p class="mb-1 small">Phone: +91 98312 45098</p>
                <p class="mb-1 small">Email: contact@uitkol.in</p>
                <p class="mb-0 small">Office Hours: Mon–Sat, 10:00 AM – 5:00 PM</p>
            </div>
            <div class="col-md-4">
                <h6 class="fw-semibold mb-2">Quick Links</h6>
                <ul class="list-unstyled small mb-0">
                    <li><a class="link-light text-decoration-none" href="<?php echo $activePage === 'home' ? '#about' : '../index.php#about'; ?>">About UIT</a></li>
                    <li><a class="link-light text-decoration-none" href="<?php echo $activePage === 'home' ? '#courses' : '../index.php#courses'; ?>">Courses</a></li>
                    <li><a class="link-light text-decoration-none" href="<?php echo $activePage === 'home' ? '#notices' : '../index.php#notices'; ?>">Latest Notices</a></li>
                    <li><a class="link-light text-decoration-none" href="<?php echo $activePage === 'home' ? '#contact' : '../index.php#contact'; ?>">Contact & Office</a></li>
                </ul>
            </div>
            <div class="col-md-3">
                <h6 class="fw-semibold mb-2">Connect</h6>
                <div class="d-flex gap-3">
                    <a class="link-light" href="#" aria-label="UIT on Facebook"><i class="bi bi-facebook"></i></a>
                    <a class="link-light" href="#" aria-label="UIT on LinkedIn"><i class="bi bi-linkedin"></i></a>
                    <a class="link-light" href="#" aria-label="UIT on X"><i class="bi bi-twitter-x"></i></a>
                </div>
            </div>
        </div>
        <div class="mt-3 border-top border-secondary pt-2 small d-flex justify-content-between flex-wrap">
            <span>© <?php echo date('Y'); ?> University of Technology (UIT), Kolkata</span>
            <span>For official queries, please contact the UIT Administration Office.</span>
        </div>
    </div>
</footer>
<div class="d-md-none fixed-bottom bg-body border-top">
    <div class="container px-0">
        <nav class="nav justify-content-around small py-1">
            <a class="nav-link text-center<?php echo $activePage === 'home' ? ' text-primary' : ''; ?>" href="<?php echo $activePage === 'home' ? '#home' : '../index.php'; ?>">
                <i class="bi bi-house-fill d-block"></i>
                <span>Home</span>
            </a>
            <a class="nav-link text-center" href="<?php echo $activePage === 'home' ? '#courses' : '../index.php#courses'; ?>">
                <i class="bi bi-journal-bookmark d-block"></i>
                <span>Courses</span>
            </a>
            <a class="nav-link text-center" href="<?php echo $activePage === 'home' ? '#notices' : '../index.php#notices'; ?>">
                <i class="bi bi-people d-block"></i>
                <span>Notices</span>
            </a>
            <a class="nav-link text-center" href="<?php echo $activePage === 'home' ? '#contact' : '../index.php#contact'; ?>">
                <i class="bi bi-info-circle d-block"></i>
                <span>Contact</span>
            </a>
        </nav>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
(function () {
    const storedTheme = localStorage.getItem('uit-theme') || 'light';
    document.documentElement.setAttribute('data-bs-theme', storedTheme);

    const toggle = document.getElementById('themeToggle');
    if (toggle) {
        toggle.addEventListener('click', function () {
            const current = document.documentElement.getAttribute('data-bs-theme') === 'dark' ? 'dark' : 'light';
            const next = current === 'light' ? 'dark' : 'light';
            document.documentElement.setAttribute('data-bs-theme', next);
            localStorage.setItem('uit-theme', next);
        });
    }

    // Smooth scrolling with navbar offset
    const nav = document.querySelector('.navbar');
    const navHeight = nav ? nav.offsetHeight : 0;

    const scrollToSection = function (sectionId) {
        const section = document.getElementById(sectionId);
        if (!section) return;
        const top = section.getBoundingClientRect().top + window.pageYOffset - navHeight + 1;
        window.scrollTo({ top, behavior: 'smooth' });
    };

    const navLinks = document.querySelectorAll('a.nav-link[data-section]');
    navLinks.forEach(function (link) {
        link.addEventListener('click', function (e) {
            const href = link.getAttribute('href') || '';
            const hashIndex = href.indexOf('#');
            if (hashIndex === -1) return;
            const sectionId = href.slice(hashIndex + 1);
            if (!sectionId) return;
            e.preventDefault();
            scrollToSection(sectionId);
        });
    });

    const heroScroll = document.querySelector('.hero-scroll-indicator');
    if (heroScroll) {
        heroScroll.addEventListener('click', function (e) {
            const href = heroScroll.getAttribute('href') || '';
            const hashIndex = href.indexOf('#');
            if (hashIndex === -1) return;
            const sectionId = href.slice(hashIndex + 1);
            if (!sectionId) return;
            e.preventDefault();
            scrollToSection(sectionId);
        });
    }

    // Active section highlighting
    const sections = document.querySelectorAll('section[id]');
    if ('IntersectionObserver' in window && sections.length && navLinks.length) {
        const sectionMap = {};
        navLinks.forEach(function (link) {
            const sectionKey = link.getAttribute('data-section');
            if (sectionKey) {
                sectionMap[sectionKey] = link;
            }
        });

        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) return;
                const id = entry.target.id;
                const link = sectionMap[id];
                if (!link) return;
                navLinks.forEach(function (l) { l.classList.remove('active'); });
                link.classList.add('active');
            });
        }, { threshold: 0.4 });

        sections.forEach(function (section) {
            observer.observe(section);
        });
    }
})();
</script>
</body>
</html>
