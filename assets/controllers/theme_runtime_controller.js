import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    connect() {
        this.initAos();
    }

    initAos() {
        if (window.AOS && typeof window.AOS.init === 'function') {
            window.AOS.init({
                once: true,
            });

            window.addEventListener('load', () => {
                window.AOS?.refresh?.();
            }, { once: true });

            return;
        }

        this.revealContentFallback();
    }

    revealContentFallback() {
        document.querySelectorAll('[data-aos]').forEach((element) => {
            element.classList.add('aos-animate');
            element.style.opacity = '1';
            element.style.transform = 'none';
        });
    }
}
