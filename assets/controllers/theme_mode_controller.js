import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['toggle'];

    connect() {
        this.render();
    }

    toggle() {
        document.body.dataset.theme = this.toggleTarget.checked ? 'dark' : 'light';
    }

    render() {
        this.toggleTarget.checked = document.body.dataset.theme === 'dark';
    }
}
