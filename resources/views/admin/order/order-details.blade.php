@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Order Details Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Order Details - #{{ $order->order_no }}</h5>
                    
                    <div>
                        @if($order->status == 'pending')
                            <form action="{{ route('order.updateStatus', $order->id) }}" method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="status" value="dispatched">
                                <button type="submit" class="btn btn-sm btn-primary">Dispatch</button>
                            </form>
                            <form action="{{ route('order.updateStatus', $order->id) }}" method="POST" class="d-inline cancel-form">
                                @csrf
                                <input type="hidden" name="status" value="cancelled">
                                
                                <button type="button" class="btn btn-sm btn-danger btn-cancel">Cancel</button>
                            </form>
                        @elseif($order->status == 'dispatched')
                            <form action="{{ route('order.updateStatus', $order->id) }}" method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="status" value="delivered">
                                <button type="submit" class="btn btn-sm btn-success">Delivered</button>
                            </form>
                            <form action="{{ route('order.updateStatus', $order->id) }}" method="POST" class="d-inline cancel-form">
                                @csrf
                                <input type="hidden" name="status" value="cancelled">
                                <button type="button" class="btn btn-sm btn-danger btn-cancel">Cancel</button>
                            </form>
                        @elseif($order->status == 'delivered')
                            <button class="btn btn-success btn-sm px-3 py-1" disabled>
                                <i class="bi bi-check-circle"></i> Delivered
                            </button>
                        @elseif($order->status == 'cancelled')
                            <button class="btn btn-danger btn-sm px-3 py-1" disabled>
                                <i class="bi bi-x-circle"></i> Cancelled
                            </button>
                        @endif
                    </div>
                </div>

                <div class="card-body">
                    <div class="row mb-2">
                        <div class="col-md-4">
                            <strong>Customer:</strong> {{ $order->full_name }} <br><br>
                            <strong>Company:</strong> {{ $order->company_name }}
                        </div>
                        <div class="col-md-4"> 
                            <strong>Salesman:</strong> {{ $order->salesman->name ?? '-' }} <br><br>
                            <strong>Type:</strong> {{ $order->saler_type }}
                        </div>
                        <div class="col-md-4">
                            <strong>Total Amount:</strong> ₹{{ number_format($order->total_amount,2) }} <br><br>
                            <strong>Status:</strong> 
                            <span class="badge 
                                @if($order->status=='pending') bg-warning 
                                @elseif($order->status=='dispatched') bg-info 
                                @elseif($order->status=='delivered') bg-success 
                                @elseif($order->status=='cancelled') bg-danger 
                                @endif">
                                {{ ucfirst($order->status) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Product Details Table -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="mb-0">Product Details</h5>
                </div>
                <div class="card-body p-0">
                    <table class="table table-bordered mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Product</th>
                                <th>Quantity</th>
                                <th>Piece</th>
                                <th>Price</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->orderProducts as $index => $product)
                                <tr>
                                    <td>{{ $index+1 }}</td>
                                    <td>
                                        {{ $product->product->product_name ?? $product->product_name }}
                                        @if(!empty($product->product->images->first()))
                                            <br>
                                            <img src="{{ asset('/'.$product->product->images->first()->image) }}" 
                                                 alt="Product Image" width="50">
                                        @endif
                                    </td>
                                    <td>{{ $product->quantity }} {{ $product->quantity_type }}</td>
                                    <td>{{ $product->piece }}</td>
                                    <td>₹{{ number_format($product->product_price, 2) }}</td>
                                    <td>₹{{ number_format($product->total_price, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="4" class="text-end">Total</th>
                                <th>₹{{ number_format($order->total_amount,2) }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Confirmation Script -->
<script>
document.querySelectorAll('.btn-cancel').forEach(button => {
    button.addEventListener('click', function () {
        let form = this.closest('form');
        if (confirm('Are you sure you want to cancel this order?')) {
            form.submit();
        }
    });
});
</script>
@endsection
