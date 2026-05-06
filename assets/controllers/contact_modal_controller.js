import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['dialog'];
    static values = {
        openOnLoad: Boolean,
    };

    connect() {
        this.boundHandleKeydown = this.handleKeydown.bind(this);
        this.boundOpenEvent = this.open.bind(this);
        this.previouslyFocusedElement = null;

        window.addEventListener('resume:contact-modal:open', this.boundOpenEvent);

        if (this.openOnLoadValue) {
            this.open();
        }
    }

    disconnect() {
        window.removeEventListener('resume:contact-modal:open', this.boundOpenEvent);
        this.close();
    }

    open() {
        if (!this.dialogTarget.hidden) {
            return;
        }

        this.previouslyFocusedElement = document.activeElement instanceof HTMLElement ? document.activeElement : null;
        this.dialogTarget.hidden = false;
        document.body.classList.add('has-contact-modal-open');
        document.addEventListener('keydown', this.boundHandleKeydown);

        window.requestAnimationFrame(() => {
            const autofocusElement = this.dialogTarget.querySelector('[autofocus], input, textarea, button, a[href]');

            if (autofocusElement instanceof HTMLElement) {
                autofocusElement.focus();
            }
        });
    }

    close() {
        if (this.dialogTarget.hidden) {
            return;
        }

        this.dialogTarget.hidden = true;
        document.body.classList.remove('has-contact-modal-open');
        document.removeEventListener('keydown', this.boundHandleKeydown);

        if (this.previouslyFocusedElement instanceof HTMLElement) {
            this.previouslyFocusedElement.focus();
        }
    }

    backdropClose(event) {
        if (event.target === this.dialogTarget) {
            this.close();
        }
    }

    handleKeydown(event) {
        if (event.key === 'Escape') {
            this.close();
        }
    }
}
