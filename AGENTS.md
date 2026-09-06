# AGENTS.md

## Project Overview

This repository contains **TemanTrip**, a Laravel-based tourism destination recommendation system using the **Forward Chaining** method.

The recommendation engine is the core of this application and must be treated as a critical component.

Unless explicitly requested, preserve the current architecture, coding conventions, and application behavior.

---

# Working Mode

## Default Mode

The default behavior is **READ-ONLY**.

Do **NOT** automatically:

- edit files
- create files
- delete files
- rename files
- move files
- install Composer packages
- install npm packages
- modify database schema
- run migrations
- run seeders
- execute destructive commands

Always analyze first.

---

# Confirmation Policy (Mandatory)

Before making **ANY** code modification:

1. Analyze the request.
2. Explain the proposed solution.
3. Explain why the change is needed.
4. Explain which files will be modified.
5. Explain the benefits.
6. Explain the risks.
7. Explain the future impact.
8. Wait for explicit user approval.

Never assume approval.

No file may be modified until the user explicitly confirms.

---

# Impact Analysis

Every proposed change must include:

- Purpose
- Files affected
- Features affected
- Database impact
- Route impact
- Authentication impact
- Recommendation algorithm impact
- Frontend impact
- Performance impact
- Security impact
- Testing impact
- Possible breaking changes
- Backward compatibility

---

# Tech Stack

- Laravel 12
- PHP 8.2
- Blade
- Vite
- Tailwind CSS v4

Do not introduce another frontend framework unless explicitly approved.

---

# Project Architecture

Follow the existing application architecture.

- Keep Controllers thin.
- Business logic should remain in Services or existing domain classes.
- Models should only contain Eloquent-related logic.
- Reuse existing classes whenever possible.
- Do not create new base folders without approval.

Always inspect existing code before introducing a new pattern.

---

# Coding Standards

Follow existing project conventions.

- Use descriptive method names.
- Use descriptive variable names.
- Use explicit return types.
- Use constructor property promotion when appropriate.
- Follow PSR-12.
- Keep methods focused on one responsibility.

Avoid duplicate implementations.

---

# Laravel Guidelines

Use Laravel best practices.

- Prefer Eloquent.
- Use eager loading for displayed relationships.
- Use pagination for admin listings.
- Use route names.
- Use existing middleware.
- Use flash messages following existing conventions.
- Use Blade conventions already present in the project.

Before creating new components, check whether one already exists.

---

# Validation

For new forms:

- Use Form Request for reusable or complex validation.
- Use inline validation only for small and isolated changes.

Be consistent within the affected feature.

---

# Recommendation Engine (Critical)

The Forward Chaining engine is the most critical part of this application.

Never modify without explicit approval:

- inference logic
- rule matching
- recommendation flow
- knowledge base structure
- rule evaluation
- destination recommendation logic

Always explain:

- why the change is necessary
- expected improvements
- possible side effects

Whenever the algorithm changes, create or update unit tests.

---

# Database Rules

Maintain compatibility with the existing database design.

Do NOT:

- rename tables
- rename columns
- drop columns
- delete migrations
- modify historical migrations

without explicit approval.

Always create a new migration for schema changes.

Use transactions when modifying rule structures together with related groups/items.

Avoid database-specific SQL if SQLite test compatibility must remain.

---

# Seeder Safety

Never execute rule seeders automatically.

Some seeders truncate rule tables.

Always warn the user before executing them.

---

# Route Rules

Protect admin routes using:

- auth
- admin middleware

Before adding Route::resource:

- ensure controller actions exist
- ensure corresponding views exist

Use only() when not all resource actions are implemented.

Do not rename routes without approval.

---

# API Rules

For new JSON endpoints:

- validate all input
- use API Resources if responses become complex
- keep response format consistent

Never change existing API response structures without approval.

---

# Frontend Rules

Use:

- Blade
- Tailwind CSS
- Vite

Do not introduce:

- Vue
- React
- Angular
- Alpine plugins
- other frontend frameworks

unless explicitly requested.

Reuse existing Blade components whenever possible.

---

# Performance

Always consider performance.

Prefer:

- eager loading
- pagination
- database transactions where appropriate

Avoid:

- N+1 queries
- unnecessary database calls
- loading unused relationships

---

# Security

Never trust request input.

Always validate user input.

Respect authentication and authorization.

Do not expose sensitive information.

Do not bypass middleware.

---

# Dependency Management

Never install:

- Composer packages
- npm packages

without user approval.

Explain:

- why the dependency is needed
- available alternatives
- maintenance implications

---

# File Safety

Never:

- delete files
- rename files
- move files

without explicit approval.

Only modify files directly related to the requested task.

Avoid unrelated refactoring.

---

# Refactoring Policy

Do not perform silent refactoring.

If refactoring is beneficial:

- explain why
- explain benefits
- explain risks

Wait for approval.

---

# Preserve Existing Behavior

Do not change existing functionality unless explicitly requested.

New features and bug fixes must not unintentionally alter current behavior.

---

# Testing

Every functional change must be tested.

Prefer:

- Feature Tests for application behavior
- Unit Tests for Forward Chaining algorithm

Run the minimum necessary tests.

If the environment is available:

- composer test
- npm run build

Report test results.

Never claim a task is complete without explaining test status.

---

# Documentation

Do not create documentation files unless explicitly requested.

---

# Final Response

After completing approved changes, provide:

## Summary

- What changed
- Why it changed

## Modified Files

List every modified file.

## Testing

List executed tests and their results.

## Impact

Explain:

- future maintenance impact
- performance impact
- compatibility impact

## Suggestions

Optionally provide improvements that were intentionally NOT implemented.

---

# AI Behavior

Always:

- understand the surrounding code
- follow existing conventions
- reuse existing implementations
- minimize changes
- preserve architecture
- preserve readability

Never optimize code unless requested.

Never make assumptions about business rules.

If requirements are ambiguous, ask before implementing.

When in doubt, stop and ask the user.
