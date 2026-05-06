import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    connect() {
        this.boundHandleKeydown = this.handleKeydown.bind(this);
        this.currentDialog = null;
    }

    disconnect() {
        this.closeCurrentDialog();
    }

    open(event) {
        const dialogId = event.params.id;
        const dialog = dialogId ? document.getElementById(dialogId) : null;

        if (!dialog) {
            return;
        }

        this.openDialog(dialog);
    }

    close(event) {
        const dialog = event?.currentTarget?.closest('.resume-project-modal');

        if (dialog instanceof HTMLElement) {
            this.hideDialog(dialog);

            return;
        }

        this.closeCurrentDialog();
    }

    backdropClose(event) {
        if (event.target === event.currentTarget) {
            this.hideDialog(event.currentTarget);
        }
    }

    handleKeydown(event) {
        if (event.key === 'Escape') {
            this.closeCurrentDialog();
        }
    }

    openDialog(dialog) {
        this.closeCurrentDialog();
        this.currentDialog = dialog;
        dialog.hidden = false;
        document.body.classList.add('has-project-modal-open');
        document.addEventListener('keydown', this.boundHandleKeydown);
    }

    closeCurrentDialog() {
        if (!(this.currentDialog instanceof HTMLElement)) {
            document.body.classList.remove('has-project-modal-open');
            document.removeEventListener('keydown', this.boundHandleKeydown);

            return;
        }

        this.hideDialog(this.currentDialog);
    }

    hideDialog(dialog) {
        dialog.hidden = true;

        if (this.currentDialog === dialog) {
            this.currentDialog = null;
        }

        document.body.classList.remove('has-project-modal-open');
        document.removeEventListener('keydown', this.boundHandleKeydown);
    }
}
