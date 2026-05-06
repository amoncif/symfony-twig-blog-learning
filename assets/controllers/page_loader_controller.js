import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    connect() {
        this.hide = this.hide.bind(this);

        if (document.readyState === 'complete') {
            window.requestAnimationFrame(() => this.hide());
            return;
        }

        window.addEventListener('load', this.hide, { once: true });
    }

    disconnect() {
        window.removeEventListener('load', this.hide);
    }

    hide() {
        this.element.classList.add('is-hidden');

        window.setTimeout(() => {
            this.element.remove();
        }, 350);
    }
}
