document.addEventListener('DOMContentLoaded', function () {
    const toggle = document.querySelector('.menu-toggle');
    const navigation = document.querySelector('.primary-navigation');

    if (toggle && navigation) {
        toggle.addEventListener('click', function () {
            const isOpen = toggle.getAttribute('aria-expanded') === 'true';
            toggle.setAttribute('aria-expanded', String(!isOpen));
            navigation.classList.toggle('is-open', !isOpen);
            document.body.classList.toggle('menu-open', !isOpen);
        });

        navigation.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                toggle.setAttribute('aria-expanded', 'false');
                navigation.classList.remove('is-open');
                document.body.classList.remove('menu-open');
            });
        });
    }

    const notice = document.querySelector('.notice-overlay');
    if (!notice) return;

    const noticeStorageKey = 'jas-corporate-notice-shown';
    let noticeHasBeenShown = false;

    try {
        noticeHasBeenShown = localStorage.getItem(noticeStorageKey) === 'true';
    } catch (error) {
        noticeHasBeenShown = false;
    }

    if (noticeHasBeenShown) return;

    const closeButton = notice.querySelector('.notice-close');
    const continueButton = notice.querySelector('.notice-secondary');

    function closeNotice() {
        notice.classList.remove('is-open');
        notice.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('notice-open');
    }

    notice.classList.add('is-open');
    notice.setAttribute('aria-hidden', 'false');
    document.body.classList.add('notice-open');

    try {
        localStorage.setItem(noticeStorageKey, 'true');
    } catch (error) {
        // The notice can still open when browser storage is unavailable.
    }

    closeButton.addEventListener('click', closeNotice);
    continueButton.addEventListener('click', closeNotice);
    notice.addEventListener('click', function (event) {
        if (event.target === notice) closeNotice();
    });
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && notice.classList.contains('is-open')) closeNotice();
    });
});