{{-- <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout> --}}



@extends('custom_layouts.app')

@section('content')
 <!-- Summary Cards -->
    <div class="cards">

      <div class="card red">
        <h4>Total Due</h4>
        <h2>₹ 18,500</h2>
      </div>

      <div class="card green">
        <h4>Today's sale</h4>
        <h2>₹ 3,200</h2>
      </div>

    </div>

    <div class="cards">
      <div class="card blue">
        <h4>Today's Payment</h4>
        <h2>₹ 2,000</h2>
      </div>

      <div class="card gray">
        <h4>Total Customer</h4>
        <h2>12</h2>
      </div>
    </div>

    <!-- Quick Actions -->
    <div class="section">
      <h3>⚡ Quick Actions</h3>

      <div class="quick">
        <!-- <a href="sale.html"><i class="fa-solid fa-cart-shopping"></i>&nbsp;Add <br>New Order </a> -->
        <a href="sale.html"><i class="fa-solid fa-cart-shopping"></i>&nbsp;Add New Order </a>
        <a href="payment.html"><i class="fas fa-money-check-alt"></i>&nbsp;New Payment</a>
        <a href="add-customer.html"><i class="fa-solid fa-user-plus"></i>&nbsp;New Customers</a>
      </div>
    </div>

    <!-- Recent Activity -->
    <div class="section">
      <h3>🕒 Recent Activity</h3>

      <div class="activity-row">
        <span>Ramesh Singh – Cement</span>
        <span class="sale">₹ 5,000</span>
      </div>

      <div class="activity-row">
        <span>Ajay Mahto – Payment</span>
        <span class="paid">₹ 1,500</span>
      </div>

      <div class="activity-row">
        <span>Suresh Yadav – Rod</span>
        <span class="sale">₹ 3,500</span>
      </div>

      <div class="activity-row">
        <span>Sourav Das – Payment</span>
        <span class="paid">₹ 2,000</span>
      </div>

    </div>
@endsection