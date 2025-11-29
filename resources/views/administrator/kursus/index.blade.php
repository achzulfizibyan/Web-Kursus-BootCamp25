@extends('administrator.layouts.app')

@section('this-page-style')
@endsection

@section('this-page-contain')
    <div class="container-fluid p-0">

        <h1 class="h3 mb-3"><strong>Kursus</strong> View</h1>

        <div class="row" id="container-kursus">
            {{-- tampilan card kursus akan ada didalam ini --}}
        </div>
    </div>
@endsection

@section('this-page-scripts')
    @include('administrator.kursus.scripts.card')
@endsection
