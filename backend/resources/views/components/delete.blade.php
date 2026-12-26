@props(['action', 'confirm'])
<form method="post" action="{{ $action }}" data-confirm="{{ $confirm }}">@csrf @method('delete')<button class="btn btn--danger">Delete</button></form>
