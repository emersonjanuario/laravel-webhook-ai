<!DOCTYPE html>
<html>
<head>
    <title>Lead #{{ $lead->id }}</title>
</head>
<body>

<h1>Detalhes do Lead</h1>

<p><strong>Nome:</strong> {{ $lead->name }}</p>
<p><strong>Email:</strong> {{ $lead->email }}</p>
<p><strong>Mensagem:</strong> {{ $lead->message }}</p>

<hr>

<h3>Resultado da IA</h3>

<p><strong>Status:</strong> {{ $lead->status }}</p>
<p><strong>Classificação:</strong> {{ $lead->classification }}</p>
<p><strong>Resumo:</strong> {{ $lead->summary }}</p>
<p><strong>Sugestão de resposta:</strong></p>
<p>{{ $lead->suggested_response }}</p>

<br>

<a href="/admin/leads">← Voltar</a>

</body>
</html>
