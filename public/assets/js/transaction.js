document.addEventListener('DOMContentLoaded', () => {
    const rows = document.getElementById('itemRows');
    const addButton = document.getElementById('addItemRow');
    const service = document.getElementById('serviceSelect');
    const weight = document.getElementById('weightInput');
    const pricePreview = document.getElementById('pricePreview');
    const weightPreview = document.getElementById('weightPreview');
    const totalPreview = document.getElementById('totalPreview');
    const goods = Array.isArray(window.laundryGoods) ? window.laundryGoods : [];
    const formatIDR = value => 'Rp ' + Math.round(value || 0).toLocaleString('id-ID');

    const updateTotal = () => {
        const option = service?.selectedOptions[0];
        const price = Number(option?.dataset.price || 0);
        const kg = Number(String(weight?.value || '0').replace(',', '.')) || 0;
        if (pricePreview) pricePreview.textContent = formatIDR(price);
        if (weightPreview) weightPreview.textContent = kg.toLocaleString('id-ID', {minimumFractionDigits:2, maximumFractionDigits:2}) + ' kg';
        if (totalPreview) totalPreview.textContent = formatIDR(price * kg);
    };
    const addRow = (selected = '', qty = '') => {
        if (!rows) return;
        const row = document.createElement('div');
        row.className = 'item-row';
        const select = document.createElement('select');
        select.name = 'barang_id[]';
        select.required = false;
        const blank = document.createElement('option'); blank.value = ''; blank.textContent = 'Pilih barang'; select.appendChild(blank);
        goods.forEach(item => { const opt = document.createElement('option'); opt.value = item.id; opt.textContent = item.name; if (item.id === selected) opt.selected = true; select.appendChild(opt); });
        const input = document.createElement('input'); input.type = 'number'; input.name = 'qty[]'; input.min = '1'; input.step = '1'; input.placeholder = '0'; input.required = false; input.value = qty;
        const remove = document.createElement('button'); remove.type = 'button'; remove.className = 'remove-row'; remove.title = 'Hapus baris'; remove.textContent = '×';
        remove.addEventListener('click', () => { if (rows.children.length > 1) row.remove(); else { select.value = ''; input.value = ''; } });
        row.append(select, input, remove);
        rows.appendChild(row);
    };
    if (addButton) addButton.addEventListener('click', () => addRow());
    if (service) service.addEventListener('change', updateTotal);
    if (weight) weight.addEventListener('input', updateTotal);
    if (rows && rows.children.length === 0) addRow();
    rows?.querySelectorAll('.remove-row').forEach(button => button.addEventListener('click', () => { if (rows.children.length > 1) button.closest('.item-row').remove(); else { button.closest('.item-row').querySelector('select').value = ''; button.closest('.item-row').querySelector('input').value = ''; } }));
    updateTotal();
});
