@extends('layout.user-layout')
@section('title', 'ONFP | MODIFIER UN TUTORIEL')
@section('space-work')

    <div class="pagetitle">
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/home') }}">Accueil</a></li>
                <li class="breadcrumb-item"><a href="{{ route('tutoriels.index') }}">Tutoriels</a></li>
                <li class="breadcrumb-item active">Modifier</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <section class="section">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                @if ($message = Session::get('danger'))
                    <div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show"
                        role="alert">
                        <strong>{{ $message }}</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Modifier le tutoriel : {{ $tutoriel->titre }}</h5>

                        <form action="{{ route('tutoriels.update', $tutoriel->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            @include('tutoriels._form', ['bouton' => 'Mettre à jour'])
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
