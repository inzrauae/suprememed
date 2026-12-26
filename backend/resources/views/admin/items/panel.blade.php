{{-- Items table shared by the invoice and quotation forms. Needs $items and $options (App\Support\ProductOptions). --}}
<section class="panel">
  <h2>Items</h2>
  <div class="scroll"><table class="items" id="items">
    <thead><tr><th>Product</th><th>PK size</th><th>Qty</th><th>Unit price</th><th class="num">Amount</th><th></th></tr></thead>
    <tbody>
      @foreach (old('items', $items) ?: [[]] as $i => $item)
        @include('admin.items.row')
      @endforeach
    </tbody>
  </table></div>
  <template id="row">@include('admin.items.row', ['i' => '__i__', 'item' => []])</template>
  <br><button type="button" class="btn btn--ghost" id="add">Add item</button>
  <dl class="totals">
    <dt>Total value</dt><dd id="t-sub"></dd>
    <dt>VAT</dt><dd id="t-vat"></dd>
    <dt>Total including VAT</dt><dd><strong id="t-all"></strong></dd>
  </dl>
</section>
@push('scripts')
<script>
(function () {
  var OTHER = '__other__', url = @json(route('admin.product-options')), options = @json($options);
  var body = document.querySelector('#items tbody'), next = Date.now(), vat = document.getElementById('f-vat_rate');
  function money(cents) { return (cents / 100).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); }
  function field(row, key) { return row.querySelector('[name$="[' + key + ']"]'); }
  function find(name) { return options.products.concat(options.used).find(function (o) { return o.name === name; }); }

  function group(select, label, list) {
    if (!list.length) return;
    var g = document.createElement('optgroup');
    g.label = label;
    list.forEach(function (o) { g.appendChild(new Option(o.name, o.name)); });
    select.appendChild(g);
  }
  function choose(row, value) {
    var select = row.querySelector('[data-product]'), input = field(row, 'description');
    select.value = value;
    // A hidden required input would block saving without a message, so only the visible control is required.
    input.hidden = value !== OTHER;
    input.required = !input.hidden;
  }
  function setup(row) {
    var select = row.querySelector('[data-product]'), name = field(row, 'description').value, typing = select.value === OTHER;
    select.textContent = '';
    select.appendChild(new Option('Choose a product…', ''));
    group(select, 'Products', options.products);
    group(select, 'Typed before', options.used);
    select.appendChild(new Option('Type another product…', OTHER));
    select.hidden = false;
    select.required = true;
    choose(row, typing ? OTHER : !name ? '' : find(name) ? name : OTHER);
  }
  function refresh() {
    fetch(url, { headers: { Accept: 'application/json' } }).then(function (r) { return r.ok ? r.json() : null; }).then(function (data) {
      if (!data || JSON.stringify(data) === JSON.stringify(options)) return;
      options = data;
      body.querySelectorAll('tr').forEach(setup);
    }).catch(function () {}); // Offline: keep the list already loaded.
  }
  function total() {
    var sub = 0;
    body.querySelectorAll('tr').forEach(function (row) {
      var cents = (parseInt(field(row, 'qty').value, 10) || 0) * Math.round((parseFloat(field(row, 'price').value) || 0) * 100);
      row.querySelector('[data-amount]').textContent = money(cents);
      sub += cents;
    });
    var tax = Math.round(sub * (parseFloat(vat.value) || 0) / 100);
    document.getElementById('t-sub').textContent = money(sub);
    document.getElementById('t-vat').textContent = money(tax);
    document.getElementById('t-all').textContent = money(sub + tax);
  }
  document.getElementById('add').addEventListener('click', function () {
    body.insertAdjacentHTML('beforeend', document.getElementById('row').innerHTML.replace(/__i__/g, next++));
    setup(body.lastElementChild);
    body.lastElementChild.querySelector('[data-product]').focus();
    total();
  });
  body.addEventListener('click', function (e) {
    if (e.target.closest('[data-remove]') && body.children.length > 1) { e.target.closest('tr').remove(); total(); }
  });
  body.addEventListener('change', function (e) {
    if (!e.target.matches('[data-product]')) return;
    var row = e.target.closest('tr'), value = e.target.value, input = field(row, 'description'), picked = find(value);
    input.value = picked ? picked.name : '';
    field(row, 'pack').value = picked ? picked.pack : '';
    choose(row, value);
    if (value === OTHER) input.focus();
  });
  body.addEventListener('input', total);
  vat.addEventListener('input', total);
  // Products added in another tab appear as soon as this one is opened again.
  window.addEventListener('focus', refresh);
  window.addEventListener('pageshow', function (e) { if (e.persisted) refresh(); });
  body.querySelectorAll('tr').forEach(setup);
  total();
})();
</script>
@endpush
