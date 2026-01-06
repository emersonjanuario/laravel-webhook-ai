@extends('layouts.app')

@section('title', 'Leads')
@section('page-title', 'Leads Capturados')

@section('content')

<div class="bg-white rounded-xl shadow p-6">

    <div class="flex justify-between items-center mb-4">
        <h2 class="text-lg font-semibold">Lista de Leads</h2>

        <span class="text-sm text-gray-500">
            Total: {{ $leads->total() }}
        </span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
            <tr class="border-b bg-gray-50 text-left">
                <th class="p-3">Nome</th>
                <th class="p-3">Email</th>
                <th class="p-3">Telefone</th>
                <th class="p-3">Status IA</th>
                <th class="p-3">Data</th>
            </tr>
            </thead>

            <tbody>
            @forelse($leads as $lead)
                <tr class="border-b hover:bg-gray-50">
                    <td class="p-3 font-medium">{{ $lead->name }}</td>
                    <td class="p-3">{{ $lead->email }}</td>
                    <td class="p-3">{{ $lead->phone }}</td>
                    <td class="p-3">
                        <span class="
                            px-3 py-1 rounded-full text-xs font-semibold
                            @if($lead->classification === 'Lead Quente') bg-red-100 text-red-700
                            @elseif($lead->classification === 'Lead Morno') bg-yellow-100 text-yellow-700
                            @else bg-green-100 text-green-700
                            @endif
                        ">
                            {{ strtoupper($lead->classification) }}
                        </span>
                    </td>
                    <td class="p-3 text-gray-500">
                        {{ $lead->created_at->format('d/m/Y H:i') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="p-4 text-center text-gray-500">
                        Nenhum lead encontrado
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $leads->links() }}
    </div>

</div>


@endsection
