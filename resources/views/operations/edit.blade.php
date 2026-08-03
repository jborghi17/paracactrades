@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">Editar operación</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('operations.update', $operation) }}">
                        @method('PUT')
                        @include('operations._form', ['operation' => $operation])
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
