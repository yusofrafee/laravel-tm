@extends('layouts.app')

@section('title', 'Dashboard - CoreUI')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header">
                <strong>Dashboard</strong>
            </div>
            <div class="card-body">
                <p class="text-medium-emphasis small">Welcome to your new CoreUI dashboard.</p>
                <div class="row">
                    <div class="col-sm-6 col-lg-3">
                        <div class="card mb-4 text-white bg-primary">
                            <div class="card-body pb-0 d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="fs-4 fw-semibold">26K <span class="fs-6 fw-normal">(-12.4% <svg class="icon"><use xlink:href="vendors/@coreui/icons/svg/free.svg#cil-arrow-bottom"></use></svg>)</span></div>
                                    <div>Users</div>
                                </div>
                            </div>
                            <div class="c-chart-wrapper mt-3 mx-3" style="height:70px;">
                                <canvas class="chart" id="card-chart1" height="70"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
