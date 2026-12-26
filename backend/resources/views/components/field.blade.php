@props(['name', 'label', 'value' => null, 'type' => 'text', 'hint' => null, 'rows' => null, 'options' => null])
<div @class(['field', 'is-bad' => $errors->has($name)])>
  <label for="f-{{ $name }}">{{ $label }}</label>
  @if ($options !== null)
    <select id="f-{{ $name }}" name="{{ $name }}" {{ $attributes }}>
      @foreach ($options as $key => $text)<option value="{{ $key }}" @selected((string) old($name, $value) === (string) $key)>{{ $text }}</option>@endforeach
    </select>
  @elseif ($rows)
    <textarea id="f-{{ $name }}" name="{{ $name }}" rows="{{ $rows }}" {{ $attributes }}>{{ old($name, $value) }}</textarea>
  @elseif ($type === 'password' || $type === 'file')
    <input id="f-{{ $name }}" name="{{ $name }}" type="{{ $type }}" {{ $attributes }}>
  @else
    <input id="f-{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $value) }}" {{ $attributes }}>
  @endif
  @if ($hint)<small>{{ $hint }}</small>@endif
  @error($name)<span class="err" role="alert">{{ $message }}</span>@enderror
</div>
