const dataElement = document.getElementById('order-builder-data');
const groupsElement = document.getElementById('order-groups');
const shopSelect = document.getElementById('shop-select');
const addButton = document.getElementById('add-row');
const copyButton = document.getElementById('copy-order');
const copyStatus = document.getElementById('copy-status');
const emptyState = document.getElementById('empty-state');
const groupTemplate = document.getElementById('group-template');
const rowTemplate = document.getElementById('row-template');

const ICONS = {
    pc: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3 4 7.5v9L12 21l8-4.5v-9L12 3Z"/><path d="m4 7.5 8 4.5 8-4.5"/><path d="M12 12v9"/></svg>',
    roll: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 5h10a3 3 0 0 1 0 6H6"/><path d="M6 5v14h10a3 3 0 0 0 0-6H6"/><path d="M16 8h.01"/></svg>',
    box: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 9.5 12 5l8 4.5-8 4.5-8-4.5Z"/><path d="M4 9.5V17l8 4 8-4V9.5"/><path d="M12 14v7"/></svg>',
    pack: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 8h12l-1 12H7L6 8Z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/></svg>',
    bdl: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 3 8 4-8 4-8-4 8-4Z"/><path d="m4 12 8 4 8-4"/><path d="m4 17 8 4 8-4"/></svg>',
    dz: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="4" width="6" height="6" rx="1"/><rect x="14" y="4" width="6" height="6" rx="1"/><rect x="4" y="14" width="6" height="6" rx="1"/><rect x="14" y="14" width="6" height="6" rx="1"/></svg>',
};

if (dataElement && groupsElement && shopSelect && addButton && copyButton && copyStatus && emptyState && groupTemplate && rowTemplate) {
    start();
}

function start() {
    const data = JSON.parse(dataElement.textContent);
    const shops = Array.isArray(data.shops) ? data.shops : [];
    const quantityTypes = Array.isArray(data.quantityTypes) ? data.quantityTypes : [];
    const shopProducts = data.shopProducts && typeof data.shopProducts === 'object' ? data.shopProducts : {};
    const state = {
        shopId: shops.length > 0 ? shops[0].id : null,
        rows: [],
    };

    let nextRowKey = 1;
    let statusTimer = null;

    function productsForShop() {
        if (state.shopId === null) {
            return [];
        }

        const products = shopProducts[String(state.shopId)];

        return Array.isArray(products) ? products : [];
    }

    function productById(id) {
        return productsForShop().find((product) => String(product.id) === String(id)) ?? null;
    }

    function formatTypeName(type) {
        if (!type) {
            return '';
        }

        const name = type.quantity_type_name ?? '';
        const abbreviation = (type.abbreviation ?? '').trim();

        if (!abbreviation || abbreviation.toLowerCase() === name.toLowerCase()) {
            return name;
        }

        return `${name} (${abbreviation})`;
    }

    function iconFor(type) {
        const key = (type?.abbreviation ?? '').toLowerCase();

        return ICONS[key] ?? ICONS.pc;
    }

    function createRow(productId = null, quantityTypeId = null) {
        const products = productsForShop();

        if (products.length === 0) {
            return null;
        }

        const product = products.find((item) => String(item.id) === String(productId)) ?? products[0];
        const typeId = quantityTypeId ?? product.quantity_type_id ?? quantityTypes[0]?.id ?? null;

        return {
            key: nextRowKey++,
            productId: product.id,
            quantity: 1,
            quantityTypeId: typeId,
        };
    }

    function resetRows() {
        state.rows = [];

        const row = createRow();

        if (row) {
            state.rows.push(row);
        }
    }

    function addRow() {
        const products = productsForShop();

        if (products.length === 0) {
            return;
        }

        const selected = new Set(state.rows.map((row) => String(row.productId)));
        const product = products.find((item) => !selected.has(String(item.id))) ?? products[0];
        const row = createRow(product.id);

        if (!row) {
            return;
        }

        state.rows.push(row);
        render();
    }

    function render() {
        groupsElement.innerHTML = '';

        const products = productsForShop();
        const hasShop = state.shopId !== null && shops.length > 0;
        const hasProducts = products.length > 0;

        emptyState.classList.toggle('hidden', hasShop && hasProducts);

        if (!hasShop) {
            emptyState.textContent = 'Select a shop to start building the order.';
        } else if (!hasProducts) {
            emptyState.textContent = 'No products are available for this shop.';
        }

        addButton.disabled = !hasShop || !hasProducts || state.rows.length >= products.length;
        copyButton.disabled = !hasShop || state.rows.length === 0;

        if (!hasShop || !hasProducts) {
            return;
        }

        const groups = new Map();

        for (const type of quantityTypes) {
            groups.set(String(type.id), { type, rows: [] });
        }

        for (const row of state.rows) {
            const group = groups.get(String(row.quantityTypeId));

            if (group) {
                group.rows.push(row);
            }
        }

        for (const group of groups.values()) {
            if (group.rows.length === 0) {
                continue;
            }

            groupsElement.appendChild(renderGroup(group));
        }
    }

    function renderGroup(group) {
        const node = groupTemplate.content.firstElementChild.cloneNode(true);
        node.querySelector('[data-group-name]').textContent = formatTypeName(group.type);
        node.querySelector('[data-group-icon]').innerHTML = iconFor(group.type);

        const rowsContainer = node.querySelector('[data-group-rows]');

        for (const row of group.rows) {
            rowsContainer.appendChild(renderRow(row));
        }

        return node;
    }

    function renderRow(row) {
        const node = rowTemplate.content.firstElementChild.cloneNode(true);
        const productSelect = node.querySelector('[data-field="product"]');
        const quantityInput = node.querySelector('[data-field="quantity"]');
        const typeSelect = node.querySelector('[data-field="quantity-type"]');
        const removeButton = node.querySelector('[data-remove]');
        const products = productsForShop();
        const selectedElsewhere = new Set(
            state.rows
                .filter((item) => item.key !== row.key)
                .map((item) => String(item.productId)),
        );

        productSelect.innerHTML = '';

        for (const product of products) {
            const option = document.createElement('option');
            option.value = String(product.id);
            option.textContent = product.name;
            option.disabled = selectedElsewhere.has(String(product.id));
            productSelect.appendChild(option);
        }

        productSelect.value = String(row.productId);

        typeSelect.innerHTML = '';

        for (const type of quantityTypes) {
            const option = document.createElement('option');
            option.value = String(type.id);
            option.textContent = type.quantity_type_name;
            typeSelect.appendChild(option);
        }

        typeSelect.value = String(row.quantityTypeId);
        quantityInput.value = String(row.quantity);
        removeButton.setAttribute('aria-label', `Remove ${productById(row.productId)?.name ?? 'product'}`);

        productSelect.addEventListener('change', () => {
            row.productId = Number(productSelect.value);

            const product = productById(row.productId);

            if (product?.quantity_type_id !== undefined && product?.quantity_type_id !== null) {
                row.quantityTypeId = product.quantity_type_id;
            }

            render();
        });

        typeSelect.addEventListener('change', () => {
            row.quantityTypeId = Number(typeSelect.value);
            render();
        });

        quantityInput.addEventListener('input', () => {
            const value = Number.parseInt(quantityInput.value, 10);
            row.quantity = Number.isNaN(value) || value < 1 ? 1 : value;
        });

        quantityInput.addEventListener('blur', () => {
            quantityInput.value = String(row.quantity);
        });

        removeButton.addEventListener('click', () => {
            state.rows = state.rows.filter((item) => item.key !== row.key);
            render();
        });

        return node;
    }

    function buildOrderText() {
        const shop = shops.find((item) => String(item.id) === String(state.shopId));
        const lines = ['*AM Agencies Theni*'];

        if (shop) {
            lines.push(`Shop: ${shop.shop_name}`);
        }

        lines.push(`Date: ${data.orderDateTime ?? ''}`, '');

        for (const type of quantityTypes) {
            const rows = state.rows.filter((row) => String(row.quantityTypeId) === String(type.id));

            if (rows.length === 0) {
                continue;
            }

            lines.push(`*${formatTypeName(type)}*`);

            for (const row of rows) {
                const product = productById(row.productId);
                lines.push(`- ${product?.name ?? 'Product'} x ${row.quantity}`);
            }

            lines.push('');
        }

        return lines.join('\n').trim();
    }

    async function copyToClipboard(text) {
        if (navigator.clipboard && window.isSecureContext) {
            await navigator.clipboard.writeText(text);

            return;
        }

        const textarea = document.createElement('textarea');
        textarea.value = text;
        textarea.setAttribute('readonly', '');
        textarea.style.position = 'fixed';
        textarea.style.top = '-9999px';
        document.body.appendChild(textarea);
        textarea.select();

        const copied = document.execCommand('copy');
        textarea.remove();

        if (!copied) {
            throw new Error('Copy failed');
        }
    }

    function setStatus(message, isError = false) {
        if (statusTimer) {
            window.clearTimeout(statusTimer);
            statusTimer = null;
        }

        copyStatus.textContent = message;
        copyStatus.classList.toggle('text-red-700', isError);
        copyStatus.classList.toggle('text-green-800', !isError);

        if (!message) {
            return;
        }

        statusTimer = window.setTimeout(() => {
            copyStatus.textContent = '';
        }, 4000);
    }

    shopSelect.addEventListener('change', () => {
        const value = Number.parseInt(shopSelect.value, 10);
        state.shopId = Number.isNaN(value) ? null : value;
        resetRows();
        render();
    });

    addButton.addEventListener('click', addRow);

    copyButton.addEventListener('click', async () => {
        const text = buildOrderText();

        if (!text) {
            return;
        }

        try {
            await copyToClipboard(text);
            setStatus('Order copied. Paste it in your WhatsApp group.');
        } catch {
            setStatus('Could not copy automatically. Please try again.', true);
        }
    });

    resetRows();
    render();
}
