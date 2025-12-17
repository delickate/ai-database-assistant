# AI Database Assistant (Laravel + LM Studio)

## Overview

This project implements a **custom AI-powered database assistant** using:

- **Laravel (PHP)** as the backend
- **Blade + AJAX** for the chat UI
- **LM Studio (local)** running `openai/gpt-oss-20b`
- **SQL generation + execution pipeline**
- **Streaming responses** to the browser

The AI agent helps users ask **natural language questions about the database** and receive **real query results**, not just SQL code.

---

## Key Concept

> Large Language Models (LLMs) **cannot directly access a database**.  
> Instead, the LLM generates SQL queries, and **Laravel executes them safely**.

This design follows the same pattern used by production-grade AI agents.

---

## Architecture

User (Browser)
↓
Blade View (AJAX + Streaming)
↓
Laravel Controller
↓
LLM (LM Studio - GPT-OSS-20B)
↓
SQL Query (generated)
↓
Laravel DB Execution
↓
Formatted Result
↓
Streamed Response to User


---

## Features

- Natural language → SQL query generation
- Supports joins, aggregates, group by, filters
- Schema-aware query generation
- Streaming responses (typing effect)
- Local LLM (no cloud dependency)
- Safe read-only SQL generation (`SELECT` only)

---

## Chat UI

- Textarea input
- AJAX `fetch()` call
- Streamed response handling using `ReadableStream`
- Auto-scroll and typing effect

---

## Database Schema Awareness

The LLM is provided with:

- Table names
- Column definitions
- Foreign key relationships

Example:

```text
Table: divisions
- id (PK)
- name

Table: districts
- id
- name
- division_id (FK → divisions.id)


![db assistant](db-assistant-ai.png)
![db assistant](schema-assistant-ai.png)
---

# 📦 Requirements

- **PHP 8.1+**
- **Laravel 10+**
- **LM Studio** installed and running  
  👉 https://lmstudio.ai/download

```Model
openai/gpt-oss-20b
