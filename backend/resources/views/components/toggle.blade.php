@props(['name', 'label', 'checked' => false])
<label class="check"><input type="checkbox" name="{{ $name }}" value="1" @checked($errors->any() ? old($name) : $checked)> {{ $label }}</label>
