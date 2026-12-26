<div style="font:15px/1.6 Arial,sans-serif;color:#161a33;max-width:600px">
<h2 style="color:#1f1d5e">Thank you for your request</h2>
<p>We have received your quotation request (reference {{ $quote->reference() }}). Our sales team will reply with pricing, packing and lead time.</p>
<p>If it is urgent, call {{ $site->get('phone') }} or message us on <a href="{{ $site->whatsappUrl() }}">WhatsApp</a>.</p>
<p>Supreme Med (Pvt) Ltd<br>{{ $site->get('office_address') }}</p>
<p style="color:#667089;font-size:13px">If you did not send this request, you can ignore this email.</p>
</div>
