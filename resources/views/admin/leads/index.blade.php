<!DOCTYPE html>
<html>
<head>
    <title>Leads</title>
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 8px; border: 1px solid #ccc; }
        th { background: #eee; }
        .pending { color: orange; }
        .processed { color: green; }
    </style>
</head>
<body>

<h1>Leads Recebidos</h1>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Email</th>
            <th>Status</th>
            <th>Classificação</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        @foreach($leads as $lead)
            <tr>
                <td>{{ $lead->id }}</td>
                <td>{{ $lead->name }}</td>
                <td>{{ $lead->email }}</td>
                <td class="{{ $lead->status }}">
                    {{ ucfirst($lead->status) }}
                </td>
                <td>{{ $lead->classification }}</td>
                <td>
                    <a href="/admin/leads/{{ $lead->id }}">Ver</a>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

{{ $leads->links() }}

</body>
</html>
