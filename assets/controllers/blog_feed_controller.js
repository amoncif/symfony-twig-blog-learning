import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['item', 'loadMore'];
    static values = {
        initialVisible: Number,
        step: Number,
    };

    connect() {
        this.visibleCount = this.initialVisibleValue || this.itemTargets.length;
        this.render();
    }

    loadMore() {
        const step = this.stepValue || this.initialVisibleValue || this.itemTargets.length;
        this.visibleCount = Math.min(this.visibleCount + step, this.itemTargets.length);
        this.render();
    }

    render() {
        this.itemTargets.forEach((item, index) => {
            item.hidden = index >= this.visibleCount;
        });

        if (!this.hasLoadMoreTarget) {
            return;
        }

        const remaining = this.itemTargets.length - this.visibleCount;

        if (remaining <= 0) {
            this.loadMoreTarget.hidden = true;
            this.loadMoreTarget.disabled = true;

            return;
        }

        const step = this.stepValue || this.initialVisibleValue || remaining;
        this.loadMoreTarget.hidden = false;
        this.loadMoreTarget.disabled = false;
        this.loadMoreTarget.textContent = `Charger ${Math.min(step, remaining)} article${Math.min(step, remaining) > 1 ? 's' : ''} de plus`;
    }
}
