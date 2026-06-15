<div class="table-responsive"><table class="table table-dark table-hover align-middle"><thead><tr><th>User</th><th>Event</th><th>Amount</th><th>Status</th><th></th></tr></thead><tbody>
@foreach($payments as $payment)
<tr>
    <td>{{ $payment->booking->user->name }}</td><td>{{ $payment->booking->event->title }}</td><td>฿{{ number_format($payment->amount) }}</td><td>{{ $payment->status->value }}</td>
    <td class="text-end">
        <form class="d-inline" method="post" action="{{ route(auth()->user()->role === 'admin' ? 'admin.payments.approve' : 'organizer.payments.approve', $payment) }}">@csrf @method('patch')<button class="btn btn-sm btn-primary">Approve</button></form>
        <form class="d-inline" method="post" action="{{ route(auth()->user()->role === 'admin' ? 'admin.payments.reject' : 'organizer.payments.reject', $payment) }}">@csrf @method('patch')<button class="btn btn-sm btn-outline-light">Reject</button></form>
    </td>
</tr>
@endforeach
</tbody></table></div>
