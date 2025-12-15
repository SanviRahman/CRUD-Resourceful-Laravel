@extends('layouts.app')

@section('content')

<style>
    .row-custom {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        justify-content: center;
    }

    .col-custom {
        flex: 1 1 calc(33.33% - 20px);
        max-width: calc(33.33% - 20px);
    }

    @media (max-width: 768px) {
        .col-custom {
            flex: 1 1 calc(50% - 20px);
            max-width: calc(50% - 20px);
        }
    }

    @media (max-width: 576px) {
        .col-custom {
            flex: 1 1 100%;
            max-width: 100%;
        }
    }

    .card-custom {
        background: #fff;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
         margin: 20px;
        text-align: center;
    }
</style>

<div class="container py-5">

    <div class="text-center mb-5">
        <h1 class="fw-bold">Customer Management System</h1>
        <p class="text-muted">Manage customers and their details in one place</p>
    </div>

    <!-- Stats Section with Custom Row -->
    <div class="row-custom mb-4">

        <div class="col-custom">
            <div class="card-custom">
                <h3 class="fw-bold">120+</h3>
                <p class="text-secondary">Total Customers</p>
            </div>
        </div>

        <div class="col-custom">
            <div class="card-custom">
                <h3 class="fw-bold">120+</h3>
                <p class="text-secondary">Customer Profiles</p>
            </div>
        </div>

        <div class="col-custom">
            <div class="card-custom">
                <h3 class="fw-bold">5+</h3>
                <p class="text-secondary">Active Administrators</p>
            </div>
        </div>

    </div>

    <!-- Main Options with Custom Row -->
    <div class="row-custom">

        <div class="col-custom">
            <div class="card-custom">
                <h4 class="fw-bold">Add New Customer</h4>
                <p class="text-muted">Create a new customer profile with basic information.</p>
                <a href="#" class="btn btn-primary">Add Customer</a>
            </div>
        </div>

        <div class="col-custom">
            <div class="card-custom">
                <h4 class="fw-bold">View All Customers</h4>
                <p class="text-muted">Browse customer list and manage their profiles.</p>
                <a href="#" class="btn btn-success">View Customers</a>
            </div>
        </div>

        <div class="col-custom">
            <div class="card-custom">
                <h4 class="fw-bold">Customer Details</h4>
                <p class="text-muted">Check full details including address and DOB.</p>
                <a href="#" class="btn btn-dark">View Details</a>
            </div>
        </div>

    </div>

</div>

@endsection