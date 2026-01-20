@extends('user.layouts.master')

@section('title','Order Detail')

@section('main-content')
<div class="card">
  <h5 class="card-header">Order       
    <a href="{{route('order.pdf',$order->id)}}" class=" btn btn-sm btn-primary shadow-sm float-right">
      <i class="fas fa-download fa-sm text-white-50"></i> Generate PDF
    </a>
  </h5>
  <div class="card-body">
    @if($order)
    
    <!-- Error Handling untuk shipping null -->
    @php
        $shippingPrice = 0;
        if($order->shipping) {
            $shippingPrice = $order->shipping->price;
        }
    @endphp
    
    <table class="table table-striped table-hover">
      <thead>
        <tr>
            <th>S.N.</th>
            <th>Order No.</th>
            <th>Name</th>
            <th>Email</th>
            <th>Quantity</th>
            <th>Charge</th>
            <th>Total Amount</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <tr>
            <td>{{$order->id}}</td>
            <td>{{$order->order_number}}</td>
            <td>{{$order->first_name}} {{$order->last_name}}</td>
            <td>{{$order->email}}</td>
            <td>{{$order->quantity}}</td>
            <td>${{ number_format($shippingPrice, 2) }}</td>
            <td>${{ number_format($order->total_amount, 2) }}</td>
            <td>
                @if($order->status=='new')
                  <span class="badge badge-primary">{{$order->status}}</span>
                @elseif($order->status=='process')
                  <span class="badge badge-warning">{{$order->status}}</span>
                @elseif($order->status=='delivered')
                  <span class="badge badge-success">{{$order->status}}</span>
                @else
                  <span class="badge badge-danger">{{$order->status}}</span>
                @endif
            </td>
            <td>
                <form method="POST" action="{{route('order.destroy',[$order->id])}}">
                  @csrf
                  @method('delete')
                      <button class="btn btn-danger btn-sm dltBtn" data-id={{$order->id}} style="height:30px; width:30px;border-radius:50%" data-toggle="tooltip" data-placement="bottom" title="Delete"><i class="fas fa-trash-alt"></i></button>
                </form>
            </td>
        </tr>
      </tbody>
    </table>

    <!-- TASK 1: ADD ORDER PRODUCTS LIST -->
    @if(isset($order->cartItems) && $order->cartItems->count() > 0)
    <section class="mb-5">
      <h4 class="text-center mb-4">ORDER ITEMS ({{ $order->cartItems->count() }})</h4>
      <div class="table-responsive">
        <table class="table table-bordered">
          <thead class="thead-light">
            <tr>
              <th>#</th>
              <th>Image</th>
              <th>Product</th>
              <th class="text-center">Price</th>
              <th class="text-center">Qty</th>
              <th class="text-end">Subtotal</th>
            </tr>
          </thead>
          <tbody>
            @php
              $subtotal = 0;
            @endphp
            @foreach($order->cartItems as $item)
            @php
              // Gunakan snapshot data jika ada (Task 2)
              $itemPrice = isset($item->original_price) ? $item->original_price : $item->price;
              $itemTotal = $itemPrice * $item->quantity;
              $subtotal += $itemTotal;
            @endphp
            <tr>
              <td>{{ $loop->iteration }}</td>
              <td width="80">
                <!-- Gunakan snapshot image jika ada -->
                @if(!empty($item->product_image))
                <img src="{{ asset($item->product_image) }}" 
                     alt="{{ $item->product_name ?? (isset($item->product->title) ? $item->product->title : 'Product') }}" 
                     class="img-thumbnail" 
                     style="width: 60px; height: 60px; object-fit: cover;">
                @elseif(isset($item->product->photo) && !empty($item->product->photo))
                <img src="{{ asset($item->product->photo) }}" 
                     alt="{{ $item->product_name ?? (isset($item->product->title) ? $item->product->title : 'Product') }}" 
                     class="img-thumbnail" 
                     style="width: 60px; height: 60px; object-fit: cover;">
                @else
                <div class="img-thumbnail d-flex align-items-center justify-content-center" 
                     style="width: 60px; height: 60px; background: #f8f9fa;">
                  <small class="text-muted">No Image</small>
                </div>
                @endif
              </td>
              <td>
                <h6 class="mb-1">{{ !empty($item->product_name) ? $item->product_name : (isset($item->product->title) ? $item->product->title : 'Product Not Available') }}</h6>
                
                <!-- TASK 2: Indicators for product changes -->
                @if(!isset($item->product))
                <span class="badge badge-danger">Product Deleted</span>
                @elseif(!empty($item->product_name) && isset($item->product->title) && $item->product_name != $item->product->title)
                <span class="badge badge-warning">Name Changed</span>
                @endif
                
                @if(isset($item->product))
                <small class="text-muted d-block">
                  SKU: {{ $item->product->sku ?? 'N/A' }}
                </small>
                
                <!-- Show current price if different -->
                @if(!empty($item->original_price) && isset($item->product->price) && $item->original_price != $item->product->price)
                <small class="text-info d-block">
                  Current: ${{ number_format($item->product->price, 2) }}
                </small>
                @endif
                @endif
              </td>
              <td class="text-center align-middle">
                <strong>${{ number_format($itemPrice, 2) }}</strong>
                @if(!empty($item->original_price) && $item->price != $item->original_price)
                <br>
                <small class="text-muted">(Original)</small>
                @endif
              </td>
              <td class="text-center align-middle">
                <span class="badge badge-secondary">{{ $item->quantity }}</span>
              </td>
              <td class="text-end align-middle">
                <strong>${{ number_format($itemTotal, 2) }}</strong>
              </td>
            </tr>
            @endforeach
          </tbody>
          <tfoot>
            <tr>
              <td colspan="5" class="text-end"><strong>Subtotal:</strong></td>
              <td class="text-end"><strong>${{ number_format($subtotal, 2) }}</strong></td>
            </tr>
            @if($order->delivery_charge > 0)
            <tr>
              <td colspan="5" class="text-end"><strong>Shipping:</strong></td>
              <td class="text-end"><strong>${{ number_format($order->delivery_charge, 2) }}</strong></td>
            </tr>
            @endif
            @if($order->coupon > 0)
            <tr>
              <td colspan="5" class="text-end"><strong class="text-danger">Discount:</strong></td>
              <td class="text-end"><strong class="text-danger">- ${{ number_format($order->coupon, 2) }}</strong></td>
            </tr>
            @endif
            <tr class="table-primary">
              <td colspan="5" class="text-end"><h5 class="mb-0">Total:</h5></td>
              <td class="text-end"><h5 class="mb-0">${{ number_format($order->total_amount, 2) }}</h5></td>
            </tr>
          </tfoot>
        </table>
      </div>
    </section>
    @else
    <div class="alert alert-info">
      <i class="fas fa-info-circle"></i> No products found in this order.
    </div>
    @endif
    <!-- END TASK 1 -->

    <section class="confirmation_part section_padding">
      <div class="order_boxes">
        <div class="row">
          <div class="col-lg-6 col-lx-4">
            <div class="order-info">
              <h4 class="text-center pb-4">ORDER INFORMATION</h4>
              <table class="table">
                    <tr class="">
                        <td>Order Number</td>
                        <td> : {{$order->order_number}}</td>
                    </tr>
                    <tr>
                        <td>Order Date</td>
                        <td> : {{$order->created_at->format('D d M, Y')}} at {{$order->created_at->format('g : i a')}} </td>
                    </tr>
                    <tr>
                        <td>Quantity</td>
                        <td> : {{$order->quantity}}</td>
                    </tr>
                    <tr>
                        <td>Order Status</td>
                        <td> : {{$order->status}}</td>
                    </tr>
                    <tr>
                        <td>Shipping Charge</td>
                        <td> : ${{ number_format($shippingPrice, 2) }}</td>
                    </tr>
                    <tr>
                        <td>Total Amount</td>
                        <td> : $ {{number_format($order->total_amount,2)}}</td>
                    </tr>
                    <tr>
                      <td>Payment Method</td>
                      <td> : @if($order->payment_method=='cod') Cash on Delivery @else Paypal @endif</td>
                    </tr>
                    <tr>
                        <td>Payment Status</td>
                        <td> : {{$order->payment_status}}</td>
                    </tr>
              </table>
            </div>
          </div>

          <div class="col-lg-6 col-lx-4">
            <div class="shipping-info">
              <h4 class="text-center pb-4">SHIPPING INFORMATION</h4>
              <table class="table">
                    <tr class="">
                        <td>Full Name</td>
                        <td> : {{$order->first_name}} {{$order->last_name}}</td>
                    </tr>
                    <tr>
                        <td>Email</td>
                        <td> : {{$order->email}}</td>
                    </tr>
                    <tr>
                        <td>Phone No.</td>
                        <td> : {{$order->phone}}</td>
                    </tr>
                    <tr>
                        <td>Address</td>
                        <td> : {{$order->address1}}, {{$order->address2}}</td>
                    </tr>
                    <tr>
                        <td>Country</td>
                        <td> : {{$order->country}}</td>
                    </tr>
                    <tr>
                        <td>Post Code</td>
                        <td> : {{$order->post_code}}</td>
                    </tr>
              </table>
            </div>
          </div>
        </div>
      </div>
    </section>
    @endif

  </div>
</div>
@endsection