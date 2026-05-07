@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Liste des Ordonnances</h1>

    <a href="{{ route(Auth::user()->role . '.ordonnances.create') }}" class="btn btn-primary mb-3">
        + Nouvelle ordonnance
    </a>

    @if($ordonnances->isEmpty())
        <div class="alert alert-info">Aucune ordonnance pour le moment.</div>
    @else
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Patient</th>
                    <th>Date</th>
                    <th>Médicaments</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($ordonnances as $ordonnance)
                @php
                    $meds = is_string($ordonnance->medicaments)
                        ? json_decode($ordonnance->medicaments, true)
                        : $ordonnance->medicaments;
                    $meds = $meds ?? [];
                @endphp
                <tr>
                    <td>{{ $ordonnance->id }}</td>
                    <td>{{ $ordonnance->patient->nom }} {{ $ordonnance->patient->prenom }}</td>
                    <td>{{ $ordonnance->date }}</td>
                    <td>
                        @foreach($meds as $med)
                            {{ $med['nom'] }} - {{ $med['dose'] }}@if(!$loop->last), @endif
                        @endforeach
                    </td>
                    <td>
                        <a href="{{ route('medecin.ordonnances.show', $ordonnance->id) }}" target="_blank" class="btn btn-info btn-sm">Aperçu</a>
                        <form action="{{ route('medecin.ordonnances.destroy', $ordonnance->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('Supprimer cette ordonnance ?')">Supprimer</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Pagination --}}
        <div class="mt-3">
            {{ $ordonnances->links() }}
        </div>
    @endif
</div>
@endsection
