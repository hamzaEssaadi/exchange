@extends('client.webSite.layout')
@section('styles')
<link rel="stylesheet" type="text/css" href="{{asset('template/css/pages/stepper.css')}}" />
@endsection

@section('content')
    <div id="stepper">
    </div>
@endsection
@section('scripts')
    <script src="{{{asset('template/js/pages/stepper.js')}}}"></script>
@endsection