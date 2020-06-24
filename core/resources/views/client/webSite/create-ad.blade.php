@extends('client.webSite.layout')
@section('styles')
<link rel="stylesheet" type="text/css" href="{{asset('template/css/pages/stepper.css')}}" />
    <style>
        #post-add-btn{
            display: none;
        }
    </style>
@endsection

@section('content')
    <div id="stepper">
    </div>
@endsection
@section('scripts')
    <script>
        @auth('client')
        var user=JSON.parse(`{!!auth('client')->user()!!}`);
        @endauth
    </script>
    <script src="{{{asset('template/js/pages/stepper.js')}}}"></script>
@endsection