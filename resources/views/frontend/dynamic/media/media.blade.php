@php
    $hideHeader = true;
    $hideFooter = true;
@endphp
@extends('frontend/new-master')

@section('content')
<style>
    header, footer, .search-modal {
        display: none !important;
    }
</style>

@include('frontend/components/new-web/media')
@endsection
