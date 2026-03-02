@extends('layouts.app')

@section('content')

<div class="p-10">
    <h1 class="text-2xl font-bold mb-6">Clients</h1>

    <div class="bg-white p-6 rounded-xl shadow">
        <table class="w-full text-center">
            <thead>
                <tr class="border-b">
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Date inscription</th>
                </tr>
            </thead>
            <tbody>
                <tr class="border-b">
                    <td>Jean Dupont</td>
                    <td>jean@email.com</td>
                    <td>12/02/2026</td>
                </tr>
                <tr>
                    <td>Marie Claire</td>
                    <td>marie@email.com</td>
                    <td>10/02/2026</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

@endsection

