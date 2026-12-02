@extends('admin.layout')
@section('title','Payments')
@section('heading','Payment Management')
@section('content')
<div class="card"><form method="GET" action="{{ route('admin.payments') }}" class="grid">
<div class="field"><label>Status</label><select name="status"><option value="">All statuses</option>@foreach(['pending','paid','failed','reversed'] as $status)<option value="{{ $status }}" @selected(request('status')===$status)>{{ ucfirst($status) }}</option>@endforeach</select></div>
<div class="field"><label>Payment For</label><select name="payment_for"><option value="">All</option>@foreach(['rent','security_deposit','late_fee','other'] as $type)<option value="{{ $type }}" @selected(request('payment_for')===$type)>{{ ucfirst(str_replace('_',' ',$type)) }}</option>@endforeach</select></div>
<div><button class="btn primary">Filter</button> <a class="btn" style="background:#e5e7eb;color:#111" href="{{ route('admin.payments') }}">Reset</a></div>
</form></div>
<div class="card"><div class="table-wrap"><table>
<thead><tr><th>ID</th><th>Lease</th><th>Tenant</th><th>Amount</th><th>For</th><th>Method</th><th>Reference</th><th>Date</th><th>Status</th><th>Action</th></tr></thead>
<tbody>
@forelse($payments as $payment)
<tr><td>{{ $payment->id }}</td><td>{{ optional($payment->lease)->lease_number }}</td><td>{{ optional($payment->tenant)->name }}</td><td>{{ number_format((float)$payment->amount,2) }}</td><td>{{ ucfirst(str_replace('_',' ',$payment->payment_for)) }}</td><td>{{ ucfirst(str_replace('_',' ',$payment->payment_method)) }}</td><td>{{ $payment->transaction_reference }}</td><td>{{ $payment->payment_date }}</td><td><span class="badge {{ $payment->status==='paid'?'green':($payment->status==='failed' || $payment->status==='reversed'?'red':'yellow') }}">{{ ucfirst($payment->status) }}</span></td>
<td><a class="btn btn-outline-primary btn-sm" href="{{ route('payments.show', $payment) }}">View</a></td></tr>
@empty<tr><td colspan="10">No payments found.</td></tr>@endforelse
</tbody></table></div>
@if(method_exists($payments,'links'))<div class="pagination">{{ $payments->withQueryString()->links() }}</div>@endif
</div>
@endsection
