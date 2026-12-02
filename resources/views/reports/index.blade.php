@extends('admin.layout')

@section('title', 'Reports & Analytics')

@section('content')

<div class="container-fluid py-4">

    <div class="mb-4">

        <h1 class="h3 mb-1">
            Reports & Analytics
        </h1>

        <p class="text-muted mb-0">
            PangaNyumba system performance and financial reports.
        </p>

    </div>


    {{-- FILTER --}}

    <div class="card shadow-sm border-0 mb-4">

        <div class="card-body">

            <form
                method="GET"
                action="{{ route('reports.index') }}"
            >

                <div class="row align-items-end">

                    <div class="col-md-4">

                        <label class="form-label">
                            From
                        </label>

                        <input
                            type="date"
                            name="from"
                            class="form-control"
                            value="{{ $from->format('Y-m-d') }}"
                        >

                    </div>


                    <div class="col-md-4">

                        <label class="form-label">
                            To
                        </label>

                        <input
                            type="date"
                            name="to"
                            class="form-control"
                            value="{{ $to->format('Y-m-d') }}"
                        >

                    </div>


                    <div class="col-md-4">

                        <button
                            type="submit"
                            class="btn btn-primary"
                        >
                            Generate Report
                        </button>

                        <a
                            href="{{ route('reports.index') }}"
                            class="btn btn-secondary"
                        >
                            Reset
                        </a>

                    </div>

                </div>

            </form>

        </div>

    </div>


    {{-- PROPERTY CARDS --}}

    <div class="row g-3 mb-4">

        <div class="col-md-3">

            <div class="card shadow-sm border-0 h-100">

                <div class="card-body">

                    <small class="text-muted">
                        Total Properties
                    </small>

                    <h2 class="mt-2 mb-0">
                        {{ $totalProperties }}
                    </h2>

                </div>

            </div>

        </div>


        <div class="col-md-3">

            <div class="card shadow-sm border-0 h-100">

                <div class="card-body">

                    <small class="text-muted">
                        Available
                    </small>

                    <h2 class="mt-2 mb-0 text-success">
                        {{ $availableProperties }}
                    </h2>

                </div>

            </div>

        </div>


        <div class="col-md-3">

            <div class="card shadow-sm border-0 h-100">

                <div class="card-body">

                    <small class="text-muted">
                        Rented
                    </small>

                    <h2 class="mt-2 mb-0">
                        {{ $rentedProperties }}
                    </h2>

                </div>

            </div>

        </div>


        <div class="col-md-3">

            <div class="card shadow-sm border-0 h-100">

                <div class="card-body">

                    <small class="text-muted">
                        Other Status
                    </small>

                    <h2 class="mt-2 mb-0">
                        {{ $otherProperties }}
                    </h2>

                </div>

            </div>

        </div>

    </div>


    {{-- APPLICATION CARDS --}}

    <div class="row g-3 mb-4">

        <div class="col-md-3">

            <div class="card shadow-sm border-0">

                <div class="card-body">

                    <small class="text-muted">
                        Applications
                    </small>

                    <h2>
                        {{ $totalApplications }}
                    </h2>

                </div>

            </div>

        </div>


        <div class="col-md-3">

            <div class="card shadow-sm border-0">

                <div class="card-body">

                    <small class="text-muted">
                        Pending
                    </small>

                    <h2>
                        {{ $pendingApplications }}
                    </h2>

                </div>

            </div>

        </div>


        <div class="col-md-3">

            <div class="card shadow-sm border-0">

                <div class="card-body">

                    <small class="text-muted">
                        Approved
                    </small>

                    <h2>
                        {{ $approvedApplications }}
                    </h2>

                </div>

            </div>

        </div>


        <div class="col-md-3">

            <div class="card shadow-sm border-0">

                <div class="card-body">

                    <small class="text-muted">
                        Rejected
                    </small>

                    <h2>
                        {{ $rejectedApplications }}
                    </h2>

                </div>

            </div>

        </div>

    </div>


    {{-- LEASE CARDS --}}

    <div class="row g-3 mb-4">

        <div class="col-md-4">

            <div class="card shadow-sm border-0">

                <div class="card-body">

                    <small class="text-muted">
                        Total Leases
                    </small>

                    <h2>
                        {{ $totalLeases }}
                    </h2>

                </div>

            </div>

        </div>


        <div class="col-md-4">

            <div class="card shadow-sm border-0">

                <div class="card-body">

                    <small class="text-muted">
                        Active Leases
                    </small>

                    <h2>
                        {{ $activeLeases }}
                    </h2>

                </div>

            </div>

        </div>


        <div class="col-md-4">

            <div class="card shadow-sm border-0">

                <div class="card-body">

                    <small class="text-muted">
                        Terminated
                    </small>

                    <h2>
                        {{ $terminatedLeases }}
                    </h2>

                </div>

            </div>

        </div>

    </div>


    {{-- FINANCIAL CARDS --}}

    <div class="row g-3 mb-4">

        <div class="col-md-3">

            <div class="card shadow-sm border-0">

                <div class="card-body">

                    <small class="text-muted">
                        Total Payments
                    </small>

                    <h2>
                        {{ $totalPayments }}
                    </h2>

                </div>

            </div>

        </div>


        <div class="col-md-3">

            <div class="card shadow-sm border-0">

                <div class="card-body">

                    <small class="text-muted">
                        Paid
                    </small>

                    <h2 class="text-success">
                        {{ $paidPayments }}
                    </h2>

                </div>

            </div>

        </div>


        <div class="col-md-3">

            <div class="card shadow-sm border-0">

                <div class="card-body">

                    <small class="text-muted">
                        Pending
                    </small>

                    <h2>
                        {{ $pendingPayments }}
                    </h2>

                </div>

            </div>

        </div>


        <div class="col-md-3">

            <div class="card shadow-sm border-0">

                <div class="card-body">

                    <small class="text-muted">
                        Reversed
                    </small>

                    <h2>
                        {{ $reversedPayments }}
                    </h2>

                </div>

            </div>

        </div>

    </div>


    {{-- REVENUE --}}

    <div class="row g-3 mb-4">

        <div class="col-md-4">

            <div class="card shadow-sm border-0">

                <div class="card-body">

                    <small class="text-muted">
                        Paid Revenue
                    </small>

                    <h2 class="mt-2">
                        {{ number_format($totalRevenue, 2) }}
                    </h2>

                </div>

            </div>

        </div>


        <div class="col-md-4">

            <div class="card shadow-sm border-0">

                <div class="card-body">

                    <small class="text-muted">
                        Pending Amount
                    </small>

                    <h2 class="mt-2">
                        {{ number_format($pendingRevenue, 2) }}
                    </h2>

                </div>

            </div>

        </div>


        <div class="col-md-4">

            <div class="card shadow-sm border-0">

                <div class="card-body">

                    <small class="text-muted">
                        Failed Amount
                    </small>

                    <h2 class="mt-2">
                        {{ number_format($failedRevenue, 2) }}
                    </h2>

                </div>

            </div>

        </div>

    </div>


    {{-- PAYMENT METHODS --}}

    <div class="card shadow-sm border-0 mb-4">

        <div class="card-header bg-white">

            <strong>
                Payment Methods
            </strong>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered">

                    <thead class="table-dark">

                        <tr>
                            <th>Method</th>
                            <th>Transactions</th>
                            <th>Amount</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($paymentMethods as $method)

                            <tr>

                                <td>
                                    {{ ucfirst(str_replace('_', ' ', $method->payment_method)) }}
                                </td>

                                <td>
                                    {{ $method->total }}
                                </td>

                                <td>
                                    {{ number_format($method->amount, 2) }}
                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="3"
                                    class="text-center"
                                >
                                    No payment data.
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>


    {{-- PROPERTY TYPES --}}

    <div class="card shadow-sm border-0 mb-4">

        <div class="card-header bg-white">

            <strong>
                Property Types
            </strong>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered">

                    <thead class="table-dark">

                        <tr>
                            <th>Property Type</th>
                            <th>Total</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($propertyTypes as $type)

                            <tr>

                                <td>
                                    {{ ucfirst($type->property_type) }}
                                </td>

                                <td>
                                    {{ $type->total }}
                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="2"
                                    class="text-center"
                                >
                                    No property data.
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>


    {{-- APPLICATION STATUS --}}

    <div class="card shadow-sm border-0 mb-4">

        <div class="card-header bg-white">

            <strong>
                Application Status
            </strong>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered">

                    <thead class="table-dark">

                        <tr>
                            <th>Status</th>
                            <th>Total</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($applicationStatuses as $status)

                            <tr>

                                <td>
                                    {{ ucfirst($status->status) }}
                                </td>

                                <td>
                                    {{ $status->total }}
                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="2"
                                    class="text-center"
                                >
                                    No application data.
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <div class="card shadow-sm border-0 mb-4">

    <div class="card-header bg-white">

        <strong>
            Rent Billing Summary
        </strong>

    </div>

    <div class="card-body">

        <div class="row g-3">

            <div class="col-md-2">

                <small class="text-muted">
                    Total Invoices
                </small>

                <h3>
                    {{ $totalRentInvoices }}
                </h3>

            </div>

            <div class="col-md-2">

                <small class="text-muted">
                    Unpaid
                </small>

                <h3>
                    {{ $unpaidRentInvoices }}
                </h3>

            </div>

            <div class="col-md-2">

                <small class="text-muted">
                    Partial
                </small>

                <h3>
                    {{ $partiallyPaidRentInvoices }}
                </h3>

            </div>

            <div class="col-md-2">

                <small class="text-muted">
                    Paid
                </small>

                <h3>
                    {{ $paidRentInvoices }}
                </h3>

            </div>

            <div class="col-md-2">

                <small class="text-muted">
                    Overdue
                </small>

                <h3>
                    {{ $overdueRentInvoices }}
                </h3>

            </div>

            <div class="col-md-2">

                <small class="text-muted">
                    Outstanding
                </small>

                <h3>
                    {{ number_format($totalOutstandingRent, 2) }}
                </h3>

            </div>

        </div>

    </div>

</div>


    {{-- RECENT PAYMENTS --}}

    <div class="card shadow-sm border-0 mb-4">

        <div class="card-header bg-white">

            <strong>
                Recent Payments
            </strong>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover">

                    <thead class="table-dark">

                        <tr>
                            <th>Date</th>
                            <th>Tenant</th>
                            <th>Property</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($recentPayments as $payment)

                            <tr>

                                <td>
                                    {{ $payment->payment_date }}
                                </td>

                                <td>
                                    {{ $payment->tenant?->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $payment->lease?->property?->title ?? '-' }}
                                </td>

                                <td>
                                    {{ number_format($payment->amount, 2) }}
                                </td>

                                <td>

                                    <span class="badge bg-secondary">
                                        {{ ucfirst($payment->status) }}
                                    </span>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="5"
                                    class="text-center"
                                >
                                    No payments found.
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>


    {{-- RECENT APPLICATIONS --}}

    <div class="card shadow-sm border-0">

        <div class="card-header bg-white">

            <strong>
                Recent Applications
            </strong>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover">

                    <thead class="table-dark">

                        <tr>
                            <th>Date</th>
                            <th>Tenant</th>
                            <th>Property</th>
                            <th>Status</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($recentApplications as $application)

                            <tr>

                                <td>
                                    {{ $application->created_at->format('d M Y') }}
                                </td>

                                <td>
                                    {{ $application->tenant?->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $application->property?->title ?? '-' }}
                                </td>

                                <td>

                                    <span class="badge bg-secondary">
                                        {{ ucfirst($application->status) }}
                                    </span>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="4"
                                    class="text-center"
                                >
                                    No applications found.
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection