/* Home banner video: cross-fade into a second copy near the end so the loop has no visible jump. */
(function () {
    var box = document.querySelector('.hero-media');
    var first = box && box.querySelector('video');
    if (!first) { return; }

    var calm = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (calm) {
        first.removeAttribute('autoplay');
        first.pause();
        return;
    }

    var FADE = 0.9; // seconds, matches the CSS transition
    var second = first.cloneNode(true);
    second.removeAttribute('autoplay');
    second.classList.remove('is-active');
    box.appendChild(second);
    first.loop = second.loop = false;
    first.muted = second.muted = true;

    var active = first, idle = second, visible = true;

    function play(video) {
        var p = video.play();
        if (p && p.catch) { p.catch(function () {}); }
    }

    function swap() {
        var old = active;
        active = idle;
        idle = old;
        active.currentTime = 0;
        play(active);
        // The incoming copy fades in on top while the outgoing one stays opaque underneath.
        active.style.zIndex = 1;
        idle.style.zIndex = 0;
        active.classList.add('is-active');
        setTimeout(function () {
            idle.classList.remove('is-active');
            idle.pause();
            idle.currentTime = 0;
        }, FADE * 1000 + 50);
    }

    var swapping = false;
    function watch() {
        if (visible && !swapping && active.duration && active.duration - active.currentTime <= FADE) {
            swapping = true;
            swap();
            setTimeout(function () { swapping = false; }, FADE * 1000 + 100);
        }
        window.requestAnimationFrame(watch);
    }

    // Safety net if frames were skipped (background tab) and a copy reached its end.
    [first, second].forEach(function (video) {
        video.addEventListener('ended', function () {
            if (video === active) { video.currentTime = 0; play(video); }
        });
    });

    if ('IntersectionObserver' in window) {
        new IntersectionObserver(function (entries) {
            visible = entries[0].isIntersecting;
            if (visible) { play(active); } else { active.pause(); }
        }).observe(box);
    }

    play(active);
    watch();
})();
