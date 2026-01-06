# 🚀 Laravel Webhook + IA (SaaS Ready)

Projeto profissional desenvolvido em Laravel que recebe leads via Webhook, processa dados de forma assíncrona com Jobs e Queue, classifica automaticamente os leads usando IA (Mock) e exibe tudo em um Dashboard Web estilo SaaS, utilizando Tailwind CSS + Vite.

Este projeto foi pensado para ser a base de um SaaS escalável, podendo evoluir para múltiplos clientes, planos e integrações reais com OpenAI.

---

## 📌 Funcionalidades

- API Webhook para recebimento de leads
- Persistência dos leads no banco de dados
- Processamento assíncrono com Queues / Jobs
- Classificação automática de leads (IA Mock)
- Dashboard Web para visualização dos leads
- Interface moderna com Tailwind CSS
- Estrutura pronta para SaaS
- Laravel 12 + PHP 8.3
- Vite para build e hot reload

---

## 🧠 Classificação de Leads (IA Mock)

A IA (mockada) classifica os leads automaticamente em:

- Quente
- Morno
- Frio

A classificação é executada em background (queue), simulando uma integração real com IA (ex: OpenAI).

---

## 📂 Estrutura do Projeto (Resumo)

app/
Http/
Controllers/
Dashboard/LeadController.php
Jobs/ClassifyLeadJob.php
Models/Lead.php
resources/
views/layouts/app.blade.php
views/dashboard/leads.blade.php
css/app.css
routes/api.php
routes/web.php

---

## 📡 Endpoints da API

POST /api/webhook/leads

Payload JSON de exemplo:
{
  "name": "João Silva",
  "email": "joao@email.com",
  "phone": "11999999999"
}

Resposta:
{
  "message": "Lead recebido com sucesso"
}

O lead é salvo no banco e processado automaticamente pela fila.

---

## 🖥️ Dashboard Web

URL:
http://localhost:8000/dashboard/leads

Recursos:
- Listagem paginada de leads
- Destaque visual por status
- Layout estilo SaaS
- Preparado para filtros e métricas

---

## ⚙️ Requisitos

PHP >= 8.2  
Composer  
Node.js >= 18  
NPM  
MySQL ou SQLite  

---

## 🚀 Instalação

1. Clonar o repositório:
git clone https://github.com/emersonjanuario/laravel-webhook-ai.git
cd laravel-webhook-ai

2. Instalar dependências PHP:
composer install

3. Configurar o ambiente:
cp .env.example .env
php artisan key:generate

Configure o banco de dados no arquivo .env

4. Rodar migrations:
php artisan migrate

5. Instalar dependências front-end:
npm install

6. Rodar os servidores (em dois terminais):

Terminal 1:
php artisan serve

Terminal 2:
npm run dev

---

## 🔄 Queue (Processamento Assíncrono)

Para processar os jobs de classificação:
php artisan queue:work

---

## 🧪 Testes

- Teste o webhook via Insomnia ou Postman
- Verifique a criação e classificação automática dos leads no dashboard

---

## 🧱 Próximas Evoluções

- Autenticação (Admin / Cliente)
- Multi-tenant (SaaS)
- Integração real com OpenAI
- Dashboard com métricas
- Planos e billing

---

## 👨‍💻 Autor

Émerson Januário  
Open Master  
https://openmaster.com.br

---

## 📄 Licença

Este projeto é open-source e está sob a licença MIT.
