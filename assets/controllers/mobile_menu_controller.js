import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['menu', 'overlay'];

    connect() {
        this.boundClose = this.close.bind(this);
        window.addEventListener('resume:mobile-menu:close', this.boundClose);
    }

    disconnect() {
        window.removeEventListener('resume:mobile-menu:close', this.boundClose);
    }

    open() {
        this.menuTarget.classList.add('active');
        this.overlayTarget.classList.add('active');
    }

    close() {
        this.menuTarget.classList.remove('active');
        this.overlayTarget.classList.remove('active');
    }
}
