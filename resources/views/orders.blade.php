@extends('layouts.app')

@section('content')

<div class="p-10">
    <h1 class="text-2xl font-bold mb-6">Commandes</h1>

    <div class="bg-white p-6 rounded-xl shadow">
        <table class="w-full text-center">
            <thead>
                <tr class="border-b">
                    <th>ID</th>
                    <th>Client</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <tr class="border-b">
                    <td>#001</td>
                    <td>Jean Dupont</td>
                    <td>150€</td>
                    <td class="text-yellow-500">Pending</td>
                </tr>
                <tr>
                    <td>#002</td>
                    <td>Marie Claire</td>
                    <td>220€</td>
                    <td class="text-green-600">Completed</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

@endsection
