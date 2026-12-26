@if ($quotes->isEmpty())
<p class="empty">No quote requests to show.</p>
@else
<div class="scroll"><table>
  <thead><tr><th>Request</th><th>Products</th><th>Received</th><th>Status</th></tr></thead>
  <tbody>
  @foreach ($quotes as $quote)
    <tr>
      <td><a href="{{ route('admin.quotes.show', $quote) }}">{{ $quote->name }}</a><small>{{ $quote->reference() }}{{ $quote->company ? ' · '.$quote->company : '' }}{{ $quote->country ? ' · '.$quote->country : '' }}</small></td>
      <td>{{ Str::limit(implode(', ', $quote->products) ?: 'Not specified', 60) }}</td>
      <td>{{ $quote->created_at->format('j M Y') }}<small>{{ $quote->created_at->format('H:i') }}</small></td>
      <td><span class="badge badge--{{ $quote->status }}">{{ \App\Models\Quote::STATUSES[$quote->status] ?? $quote->status }}</span></td>
    </tr>
  @endforeach
  </tbody>
</table></div>
@endif
