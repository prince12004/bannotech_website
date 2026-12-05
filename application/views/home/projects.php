<?php $this->load->view('home/partials/page_header', array('title' => 'Portfolio')); ?>
<!--Portfolio Page Start-->
<section class="portfolio-section">
    <div class="container">
        <div class="section-title text-center sec-title-animation animation-style1">
            <div class="section-title__tagline-box"><span class="section-title__tagline">Portfolio</span></div>
            <h2 class="section-title__title title-animation">Our Best <span>Project</span></h2>
        </div>
        <?php $categories = array(); foreach ($projects as $p) { if ($p->category_slug) { $categories[$p->category_slug] = $p->category_name; } } ?>
        <div class="portfolio-tab-container">
            <button type="button" class="portfolio-tab-btn portfolio-active" data-filter="all">All</button>
            <button type="button" class="portfolio-tab-btn" data-filter="Web">Web Projects</button>
            <button type="button" class="portfolio-tab-btn" data-filter="App">Mobile Projects</button>
            <?php foreach ($categories as $slug => $name): ?>
            <button type="button" class="portfolio-tab-btn" data-filter="cat-<?= e($slug) ?>"><?= e($name) ?></button>
            <?php endforeach; ?>
        </div>
        <div class="pgrid" id="portfolioGrid" data-limit="<?= (int) $limit ?>">
            <?php foreach ($projects as $project): ?>
            <div class="pgrid__item <?= e($project->project_type) ?> <?= $project->category_slug ? 'cat-'.e($project->category_slug) : '' ?>">
                <?php $this->load->view('home/partials/project_card', array('project' => $project)); ?>
            </div>
            <?php endforeach; ?>
        </div>
        <?php if (!$projects): ?><p class="text-center">No projects to show yet.</p><?php endif; ?>
        <div class="pgrid__more">
            <p id="portfolioCount" aria-live="polite"></p>
            <button type="button" class="thm-btn" id="portfolioMore" hidden>Load More <span class="fas fa-arrow-down"></span></button>
        </div>
    </div>
</section>
<?php $this->load->view('home/partials/newsletter'); ?>
<script>
(function () {
    var grid = document.getElementById('portfolioGrid');
    var more = document.getElementById('portfolioMore');
    var count = document.getElementById('portfolioCount');
    var tabs = document.querySelectorAll('.portfolio-tab-btn');
    var items = Array.prototype.slice.call(grid.children);
    var limit = parseInt(grid.getAttribute('data-limit'), 10);
    var filter = 'all', shown = limit;
    function draw() {
        var matches = items.filter(function (item) { return filter === 'all' || item.classList.contains(filter); });
        items.forEach(function (item) { item.hidden = true; });
        matches.slice(0, shown).forEach(function (item) { item.hidden = false; });
        more.hidden = matches.length <= shown;
        count.textContent = matches.length ? 'Showing ' + Math.min(shown, matches.length) + ' of ' + matches.length + ' projects' : '';
    }
    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            tabs.forEach(function (t) { t.classList.remove('portfolio-active'); });
            tab.classList.add('portfolio-active');
            filter = tab.getAttribute('data-filter');
            shown = limit;
            draw();
        });
    });
    function next() { shown += limit; draw(); }
    more.addEventListener('click', next);
    draw();

    // load the next cards automatically while scrolling; the button stays only for very old browsers
    if ('IntersectionObserver' in window) {
        var sentinel = more.parentNode;
        more.style.display = 'none';
        var observer = new IntersectionObserver(function (entries) {
            if (!entries[0].isIntersecting || more.hidden) { return; }
            next();
            // observe again so another batch loads if the end is still on screen
            observer.unobserve(sentinel);
            window.requestAnimationFrame(function () { observer.observe(sentinel); });
        }, { rootMargin: '0px 0px 400px 0px' });
        observer.observe(sentinel);
    }

    var tabStrip = document.querySelector('.portfolio-tab-container');
    var slideTimer;
    function advanceTabSlider() {
        var firstTab = tabStrip.querySelector('.portfolio-tab-btn');
        var gap = parseFloat(window.getComputedStyle(tabStrip).gap) || 0;
        var step = firstTab.getBoundingClientRect().width + gap;
        if (tabStrip.scrollLeft + tabStrip.clientWidth >= tabStrip.scrollWidth - 2) {
            tabStrip.scrollTo({ left: 0, behavior: 'smooth' });
        } else {
            tabStrip.scrollBy({ left: step, behavior: 'smooth' });
        }
    }
    function startTabSlider() {
        stopTabSlider();
        if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches && tabStrip.scrollWidth > tabStrip.clientWidth) {
            slideTimer = window.setInterval(advanceTabSlider, 2500);
        }
    }
    function stopTabSlider() {
        window.clearInterval(slideTimer);
    }
    tabStrip.addEventListener('mouseenter', stopTabSlider);
    tabStrip.addEventListener('mouseleave', startTabSlider);
    tabStrip.addEventListener('focusin', stopTabSlider);
    tabStrip.addEventListener('focusout', startTabSlider);
    tabStrip.addEventListener('touchstart', stopTabSlider, { passive: true });
    tabStrip.addEventListener('touchend', startTabSlider, { passive: true });
    startTabSlider();
})();
</script>
