@extends('layouts.admin')

@section('page_title', 'Customer Details')

@section('content')
    <a href="{{ route('admin.customers') }}" style="display: inline-block; margin-bottom: 20px; color: var(--electric-blue); text-decoration: none; font-weight: 500;">← Back to Customers</a>
        
        <div class="card">
            <h2>Customer Information</h2>
            <div class="info-row">
                <div class="info-item">
                    <div class="info-label">Name</div>
                    <div class="info-value">{{ $customer->name }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Email</div>
                    <div class="info-value">{{ $customer->email }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">User ID</div>
                    <div class="info-value">#{{ $customer->id }}</div>
                </div>
            </div>
            <div class="info-row">
                <div class="info-item">
                    <div class="info-label">Registered Date</div>
                    <div class="info-value">{{ $customer->created_at->format('M d, Y H:i A') }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Last Updated</div>
                    <div class="info-value">{{ $customer->updated_at->format('M d, Y H:i A') }}</div>
                </div>
            </div>
        </div>

        <div class="card">
            <h2>Purchase History</h2>
            <table>
                <thead>
                    <tr>
                        <th>Transaction ID</th>
                        <th>Package</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $transaction)
                        <tr>
                            <td>#{{ $transaction->id }}</td>
                            <td>{{ $transaction->package->name ?? 'N/A' }}</td>
                            <td>TZS {{ number_format($transaction->amount, 0) }}</td>
                            <td>
                                <span style="background: {{ $transaction->status === 'completed' ? '#d4edda' : '#fff3cd' }}; padding: 4px 8px; border-radius: 3px; font-size: 12px;">
                                    {{ ucfirst($transaction->status) }}
                                </span>
                            </td>
                            <td>{{ $transaction->created_at->format('M d, Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 40px; color: #999;">No transactions found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
