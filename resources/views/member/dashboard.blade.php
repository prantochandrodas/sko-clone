@extends('layouts.member')

@section('title', ui('ড্যাশবোর্ড'))
@section('breadcrumb', ui('ড্যাশবোর্ড'))
@section('data_page', 'index')

@section('content')
    @include('member.partials.dashboard-content')
@endsection
