(function () {
    const tbody = document.getElementById('sale-items-body');
    const template = document.getElementById('sale-item-template');
    const addButton = document.getElementById('add-sale-item');
    const discountInput = document.querySelector('input[name="discount"]');
    const barcodeInput = document.getElementById('barcode-input');
    const barcodeFeedback = document.getElementById('barcode-feedback');
    const grossOutput = document.getElementById('sale-gross-total');
    const discountOutput = document.getElementById('sale-discount-preview');
    const finalOutput = document.getElementById('sale-final-total');

    if (!tbody || !template || !addButton) {
        return;
    }

    const currency = new Intl.NumberFormat('pt-BR', {
        style: 'currency',
        currency: 'BRL',
    });

    function allRows() {
        return Array.from(tbody.querySelectorAll('tr'));
    }

    function renumberRows() {
        allRows().forEach((row, index) => {
            const select = row.querySelector('.sale-product');
            const quantity = row.querySelector('.sale-quantity');

            if (select) {
                select.name = `items[${index}][product_id]`;
            }

            if (quantity) {
                quantity.name = `items[${index}][quantity]`;
            }
        });
    }

    function selectedOption(row) {
        return row.querySelector('.sale-product')?.selectedOptions?.[0] || null;
    }

    function selectedProductId(row) {
        return row.querySelector('.sale-product')?.value || '';
    }

    function totalQuantityForProduct(productId, ignoredRow) {
        return allRows().reduce((sum, row) => {
            if (row === ignoredRow || selectedProductId(row) !== productId) {
                return sum;
            }

            return sum + Number(row.querySelector('.sale-quantity')?.value || 0);
        }, 0);
    }

    function updateRowValidation(row) {
        const option = selectedOption(row);
        const quantityInput = row.querySelector('.sale-quantity');

        if (!quantityInput || !option || !option.value) {
            if (quantityInput) {
                quantityInput.setCustomValidity('');
                quantityInput.removeAttribute('max');
                quantityInput.title = '';
            }

            return;
        }

        const stock = Number(option.dataset.stock || 0);
        const currentQuantity = Number(quantityInput.value || 0);
        const alreadyReserved = totalQuantityForProduct(option.value, row);
        const maxAllowed = Math.max(stock - alreadyReserved, 0);

        quantityInput.max = String(maxAllowed);
        quantityInput.title = `Estoque disponivel para esta linha: ${maxAllowed}`;

        if (currentQuantity > maxAllowed) {
            quantityInput.value = String(maxAllowed);
        }

        quantityInput.setCustomValidity(
            Number(quantityInput.value || 0) > maxAllowed
                ? `Quantidade maior do que o estoque disponivel (${maxAllowed}).`
                : ''
        );
    }

    function calculateRow(row) {
        const quantityInput = row.querySelector('.sale-quantity');
        const priceEl = row.querySelector('.sale-price');
        const subtotalEl = row.querySelector('.sale-subtotal');
        const option = selectedOption(row);
        const price = Number(option?.dataset?.price || 0);
        const quantity = Number(quantityInput?.value || 0);
        const subtotal = price * quantity;

        updateRowValidation(row);

        priceEl.textContent = currency.format(price);
        subtotalEl.textContent = currency.format(subtotal);

        return subtotal;
    }

    function calculateTotals() {
        allRows().forEach(updateRowValidation);

        const gross = allRows().reduce((sum, row) => sum + calculateRow(row), 0);
        const discount = Number(discountInput?.value || 0);
        const finalTotal = Math.max(gross - discount, 0);

        grossOutput.textContent = currency.format(gross);
        discountOutput.textContent = currency.format(discount);
        finalOutput.textContent = currency.format(finalTotal);
    }

    function addRow() {
        const fragment = template.content.cloneNode(true);
        tbody.appendChild(fragment);
        renumberRows();
        calculateTotals();
    }

    function emptyRow() {
        return allRows().find((row) => !selectedProductId(row));
    }

    function setFeedback(message, isError) {
        if (!barcodeFeedback) {
            return;
        }

        barcodeFeedback.textContent = message;
        barcodeFeedback.style.color = isError ? '#7f1d1d' : '#14532d';
    }

    function addProductByBarcode(barcode) {
        const normalized = barcode.trim();

        if (!normalized) {
            return;
        }

        const optionSource = allRows()
            .flatMap((row) => Array.from(row.querySelectorAll('.sale-product option')))
            .find((option) => option.dataset.barcode === normalized);

        if (!optionSource) {
            setFeedback('Codigo de barras nao encontrado.', true);
            return;
        }

        const stock = Number(optionSource.dataset.stock || 0);
        const alreadyReserved = totalQuantityForProduct(optionSource.value, null);

        if (alreadyReserved >= stock) {
            setFeedback(`Estoque insuficiente para ${optionSource.dataset.name}.`, true);
            return;
        }

        let row = emptyRow();

        if (!row) {
            addRow();
            row = allRows()[allRows().length - 1];
        }

        const select = row.querySelector('.sale-product');
        const quantityInput = row.querySelector('.sale-quantity');
        const matchingOption = Array.from(select.options).find((option) => option.dataset.barcode === normalized);

        if (!matchingOption) {
            setFeedback('Produto encontrado, mas nao foi possivel adicionar na linha.', true);
            return;
        }

        select.value = matchingOption.value;
        quantityInput.value = String((Number(quantityInput.value || 0) || 0) + 1);

        calculateTotals();
        setFeedback(`${matchingOption.dataset.name} adicionado na venda.`, false);
    }

    addButton.addEventListener('click', addRow);

    tbody.addEventListener('input', (event) => {
        if (event.target.closest('.sale-quantity')) {
            calculateTotals();
        }
    });

    tbody.addEventListener('change', (event) => {
        if (event.target.closest('.sale-product')) {
            calculateTotals();
        }
    });

    tbody.addEventListener('click', (event) => {
        const removeButton = event.target.closest('.remove-sale-item');

        if (!removeButton) {
            return;
        }

        const rows = allRows();

        if (rows.length === 1) {
            rows[0].querySelector('.sale-product').selectedIndex = 0;
            rows[0].querySelector('.sale-quantity').value = '';
        } else {
            removeButton.closest('tr')?.remove();
        }

        renumberRows();
        calculateTotals();
    });

    barcodeInput?.addEventListener('keydown', (event) => {
        if (event.key !== 'Enter') {
            return;
        }

        event.preventDefault();
        addProductByBarcode(barcodeInput.value);
        barcodeInput.value = '';
        barcodeInput.focus();
    });

    discountInput?.addEventListener('input', calculateTotals);

    renumberRows();
    calculateTotals();

    if (barcodeInput) {
        barcodeInput.focus();
    }
})();
