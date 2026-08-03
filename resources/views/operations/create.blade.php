@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">Nueva operación</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('operations.store') }}">
                        @include('operations._form', ['operation' => null])
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
