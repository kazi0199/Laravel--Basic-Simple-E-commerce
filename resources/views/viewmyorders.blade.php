<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

<table style="width: 100%; font-family: sans-serif; border: 1px solid skyblue;">
    <thead>
      <tr style="background-color: #f2f2f2">

        <th style="padding: 12px; text-align: center; border-bottom: 1px solid #ddd;">Receiver Name</th>

        <th style="padding: 12px; text-align: center; border-bottom: 1px solid #ddd;">Address</th>

        <th style="padding: 12px; text-align: center; border-bottom: 1px solid #ddd;">Phone</th>

        <th style="padding: 12px; text-align: center; border-bottom: 1px solid #ddd;">Product</th>

        <th style="padding: 12px; text-align: center; border-bottom: 1px solid #ddd;">Price</th>

        <th style="padding: 12px; text-align: center; border-bottom: 1px solid #ddd;">Image</th>

        <th style="padding: 12px; text-align: center; border-bottom: 1px solid #ddd;"> Action</th>

      </tr>
    </thead>
    <tbody>
      @foreach ($orders as $order)

      <tr>
        <td style="padding: 12px; text-align: center;">{{ $order->user->name }}</td>

        <td style="padding: 12px; text-align: center;">{{ $order->receiver_address }}</td>

        <td style="padding: 12px; text-align: center;">{{ $order->receiver_phone }}</td>

        <td style="padding: 12px; text-align: center;">{{$order->product->product_title }}</td>

        <td style="padding: 12px; text-align: center;">${{ $order->product->product_price }}</td>

        <td style="padding: 12px; text-align: center; "><img style="height: 80px; width: 130px;" src="products/{{$order->product->product_image }}"></td>

        <td style="padding: 12px; text-align: center;">

          {{$order->status}}

        </td>
      </tr>
     
      @endforeach 


    </tbody>
  </table>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
