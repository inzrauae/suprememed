@php($bad = fn ($key) => $errors->has("items.$i.$key"))
<tr>
  <td @class(['is-bad' => $bad('description')])>
    <select data-product aria-label="Product" hidden></select>
    <input name="items[{{ $i }}][description]" value="{{ $item['description'] ?? '' }}" aria-label="Product name" placeholder="Type the product name" maxlength="190" required>
  </td>
  <td @class(['is-bad' => $bad('pack')])><input name="items[{{ $i }}][pack]" value="{{ $item['pack'] ?? '' }}" aria-label="Pack size" maxlength="40"></td>
  <td @class(['is-bad' => $bad('qty')])><input name="items[{{ $i }}][qty]" value="{{ $item['qty'] ?? '' }}" type="number" min="1" step="1" aria-label="Quantity" required></td>
  <td @class(['is-bad' => $bad('price')])><input name="items[{{ $i }}][price]" value="{{ $item['price'] ?? '' }}" type="number" min="0" step="0.01" aria-label="Unit price" required></td>
  <td class="num" data-amount>0.00</td>
  <td><button type="button" class="btn btn--ghost" data-remove aria-label="Remove item">&times;</button></td>
</tr>
