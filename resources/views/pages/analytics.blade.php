@extends('app')
@section('title', 'Analytics')
@section('title-bar-actions')
@endsection
@section('content')
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-lg font-semibold text-gray-900">Analytics</h2>
        @include('_partials.export-dropdown')
    </div>
    <s-page heading="Analytics">
        <s-section>
            <s-text>Analytics</s-text>
        </s-section>
    </s-page>
@endsection