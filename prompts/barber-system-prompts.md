# BARBER SYSTEM PRO - PROMPTS COMPLETOS PARA IMPLEMENTAÇÃO
## Roadmap 2026 | 3 Features Transformacionais

---

## 📋 ÍNDICE

1. [Visão Geral](#visão-geral)
2. [Stack Tecnológico](#stack-tecnológico)
3. [Prompt 1: Google Calendar Integration](#prompt-1-google-calendar-integration)
4. [Prompt 2: Relatórios Avançados & Analytics](#prompt-3-relatórios-avançados--analytics)
5. [Instruções de Uso](#instruções-de-uso)
6. [Checklist de Implementação](#checklist-de-implementação)

---

## VISÃO GERAL

O Barber System Pro está entrando em sua fase de expansão com 3 features críticas:

1. **Google Calendar Integration** - Sincronização bidirecional de agendamentos
2. **Relatórios Avançados & Analytics** - Dashboard de inteligência de negócio

**Timeline:** 6 semanas (2 semanas por feature)
**Stack:** Laravel 11 + PHP 8.3 + PostgreSQL + Redis + Chart.js
**Objetivo:** Automação, escalabilidade e insights de negócio

---

## STACK TECNOLÓGICO

- **Backend:** PHP 8.3 + Laravel 11
- **Banco de Dados:** PostgreSQL
- **Cache/Queue:** Redis
- **Frontend:** Blade + Tailwind CSS + Alpine.js + Chart.js
- **Build Tool:** Vite
- **Autenticação:** OAuth 2.0 (Google Calendar)

---

## PROMPT 1: GOOGLE CALENDAR INTEGRATION

### Contexto
Sincronização bidirecional entre agendamentos do Barber System Pro e Google Calendar pessoal de cada barbeiro.

### 🔴 INÍCIO DO PROMPT 1 🔴

Atue como um especialista em Laravel 11 e PHP 8.3. Implemente uma integração bidirecional com Google Calendar usando a biblioteca google/apiclient. REQUISITOS: Criar migrations para `google_calendar_syncs` e `calendar_events`. Criar `GoogleCalendarService` com autenticação OAuth, sincronização de eventos e renovação de tokens. Implementar Jobs para processamento assíncrono e Listeners para disparar sincronização em eventos de agendamento. Garantir uso de transações e logging detalhado.

### 🟢 FIM DO PROMPT 1 🟢

---

---

## PROMPT 2: RELATÓRIOS AVANÇADOS & ANALYTICS

### Contexto
Dashboard de analytics com foco em alta performance e cache agressivo.

### 🔴 INÍCIO DO PROMPT 2 🔴

Atue como um especialista em performance Laravel 11. Implemente um sistema de Analytics. REQUISITOS: `AnalyticsService` com métodos para faturamento, métricas de clientes, performance por barbeiro e heatmap. Criar `AnalyticsRepository` com queries otimizadas. Implementar `GenerateDailySnapshots` command para pré-cálculo. Usar Redis para cache agressivo (TTL 1h/1d). Implementar `AnalyticsObserver` para capturar eventos de negócio.

### 🟢 FIM DO PROMPT 2 🟢

---

## INSTRUÇÕES DE USO

1. Prepare o ambiente: `composer require google/apiclient`.
2. Copie o prompt desejado.
3. Cole no antigravity.
4. Execute `php artisan migrate` após a geração.

---

## CHECKLIST DE IMPLEMENTAÇÃO
- [ ] Fase 1: Google Calendar (OAuth, Jobs, Sync)
- [ ] Fase 2: Analytics (Cache, Snapshots, Dashboard)