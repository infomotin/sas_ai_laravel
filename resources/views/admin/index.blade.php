@extends('admin.dashboard')
@section('content')

@php
$id = Auth::user()->id;
$user = App\Models\User::find($id);
@endphp
<div class="nk-content">
    <div class="container-xl">
        <div class="nk-content-inner">
            <div class="nk-content-body">
                <div class="nk-block-head nk-page-head">
                    <div class="nk-block-head-between">
                        <div class="nk-block-head-content">
                            <h2 class="display-6">Welcome {{ $user->name }}!</h2>
                        </div>
                    </div>
                </div>
                <!-- .nk-page-head -->
                <div class="nk-block">
                    <div class="row g-gs">
                        <div class="col-sm-6 col-xxl-3">
                            <div class="card card-full bg-purple bg-opacity-10 border-0">
                                <div class="card-body">
                                    <div class="d-flex align-items-center justify-content-between mb-1">
                                        <div class="fs-6 text-light mb-0">Words Available</div>
                                        <a href="history.html" class="link link-purple">See History</a>
                                    </div>
                                    <h5 class="fs-1">452 <small class="fs-3">words</small></h5>
                                    <div class="fs-7 text-light mt-1"><span class="text-dark">1548</span>/2000 free words generated</div>
                                </div>
                            </div>
                            <!-- .card -->
                        </div>
                        <!-- .col -->
                        <div class="col-sm-6 col-xxl-3">
                            <div class="card card-full bg-blue bg-opacity-10 border-0">
                                <div class="card-body">
                                    <div class="d-flex align-items-center justify-content-between mb-1">
                                        <div class="fs-6 text-light mb-0">Drafts Available</div>
                                        <a href="document-drafts.html" class="link link-blue">See All</a>
                                    </div>
                                    <h5 class="fs-1">3 <small class="fs-3">Drafts</small></h5>
                                    <div class="fs-7 text-light mt-1"><span class="text-dark">7</span>/10 free drafts created</div>
                                </div>
                            </div>
                            <!-- .card -->
                        </div>
                        <!-- .col -->
                        <div class="col-sm-6 col-xxl-3">
                            <div class="card card-full bg-indigo bg-opacity-10 border-0">
                                <div class="card-body">
                                    <div class="d-flex align-items-center justify-content-between mb-1">
                                        <div class="fs-6 text-light mb-0">Documents Available</div>
                                        <a href="document-saved.html" class="link link-indigo">See All</a>
                                    </div>
                                    <h5 class="fs-1">6 <small class="fs-3">Documents</small></h5>
                                    <div class="fs-7 text-light mt-1"><span class="text-dark">4</span>/10 free documents created</div>
                                </div>
                            </div>
                            <!-- .card -->
                        </div>
                        <!-- .col -->
                        <div class="col-sm-6 col-xxl-3">
                            <div class="card card-full bg-cyan bg-opacity-10 border-0">
                                <div class="card-body">
                                    <div class="d-flex align-items-center justify-content-between mb-1">
                                        <div class="fs-6 text-light mb-0">Tools Available</div>
                                        <a href="templates.html" class="link link-cyan">All Tools</a>
                                    </div>
                                    <h5 class="fs-1">12 <small class="fs-3">Tools</small></h5>
                                    <div class="fs-7 text-light mt-1"><span class="text-dark">4</span>/16 free tools used to generate content</div>
                                </div>
                            </div>
                            <!-- .card -->
                        </div>
                        <!-- .col -->
                    </div>
                    <!-- .row -->
                </div>
                <!-- .nk-block -->
            </div>
        </div>
    </div>
</div>
@endsection
