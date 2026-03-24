@extends('layouts.app')

@section('content')
    <div id="app">
        <landing-page></landing-page>
    </div>
@endsection

@push('scripts')
    <script src="{{ mix('js/app.js') }}"></script>
@endpush