import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['slide', 'tab'];

    connect() {
        this.index = 0;
        this.render();
    }

    goTo(event) {
        this.index = Number.parseInt(event.currentTarget.dataset.index ?? '0', 10);
        this.render();
    }

    next() {
        this.index = (this.index + 1) % this.slideTargets.length;
        this.render();
    }

    previous() {
        this.index = (this.index - 1 + this.slideTargets.length) % this.slideTargets.length;
        this.render();
    }

    render() {
        this.slideTargets.forEach((slide, index) => {
            slide.classList.toggle('d-none', index !== this.index);
        });

        this.tabTargets.forEach((tab, index) => {
            tab.classList.toggle('is-inactive', index !== this.index);
        });
    }
}
