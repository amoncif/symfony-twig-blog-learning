const initBlogIndex = () => {
    const root = document.querySelector('[data-blog-index]');

    if (!root) {
        return;
    }

    const searchInput = root.querySelector('[data-blog-filter-search]');
    const chips = Array.from(root.querySelectorAll('[data-blog-filter-chip]'));
    const items = Array.from(root.querySelectorAll('[data-blog-filter-item]'));
    const emptyState = root.querySelector('[data-blog-filter-empty]');
    const countNode = root.querySelector('[data-blog-filter-count]');
    const paginationNode = root.querySelector('[data-blog-filter-pagination]');
    const initialCategory = root.getAttribute('data-active-category') ?? '';
    const initialTag = root.getAttribute('data-active-tag') ?? '';
    const initialSearch = (root.getAttribute('data-initial-search') ?? '').trim().toLowerCase();
    let activeCategory = initialCategory;
    let activeTag = initialTag;

    const updateChipsState = () => {
        chips.forEach((chip) => {
            const kind = chip.getAttribute('data-filter-kind') ?? 'all';
            const categorySlug = chip.getAttribute('data-category-slug') ?? '';
            const tagSlug = chip.getAttribute('data-tag-slug') ?? '';
            const isAll = kind === 'all';
            const isActive = isAll
                ? activeCategory === '' && activeTag === ''
                : (kind === 'category' && categorySlug !== '' && categorySlug === activeCategory)
                    || (kind === 'tag' && tagSlug !== '' && tagSlug === activeTag);
            chip.classList.toggle('is-active', isActive);
            chip.setAttribute('aria-pressed', isActive ? 'true' : 'false');
        });
    };

    const filterItems = () => {
        const query = (searchInput?.value ?? '').trim().toLowerCase();
        let visibleCount = 0;

        items.forEach((item) => {
            const category = item.getAttribute('data-category') ?? '';
            const tags = (item.getAttribute('data-tags') ?? '').split(',').map((tag) => tag.trim()).filter(Boolean);
            const searchText = (item.getAttribute('data-search') ?? '').toLowerCase();
            const categoryMatches = activeCategory === '' || category === activeCategory;
            const tagMatches = activeTag === '' || tags.includes(activeTag);
            const textMatches = query === '' || searchText.includes(query);
            const shouldShow = categoryMatches && tagMatches && textMatches;
            item.hidden = !shouldShow;
            if (shouldShow) {
                visibleCount += 1;
            }
        });

        if (countNode) {
            countNode.textContent = String(visibleCount);
        }

        if (emptyState) {
            emptyState.hidden = visibleCount > 0;
        }

        if (paginationNode) {
            const hasClientFilter = query !== initialSearch || activeCategory !== initialCategory || activeTag !== initialTag;
            paginationNode.hidden = hasClientFilter;
        }
    };

    chips.forEach((chip) => {
        chip.addEventListener('click', (event) => {
            event.preventDefault();
            const kind = chip.getAttribute('data-filter-kind') ?? 'all';
            if (kind === 'category') {
                activeCategory = chip.getAttribute('data-category-slug') ?? '';
                activeTag = '';
            } else if (kind === 'tag') {
                activeTag = chip.getAttribute('data-tag-slug') ?? '';
                activeCategory = '';
            } else {
                activeCategory = '';
                activeTag = '';
            }
            updateChipsState();
            filterItems();
        });
    });

    if (searchInput) {
        searchInput.addEventListener('input', () => {
            filterItems();
        });
    }

    updateChipsState();
    filterItems();
};

document.addEventListener('DOMContentLoaded', initBlogIndex);
