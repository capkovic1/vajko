function normalizeText(value) {
    return String(value || '')
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .toLowerCase()
        .trim();
}

function parseNonNegativeNumber(value, fallback = null) {
    if (value === null || value === undefined || String(value).trim() === '') {
        return fallback;
    }
    const parsed = Number.parseFloat(String(value).replace(',', '.'));
    if (Number.isNaN(parsed) || parsed < 0) {
        return fallback;
    }
    return parsed;
}

function formatPriceEur(amount) {
    return `${amount.toFixed(2).replace('.', ',')} €`;
}

class ProductItem {
    constructor(element) {
        this.element = element;
        this.index = Number.parseInt(element.dataset.index || '0', 10) || 0;
        this.rawName = element.dataset.name || '';
        this.normalizedName = normalizeText(this.rawName);
        this.price = parseNonNegativeNumber(element.dataset.price, 0) ?? 0;
        this.stock = Number.parseInt(element.dataset.stock || '0', 10) || 0;
    }

    matches(criteria) {
        if (criteria.searchQuery && !this.normalizedName.includes(criteria.searchQuery)) {
            return false;
        }
        if (criteria.stockFilter === 'in_stock' && this.stock <= 0) {
            return false;
        }
        if (criteria.stockFilter === 'out_of_stock' && this.stock > 0) {
            return false;
        }
        if (criteria.maxPrice !== null && this.price > criteria.maxPrice) {
            return false;
        }
        return true;
    }

    setVisible(visible) {
        this.element.style.display = visible ? '' : 'none';
    }

    getStockValue() {
        return this.price * this.stock;
    }
}

class ProductCatalogFilter {
    constructor(config) {
        this.grid = document.getElementById(config.gridId);
        this.searchInput = document.getElementById(config.searchId);
        this.stockSelect = document.getElementById(config.stockId);
        this.maxPriceInput = document.getElementById(config.maxPriceId);
        this.sortSelect = document.getElementById(config.sortId);
        this.resetButton = document.getElementById(config.resetId);
        this.summaryEl = document.getElementById(config.summaryId);
        this.emptyEl = document.getElementById(config.emptyId);

        if (!this.grid) {
            return;
        }

        const cardElements = Array.from(this.grid.querySelectorAll('.card'));
        this.items = cardElements.map((el) => new ProductItem(el));
        this.bindEvents();
        this.apply();
    }

    bindEvents() {
        const handleUpdate = () => this.apply();

        if (this.searchInput) {
            this.searchInput.addEventListener('input', handleUpdate);
        }
        if (this.stockSelect) {
            this.stockSelect.addEventListener('change', handleUpdate);
        }
        if (this.maxPriceInput) {
            this.maxPriceInput.addEventListener('input', handleUpdate);
            this.maxPriceInput.addEventListener('change', handleUpdate);
        }
        if (this.sortSelect) {
            this.sortSelect.addEventListener('change', handleUpdate);
        }
        if (this.resetButton) {
            this.resetButton.addEventListener('click', () => this.resetFilters());
        }
    }

    getCriteria() {
        return {
            searchQuery: normalizeText(this.searchInput ? this.searchInput.value : ''),
            stockFilter: this.stockSelect ? this.stockSelect.value : 'all',
            maxPrice: parseNonNegativeNumber(this.maxPriceInput ? this.maxPriceInput.value : '', null),
            sortBy: this.sortSelect ? this.sortSelect.value : 'default'
        };
    }

    sortItems(items, sortBy) {
        const copy = items.slice();
        copy.sort((a, b) => {
            switch (sortBy) {
                case 'name-asc':
                    return a.normalizedName.localeCompare(b.normalizedName, 'sk');
                case 'name-desc':
                    return b.normalizedName.localeCompare(a.normalizedName, 'sk');
                case 'price-asc':
                    return a.price - b.price;
                case 'price-desc':
                    return b.price - a.price;
                case 'stock-desc':
                    return b.stock - a.stock;
                default:
                    return a.index - b.index;
            }
        });
        return copy;
    }

    renderOrder(sortedItems) {
        const fragment = document.createDocumentFragment();
        for (const item of sortedItems) {
            fragment.appendChild(item.element);
        }
        this.grid.appendChild(fragment);
    }

    updateSummary(visibleItems) {
        if (!this.summaryEl) {
            return;
        }
        const totalCount = this.items.length;
        const visibleCount = visibleItems.length;
        const totalStockValue = visibleItems.reduce((sum, item) => sum + item.getStockValue(), 0);
        this.summaryEl.textContent =
            `Zobrazených produktov: ${visibleCount} z ${totalCount} | Hodnota zobrazených zásob: ${formatPriceEur(totalStockValue)}`;
    }

    updateEmptyState(visibleCount) {
        if (!this.emptyEl) {
            return;
        }
        this.emptyEl.style.display = visibleCount === 0 ? '' : 'none';
    }

    resetFilters() {
        if (this.searchInput) {
            this.searchInput.value = '';
        }
        if (this.stockSelect) {
            this.stockSelect.value = 'all';
        }
        if (this.maxPriceInput) {
            this.maxPriceInput.value = '';
        }
        if (this.sortSelect) {
            this.sortSelect.value = 'default';
        }
        this.apply();
    }

    apply() {
        const criteria = this.getCriteria();
        const orderedItems = this.sortItems(this.items, criteria.sortBy);
        const visibleItems = [];

        for (const item of orderedItems) {
            const isMatch = item.matches(criteria);
            item.setVisible(isMatch);
            if (isMatch) {
                visibleItems.push(item);
            }
        }

        this.renderOrder(orderedItems);
        this.updateSummary(visibleItems);
        this.updateEmptyState(visibleItems.length);
    }
}

document.addEventListener('DOMContentLoaded', () => {
    new ProductCatalogFilter({
        gridId: 'products-grid',
        searchId: 'filter-search',
        stockId: 'filter-stock',
        maxPriceId: 'filter-max-price',
        sortId: 'filter-sort',
        resetId: 'filter-reset',
        summaryId: 'product-filter-summary',
        emptyId: 'product-filter-empty'
    });
});